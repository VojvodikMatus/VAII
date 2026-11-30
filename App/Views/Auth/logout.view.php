<?php
// Stránka po odhlásení – vytvorené s pomocou AI (Claude)

/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="auth-box">
    <h1>Boli ste odhlásený</h1>
    <p>Ďakujeme, že používate MediTermín.</p>
    <div class="form-actions">
        <a class="btn btn-primary" href="<?= $link->url('auth.login') ?>">Prihlásiť sa znova</a>
        <a class="btn" href="<?= $link->url('home.index') ?>">Na úvodnú stránku</a>
    </div>
</div>
