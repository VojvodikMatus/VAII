// Hlavný skript aplikácie (ES modul) – vytvorené s pomocou AI (Claude)
// Načítava sa v rozložení cez <script type="module">, takže sa spustí až po načítaní stránky (ako pri defer).
// Jednotlivé časti sú v samostatných moduloch v priečinku js/modules (prednáška 08 – moduly a triedy).

import { FormValidator } from './modules/FormValidator.js';
import { DoctorFilter } from './modules/DoctorFilter.js';

// Kontrola formulárov pred odoslaním – každý formulár s atribútom data-validate
for (const form of document.querySelectorAll('form[data-validate]')) {
    new FormValidator(form);
}

// Filtrovanie a triedenie zoznamu lekárov – len na stránke, kde zoznam je
const searchForm = document.getElementById('doctor-search');
const doctorList = document.getElementById('doctor-list');
const sortSelect = document.getElementById('zoradenie');
if (searchForm && doctorList && sortSelect) {
    new DoctorFilter(searchForm, doctorList, sortSelect);
}

// Potvrdenie pred odoslaním formulára s atribútom data-confirm (napr. zmazanie záznamu).
// Postup podľa wiki frameworku, kapitola 20 – Spracovanie formulárov.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !event.defaultPrevented && !confirm(message)) {
        event.preventDefault();
    }
});
