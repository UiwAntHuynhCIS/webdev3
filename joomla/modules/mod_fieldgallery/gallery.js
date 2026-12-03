let galleryPuzzleCount = 0;
for (const gallery of document.querySelectorAll('[data-gallery]')) {
    const phoca = document.querySelector('#phocagallery.pg-category-view');
    if (!phoca) continue;

    const selector = 'a.pg-photoswipe-button[data-img-title]';
    const entries = [...phoca.querySelectorAll(selector)];
    const dialog = gallery.querySelector('dialog');
    const image = dialog.querySelector('img');
    const puzzle = dialog.querySelector('[data-puzzle]');
    const preview = dialog.querySelector('[data-preview]');
    const difficulties = [...dialog.querySelectorAll('[data-level]')];

    function showPortrait() {
        puzzle.replaceChildren();
        puzzle.hidden = true;
        preview.hidden = true;
        image.classList.remove('puzzle-reference');
        for (const button of difficulties) button.setAttribute('aria-pressed', 'false');
    }

    for (const difficulty of difficulties) {
        difficulty.addEventListener('click', () => {
            const level = Number(difficulty.dataset.level);
            const board = document.createElement('canvas');
            board.id = 'gallery-puzzle-' + galleryPuzzleCount++;
            board.width = board.height = 512;
            board.setAttribute('aria-label', image.alt + ' sliding puzzle');
            puzzle.replaceChildren(board);
            puzzle.hidden = false;
            preview.hidden = false;
            image.classList.add('puzzle-reference');
            for (const button of difficulties) button.setAttribute('aria-pressed', String(button === difficulty));
            new window.geekPuzzleGame(board.id, {
                imgSrc: image.src,
                tileCount: level,
                emptyTileColor: '#19242b',
                message: 'You solved the ' + image.alt + ' puzzle!',
            });
        });
    }
    preview.addEventListener('click', () => {
        showPortrait();
        difficulties[0].focus();
    });
    dialog.addEventListener('close', showPortrait);
    gallery.querySelector('[data-search]').addEventListener('input', event => {
        const query = event.target.value.trim().toLowerCase();
        let visible = 0;
        for (const entry of entries) {
            const matches = entry.dataset.imgTitle.toLowerCase().includes(query);
            entry.closest('.pg-item-box').hidden = !matches;
            if (matches) visible++;
        }
        gallery.querySelector('[data-empty]').hidden = visible > 0;
    });
    phoca.addEventListener('click', event => {
        const link = event.target.closest('a.pg-photoswipe-button, a.pg-photoswipe-button-copy');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const entry = link.closest('.pg-item-box')?.querySelector(selector);
        if (!entry) return;

        event.preventDefault();
        event.stopPropagation();
        const source = new URL(entry.href);
        if (source.origin === window.location.origin) {
            // Phoca's PhotoSwipe link targets a large thumbnail. Use its local original for the board.
            source.pathname = source.pathname.replace(/\/thumbs\/phoca_thumb_l_([^/]+)$/, '/$1');
        }
        showPortrait();
        image.src = source.href;
        image.alt = entry.dataset.imgTitle;
        dialog.querySelector('h2').textContent = image.alt;
        dialog.showModal();
    }, true);
}
