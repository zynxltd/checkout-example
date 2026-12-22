(() => {
    const menu = document.querySelector('#menu');
    menu?.addEventListener('click', () => {
        const expanded = document.body.classList.toggle('expanded');
        menu.setAttribute('aria-expanded', String(expanded));
    });

    const dialog = document.querySelector('#palette');
    const searchButton = document.querySelector('#find');
    const searchInput = document.querySelector('#term');
    const results = document.querySelector('#results');
    let activeSearch;

    const showMessage = (message) => {
        results.replaceChildren();
        const status = document.createElement('p');
        status.setAttribute('role', 'status');
        status.textContent = message;
        results.append(status);
    };

    searchButton?.addEventListener('click', () => {
        dialog.showModal();
        searchInput.focus();
    });

    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (!dialog.open) dialog.showModal();
            searchInput.focus();
        }
    });

    searchInput?.addEventListener('input', async () => {
        const term = searchInput.value.trim();
        activeSearch?.abort();

        if (term.length < 2) {
            results.replaceChildren();
            return;
        }

        activeSearch = new AbortController();
        showMessage('Searching…');

        try {
            const url = new URL(`${dialog.dataset.base}/search`, window.location.origin);
            url.searchParams.set('q', term);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: activeSearch.signal,
            });
            if (!response.ok) throw new Error(`Search failed (${response.status})`);

            const matches = await response.json();
            results.replaceChildren();
            if (matches.length === 0) {
                showMessage('No matches found.');
                return;
            }

            for (const [type, label, href] of matches) {
                const link = document.createElement('a');
                link.href = href;
                link.append(document.createTextNode(label));
                const category = document.createElement('small');
                category.textContent = type;
                link.append(category);
                results.append(link);
            }
        } catch (error) {
            if (error.name !== 'AbortError') showMessage('Search is unavailable. Try again.');
        }
    });

    const bulkForm = document.querySelector('#bulk');
    if (bulkForm) {
        const checkboxes = [...document.querySelectorAll('input[name="ids[]"]')];
        const eligible = checkboxes.filter((checkbox) => !checkbox.disabled);
        const selectAll = document.querySelector('#all');
        const selection = document.querySelector('#selection');

        const updateSelection = () => {
            const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;
            bulkForm.hidden = selectedCount === 0;
            selection.textContent = `${selectedCount} order${selectedCount === 1 ? '' : 's'} selected`;
            selectAll.checked = eligible.length > 0 && eligible.every((checkbox) => checkbox.checked);
            selectAll.indeterminate = eligible.some((checkbox) => checkbox.checked) && !selectAll.checked;
        };

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateSelection));
        selectAll?.addEventListener('change', () => {
            eligible.forEach((checkbox) => { checkbox.checked = selectAll.checked; });
            updateSelection();
        });
        document.querySelector('#clear')?.addEventListener('click', () => {
            checkboxes.forEach((checkbox) => { checkbox.checked = false; });
            updateSelection();
        });
    }
})();
