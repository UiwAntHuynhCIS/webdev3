for (const builder of document.querySelectorAll('[data-builder]')) {
    const entries = [...builder.querySelectorAll('[data-champion]')].map(button => ({
        button,
        champion: JSON.parse(button.dataset.champion),
    }));
    const search = builder.querySelector('[data-search]');
    const origin = builder.querySelector('[data-origin]');
    const teamList = builder.querySelector('[data-team]');
    const selected = new Set();

    function updateTeam() {
        const counts = new Map();
        teamList.replaceChildren();
        for (const { button, champion } of entries) {
            const inTeam = selected.has(champion.id);
            button.setAttribute('aria-pressed', String(inTeam));
            if (!inTeam) continue;
            const item = document.createElement('li');
            item.textContent = champion.name;
            teamList.append(item);
            for (const trait of [...champion.classes, ...champion.origins]) {
                counts.set(trait, (counts.get(trait) ?? 0) + 1);
            }
        }
        builder.querySelector('[data-count]').textContent =
            `${selected.size} champion${selected.size === 1 ? '' : 's'} selected`;
        const summary = [...counts].sort(([a, ac], [b, bc]) => bc - ac || a.localeCompare(b))
            .map(([name, amount]) => `${name} (${amount})`).join(', ');
        builder.querySelector('[data-traits]').textContent = summary || 'Add champions to see trait counts.';
    }

    function filterRoster() {
        const query = search.value.trim().toLowerCase();
        for (const { button, champion } of entries) {
            button.parentElement.hidden = !champion.name.toLowerCase().includes(query)
                || champion.origins.includes(origin.value);
        }
        builder.querySelector('[data-empty]').hidden = entries.some(({ button }) => !button.parentElement.hidden);
    }

    for (const { button, champion } of entries) {
        button.addEventListener('click', () => {
            if (selected.has(champion.id)) selected.delete(champion.id);
            else selected.add(champion.id);
            updateTeam();
        });
    }
    builder.querySelector('[data-clear]').addEventListener('click', () => {
        selected.clear();
        updateTeam();
    });
    search.addEventListener('input', filterRoster);
    origin.addEventListener('change', filterRoster);
}
