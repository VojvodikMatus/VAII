<?php
// Spoločný predok kontrolérov s kontrolou rolí – vytvorené s pomocou AI (Claude)
// Postup podľa wiki frameworku, kapitoly 25 (návrat na pôvodnú stránku) a 26 (roly používateľov).

namespace App\Core;

use Framework\Core\BaseController;
use Framework\Http\Request;

/**
 * Kontroléry aplikácie dedia od tejto triedy, aby kontrolu rolí v metóde authorize() nemuseli opakovať.
 * Trieda je v priečinku App/Core (nie v App/Controllers), takže ju nie je možné zavolať cez URL ?c=...
 */
abstract class SecuredController extends BaseController
{
    /**
     * Vráti true, ak je používateľ prihlásený a má jednu zo zadaných rolí.
     *
     * Neprihláseného používateľa framework po vrátení false presmeruje na prihlásenie. Adresu stránky,
     * ktorú chcel otvoriť, si uložíme do session a po prihlásení ho na ňu vrátime. Ukladáme len GET žiadosti –
     * na adresu, kam sa odosielal formulár (POST), by sa po prihlásení nedalo vrátiť.
     * Prihlásený používateľ s inou rolou dostane chybu 403 – Forbidden.
     */
    protected function hasRole(Request $request, string ...$roles): bool
    {
        if (!$this->user->isLoggedIn()) {
            if (!$request->isPost()) {
                $this->app->getSession()->set('returnUrl', $request->server('REQUEST_URI'));
            }
            return false;
        }
        return in_array($this->user->getRole(), $roles, true);
    }
}
