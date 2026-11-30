<?php
// Administrácia – prehľad pre administrátora – vytvorené s pomocou AI (Claude), upravené autorom

namespace App\Controllers;

use App\Core\SecuredController;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\User;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AdminController extends SecuredController
{
    /**
     * Celá administrácia je len pre administrátora.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => $this->hasRole($request, User::ROLE_ADMIN),
            default => false,
        };
    }

    /**
     * Prehľad s počtami záznamov a odkazmi na správu.
     */
    public function index(Request $request): Response
    {
        $counts = [
            'doctors' => Doctor::getCount(),
            'patients' => User::getCount('`role` = ?', [User::ROLE_PATIENT]),
            'specializations' => Specialization::getCount(),
            'appointments' => Appointment::getCount('`status` = ?', [Appointment::STATUS_SCHEDULED]),
        ];

        $session = $this->app->getSession();
        $flash = $session->get('flash');
        $session->remove('flash');

        return $this->html(compact('counts', 'flash'));
    }
}
