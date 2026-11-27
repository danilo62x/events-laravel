{{-- Shared <head> contents + window.EV bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Eventos — Ingressos & Bilheteria</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors events/react src/data + stores).
    window.EV = {
        events: @json(\App\Support\EvData::events()),
        tiers: @json(\App\Support\EvData::tiers()),
        orders: @json(\App\Support\EvData::orders()),
        tickets: @json(\App\Support\EvData::tickets()),
        attendees: @json(\App\Support\EvData::attendees()),
        categories: @json(\App\Support\EvData::categories()),
        cities: @json(\App\Support\EvData::cities()),
        demoBuyer: @json(\App\Support\EvData::DEMO_BUYER),
        user: @json(session('user')),
    };
</script>
@stack('head')
