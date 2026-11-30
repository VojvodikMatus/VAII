// Kontrola formulára na strane klienta – vytvorené s pomocou AI (Claude)
// Pravidlá sa čítajú z HTML atribútov (required, minlength, maxlength, type, min, max, data-min-checked),
// takže rovnaké obmedzenia platia v HTML aj v JS. Server formulár kontroluje vždy znova – túto kontrolu sa dá obísť.

export class FormValidator {
    #form;
    #submitted = false; // chyby počas písania ukazujeme až po prvom pokuse o odoslanie

    constructor(form) {
        this.#form = form;
        // Vypne bublinky prehliadača, chyby zobrazujeme sami pri políčku.
        // Bez JavaScriptu ostane kontrola prehliadača (required…) funkčná.
        form.noValidate = true;

        form.addEventListener('submit', (event) => {
            this.#submitted = true;
            if (!this.validate()) {
                event.preventDefault(); // formulár sa neodošle
                // kurzor presunieme na prvé chybné políčko (pri skupine na jej prvé zaškrtávacie pole)
                const first = form.querySelector('[aria-invalid="true"]');
                (first?.tagName === 'FIELDSET' ? first.querySelector('input') : first)?.focus();
            }
        });

        // Po prvom pokuse o odoslanie sa chyba pri políčku aktualizuje hneď počas písania
        form.addEventListener('input', (event) => {
            if (this.#submitted) {
                this.#validateField(this.#fieldFor(event.target));
            }
        });
    }

    /**
     * Skontroluje všetky políčka a vráti true, ak je formulár v poriadku.
     */
    validate() {
        let valid = true;
        for (const field of this.#fields()) {
            if (!this.#validateField(field)) {
                valid = false;
            }
        }
        return valid;
    }

    /** Políčka na kontrolu: input, select, textarea (okrem skrytých a zaškrtávacích) a skupiny zaškrtávacích polí. */
    #fields() {
        return [
            ...this.#form.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), select, textarea'),
            ...this.#form.querySelectorAll('fieldset[data-min-checked]'),
        ];
    }

    /** Zaškrtávacie pole patrí do skupiny (fieldset), ostatné prvky sú políčkom samy. */
    #fieldFor(element) {
        return element.type === 'checkbox' ? element.closest('fieldset[data-min-checked]') : element;
    }

    #validateField(field) {
        if (!field) {
            return true;
        }
        const message = this.#errorMessage(field);
        this.#showError(field, message);
        return message === null;
    }

    /**
     * Vráti text chyby, alebo null, ak je hodnota v poriadku.
     */
    #errorMessage(field) {
        const label = this.#labelText(field);

        if (field.tagName === 'FIELDSET') {
            const min = Number(field.dataset.minChecked);
            const checked = field.querySelectorAll('input[type=checkbox]:checked').length;
            return checked < min ? (field.dataset.message ?? `Pole „${label}“: vyberte aspoň ${min}.`) : null;
        }

        const value = field.value.trim();
        if (value === '') {
            return field.required ? `Pole „${label}“ je povinné.` : null;
        }
        if (field.minLength > 0 && value.length < field.minLength) {
            return `Pole „${label}“ musí mať aspoň ${field.minLength} znakov.`;
        }
        if (field.maxLength > 0 && value.length > field.maxLength) {
            return `Pole „${label}“ môže mať najviac ${field.maxLength} znakov.`;
        }
        // data-match="password": hodnota sa musí zhodovať s iným políčkom (napr. zopakované heslo)
        if (field.dataset.match && value !== this.#form.elements[field.dataset.match].value.trim()) {
            return field.dataset.message ?? `Pole „${label}“ sa nezhoduje.`;
        }
        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Zadajte platný e-mail, napr. meno@domena.sk.';
        }
        if (field.type === 'number') {
            const number = Number(value);
            if (!Number.isInteger(number)) {
                return `Pole „${label}“ musí byť celé číslo.`;
            }
            if ((field.min !== '' && number < Number(field.min)) || (field.max !== '' && number > Number(field.max))) {
                return `Pole „${label}“ musí byť od ${field.min} do ${field.max}.`;
            }
        }
        return null;
    }

    /** Text popisu políčka (label alebo legend), podľa neho sa skladá chybová správa. */
    #labelText(field) {
        const label = field.tagName === 'FIELDSET'
            ? field.querySelector('legend')
            : this.#form.querySelector(`label[for="${field.id}"]`);
        return label ? label.textContent.trim() : field.name;
    }

    /**
     * Zobrazí alebo skryje chybu pod políčkom. Text vkladáme cez textContent, nie innerHTML (ochrana pred XSS).
     */
    #showError(field, message) {
        const errorId = `${field.id}-error`;
        let error = document.getElementById(errorId);

        if (message === null) {
            error?.remove();
            field.removeAttribute('aria-invalid');
            field.classList.remove('invalid');
            return;
        }

        if (!error) {
            error = document.createElement('p');
            error.id = errorId;
            error.className = 'field-error';
            field.after(error);
            field.setAttribute('aria-describedby', errorId); // čítačka obrazovky prečíta chybu spolu s políčkom
        }
        error.textContent = message;
        field.setAttribute('aria-invalid', 'true');
        field.classList.add('invalid');
    }
}
