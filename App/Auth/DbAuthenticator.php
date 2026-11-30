<?php
// Prihlasovanie používateľov z databázy – vytvorené s pomocou AI (Claude)
// Postup podľa wiki frameworku, kapitola 25 – Autentifikácia.

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Overí e-mail a heslo voči tabuľke users. O uloženie prihláseného používateľa do session,
 * jeho odhlásenie a načítanie sa stará predok SessionAuthenticator.
 */
class DbAuthenticator extends SessionAuthenticator
{
    /**
     * @param string $username e-mail, ktorým sa používateľ prihlasuje
     * @param string $password heslo v čitateľnej podobe (porovná sa s hashom z databázy)
     * @return IIdentity|null prihlásený používateľ, alebo null pri nesprávnom e-maile či hesle
     */
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`email` = ?', [trim($username)])[0] ?? null;

        // password_verify porovná zadané heslo s hashom, ktorý vytvorila funkcia password_hash()
        if ($user !== null && password_verify($password, $user->getPassword())) {
            return $user;
        }
        return null;
    }
}
