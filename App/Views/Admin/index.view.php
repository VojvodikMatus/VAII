<?php
// Administrácia – prehľad – vytvorené s pomocou AI (Claude)

/** @var array{doctors: int, patients: int, specializations: int, appointments: int} $counts */
/** @var string|null $flash */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Administrácia</h1>

<?php if ($flash !== null) : ?>
    <p class="flash" role="status"><?= e($flash) ?></p>
<?php endif ?>

<ul class="stat-list">
    <li>
        <span class="stat-number"><?= $counts['doctors'] ?></span> lekárov
        <a href="<?= $link->url('doctor.manage') ?>">Správa lekárov</a>
    </li>
    <li>
        <span class="stat-number"><?= $counts['specializations'] ?></span> špecializácií
        <a href="<?= $link->url('specialization.index') ?>">Správa špecializácií</a>
    </li>
    <li>
        <span class="stat-number"><?= $counts['patients'] ?></span> pacientov
    </li>
    <li>
        <span class="stat-number"><?= $counts['appointments'] ?></span> naplánovaných termínov
    </li>
</ul>
