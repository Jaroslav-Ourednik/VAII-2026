class EventFilter {
    constructor(root) {
        this.root = root;
        this.list = root.querySelector('.event-list');
        this.items = Array.from(this.list.querySelectorAll('.event-item'));
        this.searchInput = root.querySelector('#filter-search');
        this.typeSelect = root.querySelector('#filter-type');
        this.gameSelect = root.querySelector('#filter-game');
        this.sortSelect = root.querySelector('#filter-sort');
        this.resetButton = root.querySelector('#filter-reset');
        this.counter = root.querySelector('#filter-count');
        this.emptyMessage = root.querySelector('#filter-empty');

        this.fillGameOptions();
        this.bindEvents();
        this.update();
    }

    // Do výberu hier doplní každú hru, ktorá sa v zozname vyskytuje (bez duplicít).
    fillGameOptions() {
        const games = new Set(this.items.map((item) => item.dataset.game));
        Array.from(games)
            .sort((a, b) => a.localeCompare(b, 'sk'))
            .forEach((game) => {
                const option = document.createElement('option');
                option.value = game;
                option.textContent = game;
                this.gameSelect.appendChild(option);
            });
    }

    bindEvents() {
        this.searchInput.addEventListener('input', () => this.update());
        [this.typeSelect, this.gameSelect, this.sortSelect].forEach((select) => {
            select.addEventListener('change', () => this.update());
        });
        this.resetButton.addEventListener('click', () => this.reset());
    }

    // Vráti true, ak udalosť vyhovuje všetkým aktívnym filtrom.
    matches(item) {
        const text = this.searchInput.value.trim().toLowerCase();
        const type = this.typeSelect.value;
        const game = this.gameSelect.value;

        const titleOk = item.dataset.title.toLowerCase().includes(text);
        const typeOk = type === '' || item.dataset.type === type;
        const gameOk = game === '' || item.dataset.game === game;
        return titleOk && typeOk && gameOk;
    }

    // Vráti nové pole zoradené podľa vybraného kritéria.
    sortItems(items) {
        const [field, direction] = this.sortSelect.value.split('-');
        const factor = direction === 'asc' ? 1 : -1;

        return [...items].sort((a, b) => {
            return a.dataset[field].localeCompare(b.dataset[field], 'sk') * factor;
        });
    }

    update() {
        const visible = this.items.filter((item) => this.matches(item));
        const sorted = this.sortItems(visible);

        // Najprv skryje všetko, potom zobrazí a poradí vyhovujúce prvky.
        this.items.forEach((item) => {
            item.hidden = true;
        });
        sorted.forEach((item) => {
            item.hidden = false;
            this.list.appendChild(item);
        });

        this.counter.textContent = 'Zobrazené: ' + sorted.length + ' z ' + this.items.length;
        this.emptyMessage.hidden = sorted.length > 0;
    }

    reset() {
        this.searchInput.value = '';
        this.typeSelect.value = '';
        this.gameSelect.value = '';
        this.sortSelect.value = 'date-asc';
        this.update();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('#event-filter');
    if (root !== null) {
        new EventFilter(root);
    }
});