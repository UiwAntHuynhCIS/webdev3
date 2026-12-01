let galleryPuzzleCount = 0;
for (const gallery of document.querySelectorAll('[data-gallery]')) {
    const entries = [...gallery.querySelectorAll('[data-name]')];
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
        for (const entry of entries) {
            entry.parentElement.hidden = !entry.dataset.name.toLowerCase().includes(query);
        }
        gallery.querySelector('[data-empty]').hidden = entries.some(entry => !entry.parentElement.hidden);
    });
    for (const entry of entries) {
        entry.addEventListener('click', () => {
            showPortrait();
            image.src = entry.querySelector('img').src;
            image.alt = entry.dataset.name;
            dialog.querySelector('h2').textContent = entry.dataset.name;
            dialog.showModal();
        });
    }
}
