<?php
// Registračný formulár pacienta – vytvorené s pomocou AI (Claude)

/** @var \App\Models\User $newUser zadané údaje (pri chybe sa vrátia do formulára) */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="auth-box">
    <h1>Registrácia pacienta</h1>

    <?php if (count($errors) > 0) : ?>
        <div class="form-errors" role="alert">
            <ul>
                <?php foreach ($errors as $error) : ?>
                    <li><?= e($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form class="data-form" method="post" data-validate action="<?= $link->url('auth.register') ?>">
        <div class="form-row">
            <div class="field">
                <label for="firstName">Meno</label>
                <input type="text" id="firstName" name="firstName" maxlength="50" required autocomplete="given-name"
                       value="<?= e($newUser->getFirstName()) ?>">
            </div>
            <div class="field">
                <label for="lastName">Priezvisko</label>
                <input type="text" id="lastName" name="lastName" maxlength="50" required autocomplete="family-name"
                       value="<?= e($newUser->getLastName()) ?>">
            </div>
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="100" required autocomplete="email"
                   value="<?= e($newUser->getEmail()) ?>">
        </div>
        <div class="field">
            <label for="phone">Telefón (nepovinné)</label>
            <input type="tel" id="phone" name="phone" maxlength="20" autocomplete="tel" placeholder="+421 900 123 456"
                   value="<?= e($newUser->getPhone()) ?>">
        </div>
        <div class="form-row">
            <div class="field">
                <label for="password">Heslo</label>
                <?php // heslo sa nikdy nevypisuje späť do formulára ?>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password2">Heslo znova</label>
                <?php // data-match: JavaScript skontroluje, že sa zhoduje s políčkom password (server to kontroluje tiež) ?>
                <input type="password" id="password2" name="password2" minlength="8" required autocomplete="new-password"
                       data-match="password" data-message="Heslá sa nezhodujú.">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
        </div>
    </form>

    <p class="auth-switch">Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa</a>.</p>
</div>
