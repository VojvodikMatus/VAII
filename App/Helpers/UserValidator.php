<?php
// Kontrola údajov používateľa – vytvorené s pomocou AI (Claude)

namespace App\Helpers;

use App\Models\User;

/**
 * Spoločná kontrola mena, e-mailu a hesla pre registráciu pacienta aj pre správu lekárov,
 * aby rovnaké pravidlá neboli v kóde dvakrát.
 */
class UserValidator
{
    public const MIN_PASSWORD_LENGTH = 8;

    /**
     * @param string $password heslo z formulára ('' = nezadané)
     * @param bool $passwordRequired či je heslo povinné (nový účet), alebo sa môže nechať prázdne (úprava – heslo sa nemení)
     * @return string[] zoznam chybových hlásení (prázdny, ak je všetko v poriadku)
     */
    public static function validate(User $user, string $password, bool $passwordRequired): array
    {
        $errors = [];

        if ($user->getFirstName() === '' || $user->getLastName() === '') {
            $errors[] = 'Meno aj priezvisko sú povinné.';
        } elseif (mb_strlen($user->getFirstName()) > 50 || mb_strlen($user->getLastName()) > 50) {
            $errors[] = 'Meno aj priezvisko môžu mať najviac 50 znakov.';
        }

        if (filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Zadajte platný e-mail.';
        } elseif (User::getCount('`email` = ? AND `id` <> ?', [$user->getEmail(), $user->getId() ?? 0]) > 0) {
            // V databáze je na e-maile UNIQUE kľúč – bez tejto kontroly by save() skončil výnimkou
            $errors[] = 'Používateľ s týmto e-mailom už existuje.';
        }

        if (mb_strlen((string)$user->getPhone()) > 20) {
            $errors[] = 'Telefón môže mať najviac 20 znakov.';
        }

        if ($passwordRequired && $password === '') {
            $errors[] = 'Heslo je povinné.';
        } elseif ($password !== '' && mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $errors[] = 'Heslo musí mať aspoň ' . self::MIN_PASSWORD_LENGTH . ' znakov.';
        }

        return $errors;
    }
}
