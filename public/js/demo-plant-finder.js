document.addEventListener('DOMContentLoaded', () => {
    const finder = document.querySelector('[data-finder]');
    if (!finder) return;
    const form = finder.querySelector('[data-finder-form]');
    const results = finder.querySelector('[data-finder-results]');
    const chips = finder.querySelector('[data-finder-chips]');
    const drawer = finder.querySelector('[data-filter-drawer]');
    const footer = drawer.querySelector('[data-finder-drawer-footer]');
    const inline = finder.querySelector('.pf-inline');
    const status = finder.querySelector('[data-finder-status]');
    const sort = () => finder.querySelector('[data-finder-sort]');
    const opener = () => finder.querySelector('[data-filter-open]');
    let activeRequest;

    drawer.querySelector('.finder-drawer-body').append(form);
    inline.hidden = true;
    finder.classList.add('pf-ready');
    drawer.addEventListener('close', () => {
        opener().setAttribute('aria-expanded', 'false');
        opener().focus({preventScroll: true});
    });

    function reflectSelections() {
        form.querySelectorAll('[data-clear-field]').forEach(button => {
            button.hidden = !form.elements.namedItem(button.dataset.clearField).value;
        });
        form.querySelectorAll('input[type=checkbox]').forEach(input => {
            input.closest('label').classList.toggle('is-selected', input.checked);
            const shortcut = finder.querySelector('[data-quick="' + input.value + '"]');
            if (shortcut) shortcut.setAttribute('aria-pressed', String(input.checked));
        });
    }

    function restore(url) {
        const features = [];
        url.searchParams.forEach((value, key) => {
            if (/^features\[\d*\]$/.test(key)) features.push(value);
        });
        form.querySelectorAll('input').forEach(input => input.checked = features.includes(input.value));
        form.querySelectorAll('select').forEach(select => select.value = url.searchParams.get(select.name) || '');
        sort().value = url.searchParams.get('sort') || 'name_asc';
        reflectSelections();
    }

    function submit() {
        reflectSelections();
        const url = new URL(form.action);
        for (const [key, value] of new FormData(form)) {
            if (value) url.searchParams.append(key, value);
        }
        if (sort().value !== 'name_asc') url.searchParams.set('sort', sort().value);
        refresh(url);
    }

    async function refresh(url, push = true, page = false) {
        activeRequest?.abort();
        const request = activeRequest = new AbortController();
        url.searchParams.delete('partial');
        results.setAttribute('aria-busy', 'true');
        finder.classList.add('is-loading');
        status.textContent = 'Finding plants…';
        try {
            const response = await fetch(url, {
                headers: {'Accept': 'application/json', 'X-Finder-Partial': '1'},
                signal: request.signal,
            });
            if (!response.ok) throw new Error('Finder request failed');
            const data = await response.json();
            if (activeRequest !== request) return;
            const restoreSort = document.activeElement === sort();
            const restoreFooter = footer.contains(document.activeElement);
            results.innerHTML = data.results;
            chips.innerHTML = data.chips;
            footer.innerHTML = data.drawerFooter;
            if (drawer.open) opener().setAttribute('aria-expanded', 'true');
            if (restoreFooter) footer.querySelector('[data-filter-close]').focus();
            if (restoreSort) sort().focus({preventScroll: true});
            if (push && url.href !== location.href) history.pushState(null, '', url);
            status.textContent = data.total + (data.total === 1 ? ' plant found' : ' plants found');
            if (page) {
                results.focus({preventScroll: true});
                results.scrollIntoView({block: 'start'});
            }
            document.dispatchEvent(new CustomEvent('yg-plant-finder:updated', {detail: {total: data.total}}));
        } catch (error) {
            if (!request.signal.aborted) location.assign(url.href);
        } finally {
            if (activeRequest === request) {
                finder.classList.remove('is-loading');
                results.removeAttribute('aria-busy');
            }
        }
    }

    form.addEventListener('submit', event => { event.preventDefault(); submit(); });
    finder.addEventListener('change', event => {
        if (form.contains(event.target) || event.target === sort()) submit();
    });
    finder.addEventListener('click', event => {
        if (event.target.closest('[data-filter-open]')) {
            drawer.showModal();
            opener().setAttribute('aria-expanded', 'true');
            return;
        }
        if (event.target.closest('[data-filter-close]') || (event.target === drawer && event.clientX < drawer.getBoundingClientRect().left)) {
            drawer.close();
            return;
        }
        const clear = event.target.closest('[data-clear-field]');
        if (clear) {
            const field = form.elements.namedItem(clear.dataset.clearField);
            field.value = '';
            field.focus();
            submit();
            return;
        }
        const quick = event.target.closest('[data-quick]');
        if (quick) {
            const input = form.querySelector('input[value="' + quick.dataset.quick + '"]');
            input.checked = !input.checked;
            submit();
            return;
        }
        const link = event.target.closest('.yg-pf-chips a, .yg-pf-results-bar__clear, .drawer-clear, .yg-pf-empty a, .finder-pagination a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const url = new URL(link.href);
        restore(url);
        refresh(url, true, !!link.closest('.finder-pagination'));
    });
    window.addEventListener('popstate', () => {
        const url = new URL(location.href);
        restore(url);
        refresh(url, false);
    });
});
