// Filtrovanie a triedenie zoznamu lekárov – vytvorené s pomocou AI (Claude)
// Lekárov má stránka už načítaných, trieda ich len skrýva, zobrazuje a preusporiada (bez komunikácie so serverom).
// Údaje na porovnanie berie z atribútov data-name, data-last-name, data-specializations a data-city pri každom lekárovi.

export class DoctorFilter {
    #list;
    #nameInput;
    #specializationSelect;
    #citySelect;
    #sortSelect;
    #items;
    #countElement;
    #emptyElement;
    // Porovnávanie podľa slovenskej abecedy: "Č" ide za "C", "Ch" za "H"
    #collator = new Intl.Collator('sk');

    /**
     * @param {HTMLFormElement} form formulár s políčkami meno, specializacia a mesto
     * @param {HTMLElement} list zoznam lekárov (ul), každý lekár je jedna položka li
     * @param {HTMLSelectElement} sortSelect výber spôsobu zoradenia
     */
    constructor(form, list, sortSelect) {
        this.#list = list;
        this.#nameInput = form.elements.meno;
        this.#specializationSelect = form.elements.specializacia;
        this.#citySelect = form.elements.mesto;
        this.#sortSelect = sortSelect;
        this.#items = [...list.children];
        this.#countElement = document.getElementById('results-count');
        this.#emptyElement = document.getElementById('no-results');

        // Filtruje sa hneď pri písaní a zmene výberu, tlačidlo Hľadať nie je potrebné
        this.#nameInput.addEventListener('input', () => this.filter());
        this.#specializationSelect.addEventListener('change', () => this.filter());
        this.#citySelect.addEventListener('change', () => this.filter());
        this.#sortSelect.addEventListener('change', () => this.sort());
        form.addEventListener('submit', (event) => {
            event.preventDefault(); // stlačenie Enter nemá znovu načítať stránku
            this.filter();
        });

        this.sort(); // zoznam hneď po načítaní zoradíme podľa predvolenej voľby
    }

    /**
     * Zobrazí len lekárov, ktorí vyhovujú všetkým trom podmienkam naraz.
     */
    filter() {
        const name = DoctorFilter.normalize(this.#nameInput.value);
        const specializationId = this.#specializationSelect.value;
        const city = this.#citySelect.value;

        let visible = 0;
        for (const item of this.#items) {
            const matches =
                DoctorFilter.normalize(item.dataset.name).includes(name)
                && (specializationId === '' || item.dataset.specializations.split(',').includes(specializationId))
                && (city === '' || item.dataset.city === city);

            item.hidden = !matches; // atribút hidden prvok skryje
            if (matches) {
                visible++;
            }
        }

        this.#countElement.textContent = `Nájdených lekárov: ${visible}`;
        this.#emptyElement.hidden = visible > 0;
    }

    /**
     * Preusporiada položky zoznamu podľa zvolenej možnosti.
     * appendChild() prvok, ktorý už v zozname je, nepridá druhýkrát, ale presunie ho na koniec –
     * keď tak postupne "presunieme" všetky položky v novom poradí, zoznam je zoradený.
     */
    sort() {
        const compare = {
            lastName: (a, b) => this.#compareText(a.dataset.lastName, b.dataset.lastName),
            lastNameDesc: (a, b) => this.#compareText(b.dataset.lastName, a.dataset.lastName),
            // v rámci jedného mesta podľa priezviska
            city: (a, b) => this.#compareText(a.dataset.city, b.dataset.city)
                || this.#compareText(a.dataset.lastName, b.dataset.lastName),
        }[this.#sortSelect.value];

        for (const item of this.#items.toSorted(compare)) {
            this.#list.appendChild(item);
        }
    }

    #compareText(a, b) {
        return this.#collator.compare(a, b);
    }

    /**
     * Malé písmená bez diakritiky, aby "novakova" našlo aj "Nováková".
     * normalize('NFD') rozdelí "á" na "a" + dĺžeň a regulárny výraz dĺžne, mäkčene a pod. odstráni.
     */
    static normalize(text) {
        return text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase().trim();
    }
}
