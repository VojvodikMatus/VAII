<?php
// Prihlasovací formulár – vytvorené s pomocou AI (Claude)

/** @var string $email naposledy zadaný e-mail (pri chybe ho netreba písať znova) */
/** @var string|null $message chybové hlásenie */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="auth-box">
    <h1>Prihlásenie</h1>

    <?php if ($message !== null) : ?>
        <p class="flash flash-error" role="alert"><?= e($message) ?></p>
    <?php endif ?>

    <form class="data-form" method="post" data-validate action="<?= $link->url('auth.login') ?>">
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="100" required autocomplete="username"
                   value="<?= e($email) ?>" <?= $email === '' ? 'autofocus' : '' ?>>
        </div>
        <div class="field">
            <label for="password">Heslo</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                <?= $email !== '' ? 'autofocus' : '' ?>>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
        </div>
    </form>

    <p class="auth-switch">Ešte nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a>.</p>
</div>
