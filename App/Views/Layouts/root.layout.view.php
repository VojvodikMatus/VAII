<?php
// Rozloženie stránky – vytvorené s pomocou AI (Claude), upravené autorom
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Rola prihláseného používateľa (null = neprihlásený). Menu podľa roly je len pre pohodlie –
// skutočnú kontrolu prístupu robí metóda authorize() v kontroléroch (wiki, kapitola 26).
$role = $user->isLoggedIn() ? $user->getRole() : null;
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script type="module" src="<?= $link->asset('js/script.js') ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $link->url('home.index') ?>"><span class="logo" aria-hidden="true">LOGO</span>MediTermín</a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Zobraziť menu">
        <label for="nav-toggle" class="nav-button">Menu</label>
        <nav class="site-nav" aria-label="Hlavná navigácia">
            <ul>
                <li><a href="<?= $link->url('doctor.index') ?>">Lekári</a></li>
                <?php if ($role === \App\Models\User::ROLE_PATIENT || $role === \App\Models\User::ROLE_DOCTOR) : ?>
                    <li><a href="<?= $link->url('appointment.index') ?>">Moje termíny</a></li>
                <?php endif ?>
                <?php if ($role === \App\Models\User::ROLE_ADMIN) : ?>
                    <li><a href="<?= $link->url('admin.index') ?>">Administrácia</a></li>
                    <li><a href="<?= $link->url('doctor.manage') ?>">Správa lekárov</a></li>
                    <li><a href="<?= $link->url('specialization.index') ?>">Špecializácie</a></li>
                <?php endif ?>
            </ul>
            <div class="nav-auth">
                <?php if ($user->isLoggedIn()) : ?>
                    <span class="nav-user"><?= e($user->getName()) ?> <span class="muted">(<?= \App\Models\User::ROLE_LABELS[$role] ?>)</span></span>
                    <?php // odhlásenie cez POST formulár – obyčajný odkaz (GET) by mohol spustiť ktokoľvek, napr. cez obrázok na inej stránke ?>
                    <form method="post" action="<?= $link->url('auth.logout') ?>">
                        <button type="submit" class="btn">Odhlásiť sa</button>
                    </form>
                <?php else : ?>
                    <a class="btn" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
                    <a class="btn btn-primary" href="<?= $link->url('auth.register') ?>">Registrovať sa</a>
                <?php endif ?>
            </div>
        </nav>
    </div>
</header>

<main>
    <div class="container">
        <?= $contentHTML ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© 2026 MediTermín</p>
        <ul>
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Kontakt</a></li>
            <li><a href="#">Časté vyhľadávanie</a></li>
        </ul>
    </div>
</footer>
</body>
</html>