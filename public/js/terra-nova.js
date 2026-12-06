const DANGER_LABELS = {
    low: 'Low danger',
    mid: 'Medium danger',
    high: 'Deadly'
};

function dangerLevel(value) {
    if (value >= 7) {
        return 'high';
    }
    if (value >= 4) {
        return 'mid';
    }
    return 'low';
}

class MonsterTable {
    constructor(table) {
        this.table = table;
        this.body = table.tBodies[0];
        this.rows = Array.from(this.body.rows);
        this.search = document.getElementById('monster-search');
        this.biome = document.getElementById('monster-biome');
        this.danger = document.getElementById('monster-danger');
        this.sort = document.getElementById('monster-sort');
        this.reset = document.getElementById('monster-reset');
        this.count = document.getElementById('monster-count');
        this.emptyRow = this.createEmptyRow();
        this.fillBiomes();
        this.bindEvents();
        this.render();
    }

    createEmptyRow() {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = this.table.tHead.rows[0].cells.length;
        cell.textContent = 'No monsters match the current filters.';
        row.appendChild(cell);
        row.hidden = true;
        this.body.appendChild(row);
        return row;
    }

    fillBiomes() {
        const names = new Set(this.rows.map((row) => row.dataset.biome));
        Array.from(names).sort().forEach((name) => {
            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            this.biome.appendChild(option);
        });
    }

    bindEvents() {
        this.search.addEventListener('input', () => this.render());
        this.biome.addEventListener('change', () => this.render());
        this.danger.addEventListener('change', () => this.render());
        this.sort.addEventListener('change', () => this.render());
        this.reset.addEventListener('click', () => this.resetFilters());
        this.table.tHead.addEventListener('click', (event) => {
            const header = event.target.closest('th[data-sort]');
            if (header) {
                this.sortByHeader(header.dataset.sort);
            }
        });
    }

    resetFilters() {
        this.search.value = '';
        this.biome.value = '';
        this.danger.value = '';
        this.sort.value = 'id:asc';
        this.render();
    }

    sortByHeader(key) {
        const [currentKey, currentDir] = this.sort.value.split(':');
        const direction = currentKey === key && currentDir === 'asc' ? 'desc' : 'asc';
        this.sort.value = key + ':' + direction;
        this.render();
    }

    matches(row) {
        const query = this.search.value.trim().toLowerCase();
        if (query !== '' && !row.dataset.name.toLowerCase().includes(query)) {
            return false;
        }
        if (this.biome.value !== '' && row.dataset.biome !== this.biome.value) {
            return false;
        }
        if (this.danger.value !== '' && dangerLevel(Number(row.dataset.danger)) !== this.danger.value) {
            return false;
        }
        return true;
    }

    compare(a, b, key, direction) {
        const first = a.dataset[key];
        const second = b.dataset[key];
        const numeric = key !== 'name' && key !== 'biome';
        const result = numeric ? Number(first) - Number(second) : first.localeCompare(second);
        return direction === 'desc' ? -result : result;
    }

    render() {
        const [key, direction] = this.sort.value.split(':');
        const visible = this.rows.filter((row) => this.matches(row));
        visible.sort((a, b) => this.compare(a, b, key, direction));
        this.rows.forEach((row) => {
            row.hidden = true;
        });
        visible.forEach((row) => {
            row.hidden = false;
            this.body.insertBefore(row, this.emptyRow);
        });
        this.emptyRow.hidden = visible.length !== 0;
        this.count.textContent = 'Found: ' + visible.length + ' of ' + this.rows.length;
        this.updateHeaders(key, direction);
    }

    updateHeaders(key, direction) {
        this.table.querySelectorAll('th[data-sort]').forEach((header) => {
            const active = header.dataset.sort === key;
            header.setAttribute('aria-sort', active ? (direction === 'asc' ? 'ascending' : 'descending') : 'none');
        });
    }
}

class DangerPreview {
    constructor(input, hint) {
        this.input = input;
        this.hint = hint;
        this.input.addEventListener('input', () => this.update());
        this.update();
    }

    update() {
        const value = parseInt(this.input.value, 10);
        if (Number.isNaN(value) || value < 1 || value > 10) {
            this.hint.textContent = '';
            this.hint.className = 'field-hint';
            return;
        }
        const level = dangerLevel(value);
        this.hint.textContent = DANGER_LABELS[level];
        this.hint.className = 'field-hint danger-' + level;
    }
}

class CharCounter {
    constructor(field) {
        this.field = field;
        this.output = document.getElementById(field.dataset.counter);
        this.field.addEventListener('input', () => this.update());
        this.update();
    }

    update() {
        const max = this.field.maxLength > 0 ? ' / ' + this.field.maxLength : '';
        this.output.textContent = this.field.value.length + max + ' characters';
    }
}

function confirmDeletes() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

function initTerraNova() {
    const table = document.getElementById('monster-table');
    if (table) {
        new MonsterTable(table);
    }
    const danger = document.getElementById('danger');
    const hint = document.getElementById('danger-hint');
    if (danger && hint) {
        new DangerPreview(danger, hint);
    }
    document.querySelectorAll('[data-counter]').forEach((field) => new CharCounter(field));
    confirmDeletes();
}

initTerraNova();
