<?php
// Moje termíny pacienta a lekára, zrušenie termínu – vytvorené s pomocou AI (Claude)
// Autorizácia podľa roly a vlastníka záznamu podľa wiki frameworku, kapitola 26 – Autorizácia.

namespace App\Controllers;

use App\Core\SecuredController;
use App\Helpers\DoctorSchedule;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use DateTimeImmutable;
use DateTimeZone;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AppointmentController extends SecuredController
{
    /**
     * Termíny majú len pacienti a lekári. Zrušiť termín môže len ten, komu patrí – pacient svoj, lekár termín u seba.
     * Kontrola je na serveri, takže ani zadanie iného id do formulára (alebo cez nástroje prehliadača) nepomôže.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => $this->hasRole($request, User::ROLE_PATIENT, User::ROLE_DOCTOR),
            'cancel' => $this->hasRole($request, User::ROLE_PATIENT, User::ROLE_DOCTOR)
                && $this->isOwner(Appointment::getOne((int)$request->value('id'))),
            default => false,
        };
    }

    /**
     * Read – nadchádzajúce termíny a história prihláseného pacienta alebo lekára.
     */
    public function index(Request $request): Response
    {
        if ($this->user->getRole() === User::ROLE_DOCTOR) {
            $doctor = $this->currentDoctor();
            $appointments = $doctor === null ? [] : Appointment::getAll('`doctor_id` = ?', [$doctor->getId()]);
        } else {
            $appointments = Appointment::getAll('`patient_id` = ?', [$this->user->getId()]);
        }

        // Ku každému termínu pripravíme lekára (s menom a klinikou) a pacienta – pohľad do databázy nesiaha
        $upcoming = [];
        $past = [];
        $now = new DateTimeImmutable('now', new DateTimeZone(DoctorSchedule::TIMEZONE));
        foreach ($appointments as $appointment) {
            $doctor = $appointment->getDoctor();
            $item = [
                'appointment' => $appointment,
                'doctorUser' => $doctor->getUser(),
                'clinic' => $doctor->getClinic(),
                'patient' => $appointment->getPatient(),
                'canCancel' => $this->canBeCancelled($appointment, $now),
            ];
            if ($this->startsAt($appointment) > $now) {
                $upcoming[] = $item;
            } else {
                $past[] = $item;
            }
        }

        // nadchádzajúce od najbližšieho, história od najnovšieho
        usort($upcoming, fn($a, $b) => $this->startsAt($a['appointment']) <=> $this->startsAt($b['appointment']));
        usort($past, fn($a, $b) => $this->startsAt($b['appointment']) <=> $this->startsAt($a['appointment']));

        $isDoctor = $this->user->getRole() === User::ROLE_DOCTOR;
        $session = $this->app->getSession();
        $flash = $session->get('flash');
        $flashError = $session->get('flashError');
        $session->remove('flash');
        $session->remove('flashError');

        return $this->html(compact('upcoming', 'past', 'isDoctor', 'flash', 'flashError'));
    }

    /**
     * Zrušenie termínu. Pacient ho ruší ako pacient, lekár ako lekár – podľa toho sa nastaví stav.
     * Uvoľnený čas (slot_taken = NULL) sa hneď znova ponúkne v profile lekára.
     */
    public function cancel(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $appointment = Appointment::getOne((int)$request->post('id'));
        if ($appointment === null) {
            throw new HttpException(404, 'Termín neexistuje');
        }

        $session = $this->app->getSession();
        $now = new DateTimeImmutable('now', new DateTimeZone(DoctorSchedule::TIMEZONE));
        if (!$this->canBeCancelled($appointment, $now)) {
            $session->set('flashError', 'Tento termín už nie je možné zrušiť.');
        } else {
            $appointment->setStatus($this->user->getRole() === User::ROLE_DOCTOR
                ? Appointment::STATUS_CANCELLED_DOCTOR
                : Appointment::STATUS_CANCELLED_PATIENT);
            $appointment->save();
            $session->set('flash', 'Termín ' . $this->startsAt($appointment)->format('j. n. Y \o H:i') . ' bol zrušený.');
        }

        return $this->redirect($this->url('appointment.index'))->setStatusCode(303);
    }

    /**
     * Patrí termín prihlásenému používateľovi? Neexistujúci termín povolíme – akcia sama vráti chybu 404.
     */
    private function isOwner(?Appointment $appointment): bool
    {
        if ($appointment === null) {
            return true;
        }
        if ($this->user->getRole() === User::ROLE_DOCTOR) {
            return $appointment->getDoctorId() === $this->currentDoctor()?->getId();
        }
        return $appointment->getPatientId() === $this->user->getId();
    }

    /**
     * Lekár prihláseného používateľa (tabuľka doctors, stĺpec user_id), alebo null.
     */
    private function currentDoctor(): ?Doctor
    {
        return Doctor::getAll('`user_id` = ?', [$this->user->getId()])[0] ?? null;
    }

    /**
     * Zrušiť sa dá len naplánovaný termín, ktorý ešte nezačal.
     */
    private function canBeCancelled(Appointment $appointment, DateTimeImmutable $now): bool
    {
        return $appointment->getStatus() === Appointment::STATUS_SCHEDULED && $this->startsAt($appointment) > $now;
    }

    /**
     * Dátum a čas začiatku termínu v slovenskom čase.
     */
    private function startsAt(Appointment $appointment): DateTimeImmutable
    {
        return new DateTimeImmutable($appointment->getAppointmentDate() . ' ' . $appointment->getStartTime(),
            new DateTimeZone(DoctorSchedule::TIMEZONE));
    }
}
