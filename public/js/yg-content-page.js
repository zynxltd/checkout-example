/** Information pages and the blog: films, the discount code, the help centre's search, topics and vouchers. */
(function () {
    const all = (selector, root = document) => [...root.querySelectorAll(selector)];
    const player = (kind, id, play) => {
        const frame = document.createElement('iframe');
        frame.src = kind === 'youtube' ? `https://www.youtube-nocookie.com/embed/${id}` : `https://player.vimeo.com/video/${id}?dnt=1${play ? '&autoplay=1' : ''}`;
        frame.allow = 'autoplay; fullscreen; picture-in-picture';
        frame.allowFullscreen = true;
        frame.loading = 'lazy';
        frame.title = 'Video';
        return frame;
    };

    all('a.cp-video').forEach(link => {
        const [, kind, id] = link.hash.match(/^#(vimeo|youtube)-([\w-]+)$/) || [];
        if (!id) return;
        const box = document.createElement('div');
        box.className = 'cp-frame';
        box.append(player(kind, id, false));
        (link.parentElement.tagName === 'P' && link.parentElement.children.length === 1 ? link.parentElement : link).replaceWith(box);
    });

    const film = document.querySelector('.cp-film');
    all('[data-cp-film]').forEach(button => button.addEventListener('click', () => {
        film.lastElementChild.replaceChildren(player('vimeo', button.dataset.cpFilm, true));
        film.showModal();
    }));
    film?.addEventListener('close', () => film.lastElementChild.replaceChildren());
    film?.addEventListener('click', e => { if (e.target === film) film.close(); });

    all('a[href^="#copy-"]').forEach(link => link.addEventListener('click', async e => {
        e.preventDefault();
        const code = link.hash.slice(6);
        try { await navigator.clipboard.writeText(code); link.textContent = 'Copied'; } catch { getSelection().selectAllChildren(link); }
        setTimeout(() => { link.textContent = code; }, 1800);
    }));

    const help = document.querySelector('[data-help]');
    if (help) {
        const search = help.querySelector('[data-help-search]');
        search.addEventListener('input', () => {
            const words = search.value.toLowerCase().match(/[\w£]+/g) || [];
            let found = 0;
            all('details', help).forEach(item => {
                const text = item.textContent.toLowerCase();
                item.hidden = !words.every(word => text.includes(word));
                found += item.hidden ? 0 : 1;
            });
            all('[data-help-topic]', help).forEach(topic => { topic.hidden = !topic.querySelector('details:not([hidden])'); });
            help.querySelector('[data-help-none]').hidden = found > 0;
        });
        const open = () => {
            const item = /^#q-\d+$/.test(location.hash) && document.querySelector(location.hash);
            if (item) { item.open = true; item.scrollIntoView(); }
        };
        addEventListener('hashchange', open);
        open();
    }

    const topics = all('[data-blog-topic]');
    const show = topic => {
        topics.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.blogTopic === topic)));
        all('[data-blog] [data-topic]').forEach(post => { post.hidden = topic !== '' && post.dataset.topic !== topic; });
    };
    topics.forEach(b => b.addEventListener('click', () => show(b.dataset.blogTopic)));
    if (topics.some(b => b.dataset.blogTopic && '#' + b.dataset.blogTopic === location.hash)) show(location.hash.slice(1));

    all('[data-mock-form]').forEach(form => form.addEventListener('submit', e => {
        e.preventDefault();
        form.querySelector('.cp-form__done').textContent = form.dataset.mockForm;
        form.reset();
    }));

    all('[data-cp-add]').forEach(button => button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const reply = await fetch(window.YG_DEMO_ROUTES.add, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }, body: JSON.stringify({ sku: button.dataset.cpAdd, qty: 1 }) });
            if (!reply.ok) throw new Error();
            await window.YGCartDrawer?.refresh?.();
            window.YGCartDrawer?.open?.('voucher');
        } catch { button.textContent = 'Please try again'; }
        button.disabled = false;
    }));

    // Phones: the long list of headings starts closed
    if (matchMedia('(max-width: 900px)').matches) all('.cp-side__box--contents').forEach(box => { box.open = false; });
})();
