<?php
// Moje termíny – vytvorené s pomocou AI (Claude)

/** @var array<array{appointment: \App\Models\Appointment, doctorUser: \App\Models\User, clinic: \App\Models\Clinic, patient: \App\Models\User, canCancel: bool}> $upcoming */
/** @var array<array{appointment: \App\Models\Appointment, doctorUser: \App\Models\User, clinic: \App\Models\Clinic, patient: \App\Models\User, canCancel: bool}> $past */
/** @var bool $isDoctor lekár vidí pri termíne pacienta, pacient lekára */
/** @var string|null $flash */
/** @var string|null $flashError */
/** @var \Framework\Support\LinkGenerator $link */

// Názvy stavov termínu na zobrazenie
$statusLabels = [
    \App\Models\Appointment::STATUS_SCHEDULED => 'Naplánovaný',
    \App\Models\Appointment::STATUS_COMPLETED => 'Vybavený',
    \App\Models\Appointment::STATUS_CANCELLED_PATIENT => 'Zrušil pacient',
    \App\Models\Appointment::STATUS_CANCELLED_DOCTOR => 'Zrušil lekár',
    \App\Models\Appointment::STATUS_PATIENT_DIDNT_COME => 'Pacient neprišiel',
];
?>
<h1>Moje termíny</h1>

<?php if ($flash !== null) : ?>
    <p class="flash" role="status"><?= e($flash) ?></p>
<?php endif ?>
<?php if ($flashError !== null) : ?>
    <p class="flash flash-error" role="alert"><?= e($flashError) ?></p>
<?php endif ?>

<?php foreach (['Nadchádzajúce' => $upcoming, 'História' => $past] as $title => $items) : ?>
    <h2><?= $title ?></h2>
    <?php if (count($items) === 0) : ?>
        <p class="empty"><?= $title === 'Nadchádzajúce' ? 'Nemáte žiadne nadchádzajúce termíny.' : 'Zatiaľ tu nie sú žiadne termíny.' ?></p>
    <?php else : ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                <tr>
                    <th scope="col">Dátum a čas</th>
                    <th scope="col"><?= $isDoctor ? 'Pacient' : 'Lekár' ?></th>
                    <th scope="col">Ambulancia</th>
                    <th scope="col">Stav</th>
                    <th scope="col"><span class="sr-only">Akcie</span></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item) : ?>
                    <?php $appointment = $item['appointment'] ?>
                    <tr>
                        <td data-label="Dátum a čas">
                            <strong><?= date('j. n. Y', strtotime($appointment->getAppointmentDate())) ?></strong>
                            <?= substr($appointment->getStartTime(), 0, 5) ?> – <?= substr($appointment->getEndTime(), 0, 5) ?>
                        </td>
                        <td data-label="<?= $isDoctor ? 'Pacient' : 'Lekár' ?>">
                            <?php if ($isDoctor) : ?>
                                <?= e($item['patient']->getFullName()) ?>
                                <?php if ($item['patient']->getPhone() !== null) : ?>
                                    <br><span class="muted"><?= e($item['patient']->getPhone()) ?></span>
                                <?php endif ?>
                            <?php else : ?>
                                <a href="<?= $link->url('doctor.show', ['id' => $appointment->getDoctorId()]) ?>"><?= e($item['doctorUser']->getFullName()) ?></a>
                            <?php endif ?>
                        </td>
                        <td data-label="Ambulancia"><?= e($item['clinic']->getFullAddress()) ?></td>
                        <td data-label="Stav">
                            <span class="badge<?= $appointment->isCancelled() ? ' badge-off' : '' ?>"><?= $statusLabels[$appointment->getStatus()] ?></span>
                        </td>
                        <td>
                            <?php if ($item['canCancel']) : ?>
                                <div class="row-actions">
                                    <form method="post" action="<?= $link->url('appointment.cancel') ?>"
                                          data-confirm="Naozaj chcete zrušiť termín <?= date('j. n.', strtotime($appointment->getAppointmentDate())) ?> o <?= substr($appointment->getStartTime(), 0, 5) ?>?">
                                        <input type="hidden" name="id" value="<?= $appointment->getId() ?>">
                                        <button type="submit" class="btn btn-danger">Zrušiť</button>
                                    </form>
                                </div>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
<?php endforeach ?>
