<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Organizer area (auth-gated). Mirrors events/react src/pages/app/*.
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function checkin(): View
    {
        return view('pages.app.checkin', ['pageTitle' => 'Check-in']);
    }

    public function attendees(): View
    {
        return view('pages.app.attendees', ['pageTitle' => 'Participantes']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
