for (const gallery of document.querySelectorAll('[data-gallery]')) {
    const entries = [...gallery.querySelectorAll('[data-name]')];
    const dialog = gallery.querySelector('dialog');
    const image = dialog.querySelector('img');
    gallery.querySelector('[data-search]').addEventListener('input', event => {
        const query = event.target.value.trim().toLowerCase();
        for (const entry of entries) {
            entry.parentElement.hidden = !entry.dataset.name.toLowerCase().includes(query);
        }
        gallery.querySelector('[data-empty]').hidden = entries.some(entry => !entry.parentElement.hidden);
    });
    for (const entry of entries) {
        entry.addEventListener('click', () => {
            image.src = entry.querySelector('img').src;
            image.alt = entry.dataset.name;
            dialog.querySelector('h2').textContent = entry.dataset.name;
            dialog.showModal();
        });
    }
}
