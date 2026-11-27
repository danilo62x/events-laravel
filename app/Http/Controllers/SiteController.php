<?php

namespace App\Http\Controllers;

use App\Support\EvData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function events(Request $request): View
    {
        return view('pages.events', [
            'pageTitle' => 'Eventos',
            'initialQuery' => (string) $request->query('q', ''),
            'initialCategory' => (string) $request->query('cat', ''),
        ]);
    }

    public function event(string $slug): View
    {
        $event = EvData::findEvent($slug);
        abort_if($event === null, 404);

        return view('pages.event', [
            'pageTitle' => $event['title'],
            'event' => $event,
            'tiers' => EvData::tiersForEvent($event['id']),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
