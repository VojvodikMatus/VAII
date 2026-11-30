<?php
// Prihlásenie, registrácia a odhlásenie – vytvorené s pomocou AI (Claude), upravené autorom
// Postup podľa wiki frameworku, kapitola 25 – Autentifikácia.

namespace App\Controllers;

use App\Configuration;
use App\Helpers\UserValidator;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    /**
     * Prihlásenie a registrácia sú pre neprihláseného, odhlásenie pre prihláseného používateľa.
     * Prihlásený, ktorý otvorí prihlásenie alebo registráciu, dostane chybu 403.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => true,
            'login', 'register' => !$this->user->isLoggedIn(),
            'logout' => $this->user->isLoggedIn(),
            default => false,
        };
    }

    /**
     * Presmeruje na prihlasovací formulár.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Prihlasovací formulár a jeho spracovanie.
     */
    public function login(Request $request): Response
    {
        $email = trim((string)$request->post('email'));
        $message = null;

        if ($request->isPost()) {
            if ($this->app->getAuthenticator()->login($email, (string)$request->post('password'))) {
                return $this->redirectAfterLogin('Vitajte, ' . $this->app->getAuthenticator()->getUser()->getName() . '.');
            }
            // Zámerne nehovoríme, či je zlý e-mail alebo heslo – útočník by tak nezistil, ktoré e-maily sú registrované
            $message = 'Nesprávny e-mail alebo heslo.';
        }

        return $this->html(compact('email', 'message'));
    }

    /**
     * Registrácia nového pacienta (lekárov pridáva administrátor v správe lekárov).
     */
    public function register(Request $request): Response
    {
        $newUser = new User();
        $errors = [];

        if ($request->isPost()) {
            $newUser->setFirstName(trim((string)$request->post('firstName')));
            $newUser->setLastName(trim((string)$request->post('lastName')));
            $newUser->setEmail(trim((string)$request->post('email')));
            $phone = trim((string)$request->post('phone'));
            $newUser->setPhone($phone === '' ? null : $phone);
            $newUser->setRole(User::ROLE_PATIENT); // rolu si používateľ nevyberá, každý registrovaný je pacient

            $password = (string)$request->post('password');
            $errors = UserValidator::validate($newUser, $password, true);
            if ($password !== (string)$request->post('password2')) {
                $errors[] = 'Heslá sa nezhodujú.';
            }

            if (count($errors) === 0) {
                // Do databázy sa ukladá len hash hesla, nikdy heslo v čitateľnej podobe
                $newUser->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $newUser->save();

                // Používateľa po registrácii rovno prihlásime
                $this->app->getAuthenticator()->login($newUser->getEmail(), $password);
                return $this->redirectAfterLogin('Registrácia prebehla úspešne. Vitajte, ' . $newUser->getFullName() . '.');
            }
        }

        // nie $user – táto premenná je v pohľadoch rezervovaná pre prihláseného používateľa
        return $this->html(compact('newUser', 'errors'));
    }

    /**
     * Odhlásenie – zruší session, a tým aj prihlásenie. Len cez POST, aby odhlásenie nespustil obyčajný odkaz.
     */
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }

    /**
     * Po prihlásení vráti používateľa na stránku, ktorú chcel otvoriť (adresu uložil SecuredController),
     * inak ho pošle na stránku podľa roly.
     */
    private function redirectAfterLogin(string $message): Response
    {
        $session = $this->app->getSession();
        $returnUrl = $session->get('returnUrl');
        $session->remove('returnUrl');
        $session->set('flash', $message);

        if ($returnUrl !== null) {
            return $this->redirect($returnUrl)->setStatusCode(303);
        }

        $role = $this->app->getAuthenticator()->getUser()->getRole();
        $target = $role === User::ROLE_ADMIN ? 'admin.index' : 'appointment.index';
        return $this->redirect($this->url($target))->setStatusCode(303);
    }
}
