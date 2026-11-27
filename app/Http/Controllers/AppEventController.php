<?php

namespace App\Http\Controllers;

use App\Support\EvData;
use Illuminate\View\View;

/**
 * Organizer event management — list (with create/edit modal, publish/end) and
 * per-event sales & tiers. CRUD mutations happen client-side in the ev-events
 * Alpine store (mirroring the React zustand store).
 */
class AppEventController extends Controller
{
    public function index(): View
    {
        return view('pages.app.events', ['pageTitle' => 'Meus eventos']);
    }

    public function sales(int $id): View
    {
        $event = EvData::findEventById($id);

        return view('pages.app.event-sales', [
            'pageTitle' => $event['title'] ?? 'Vendas & lotes',
            'eventId' => $id,
            'event' => $event,
        ]);
    }
}
