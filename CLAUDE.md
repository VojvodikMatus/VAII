# MediTermín – pokyny pre Claude Code

Semestrálna práca z predmetu VAII (FRI UNIZA): webová aplikácia na objednávanie k lekárovi.
Autor: Matúš Vojvodík. Tento súbor bol vytvorený s pomocou AI (Claude).

## Ako so mnou pracovať

- Komunikuj **po slovensky**.
- Chcem projektu **rozumieť** – pri každej zmene stručne vysvetli čo, kde a prečo. Na obhajobe musím vedieť odpovedať na otázky ku každému riadku.
- Zadania zvyčajne pripravujem v inej konverzácii a sem prinesiem hotový prompt. Drž sa ho; ak sa ti niečo v ňom nezdá, najprv sa opýtaj, nemeň to po svojom.
- **Necommituj ani nepushuj sám od seba** – len keď ťa o to výslovne požiadam. Na konci práce navrhni text commitu.
- Nemeň súbory, ktoré prompt nespomína. Ak treba zmeniť niečo navyše, opýtaj sa.
- Kód, ktorý vytvoríš, označ komentárom `vytvorené s pomocou AI (Claude)` na začiatku súboru alebo pri danej časti (povinné podľa podmienok predmetu).

## Pravidlá projektu

Riaď sa wiki frameworku Vaííčko: https://github.com/thevajko/vaiicko/wiki/ a materiálmi z predmetu.

- **Framework Vaííčko** (vlastné MVC v PHP 8). Kontroléry `App/Controllers/*Controller`, akcie `public function x(Request $request): Response`, pohľady `App/Views/<Kontrolér>/<akcia>.view.php`, layout `App/Views/Layouts/root.layout.view.php`.
- **ORM**: modely v `App/Models` dedia `Framework\Core\Model`, majú `protected ?typ` atribút pre **každý** stĺpec, gettery a settery. `DB_CONVENTIONS_CLASS = SnakeConventions` (stĺpec `first_name` ↔ atribút `$firstName`, cudzie kľúče `xxx_id`). Viacslovné tabuľky majú `protected static ?string $tableName`.
- ORM pri `save()` zapisuje **všetky stĺpce**, preto `created_at` / `updated_at` nastavujú modely samy v `save()` cez `date('Y-m-d H:i:s')`.
- `getAllRelated()` / `getOneRelated()` nefungujú na objekte, ktorý ešte nebol načítaný z DB (nový záznam) – vtedy použi `Model::getAll('`stlpec` = ?', [...])`.
- **Pohľady nesiahajú do databázy** – všetky dáta pripraví kontrolér. V pohľade len výpis a formátovanie, všetko cez `e()`.
- Premenná **`$user` je v pohľadoch rezervovaná** pre prihláseného používateľa – účet lekára posielaj ako `doctorUser`.
- Formuláre: settery s `trim()`, `(int)` pri id, validácia na serveri (metóda `validate()` vracia pole chýb), pri chybe znova zobraziť formulár, po úspechu flash správa v session a `redirect(...)->setStatusCode(303)`. Mazanie len cez POST. Neexistujúci záznam → `HttpException(404, 'text')`.
- `authorize()` cez `match` s `default => false`. Kontroléry, ktoré potrebujú roly, dedia od `App\Core\SecuredController` a používajú `$this->hasRole($request, User::ROLE_ADMIN)` (uloží aj adresu na návrat po prihlásení).
- **Prihlasovanie**: `App\Auth\DbAuthenticator` (e-mail + heslo z tabuľky users), `User` implementuje `IIdentity`. Roly `User::ROLE_PATIENT`, `ROLE_DOCTOR`, `ROLE_ADMIN`. Prístup sa vždy kontroluje na serveri v `authorize()` – skrytie odkazu v menu nestačí. Pri zázname s vlastníkom (napr. termín) kontroluj aj vlastníka (wiki, kapitola 26).
- Heslá len cez `password_hash()` / `password_verify()`. Kontrola mena, e-mailu a hesla je v `App\Helpers\UserValidator`.
- SQL len s parametrami `?` (prepared statements), nikdy nespájať vstup do SQL reťazca.
- **JavaScript**: ES moduly. `public/js/script.js` (načítaný v layoute cez `<script type="module">`) importuje triedy z `public/js/modules/`. Žiadny inline JS ani `onclick` v HTML. Texty do stránky cez `textContent`, nie `innerHTML`.
- Formuláre s atribútom `data-validate` kontroluje `FormValidator.js` podľa HTML atribútov (`required`, `maxlength`, `min`…); server kontroluje vždy znova.
- CSS v `public/css/style.css`, premenné farieb v `:root` (`--teal`, `--line`, `--muted`…). Dizajn musí ostať responzívny (bloky `@media (max-width: 768px)` a `560px`).

## Databáza a Docker

- SQL skripty: `docker/sql/01-database.sql` (tabuľky), `docker/sql/02-data.sql` (ukážkové dáta). Spúšťajú sa **len pri vytvorení nového kontajnera** – po zmene SQL treba kontajner zmazať a spustiť `docker/docker-compose.yml` znova.
- Tabuľky: users, clinics, doctors, specializations, doctor_specializations (M:N), working_hours, doctor_absences, appointments, reviews.
- Testovacie účty (heslo `heslo123`): `admin@meditermin.sk`, `novakova@meditermin.sk` (lekár), `pacient@meditermin.sk`, `pacient2@meditermin.sk`.
- Aplikácia: http://localhost, Adminer: http://localhost:8080 (server `db`, používateľ `vaiicko_user`, heslo `dtb456`, databáza `vaiicko_db`).
- Docker beží v čase UTC; „teraz“ pre ordinácie počítaj v pásme `Europe/Bratislava` (`App\Helpers\DoctorSchedule::TIMEZONE`).
