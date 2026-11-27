<?php

namespace App\Support;

/**
 * Canonical mock data for the Events & Ticketing template —
 * mirrors events/react src/data/{mock,query,types}.ts.
 *
 * Raw values (titles, dates, prices…) live here and are serialized into the
 * page (window.EV) so the Alpine stores (ev-events: events/tiers/orders/
 * tickets/attendees) read the exact same source as the React zustand stores.
 * Human labels (category names, statuses) render via the JS i18n bundle.
 */
class EvData
{
    /** Service fee applied on the subtotal (mirrors stores/cart.ts FEE_RATE). */
    public const FEE_RATE = 0.1;

    // Curated Unsplash set — shows, festivais, palcos, plateia (IDs verificados).
    private const EV_IMG = [
        '1470229722913-7c0e2dbbafd3', '1429962714451-bb934ecdc4ec', '1506157786151-b8491531f063',
        '1540575467063-178a50c2df87', '1492684223066-81342ee5ff30', '1514525253161-7a46d19cd819',
        '1516450360452-9312f5e86fc7', '1459749411175-04bf5292ceea', '1533174072545-7a4b6ad7a6c3',
        '1561489413-985b06da5bee',   '1488590528505-98d2b5aba04b', '1558618666-fcd25c85cd64',
    ];

    private static function evHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return $h;
    }

    private static function cover(string $seed): string
    {
        $ids = self::EV_IMG;
        $id  = $ids[self::evHash($seed) % count($ids)];
        return "https://images.unsplash.com/photo-{$id}?w=800&h=480&fit=crop&q=70&auto=format";
    }

    /** ISO datetime N days from "now" at a given hour (mirrors mock.ts dayAt). */
    private static function dayAt(int $offsetDays, int $hour = 20): string
    {
        $d = new \DateTime('now');
        $d->modify("{$offsetDays} day");
        $d->setTime($hour, 0, 0);
        // Match JS toISOString() (UTC Z) shape closely enough for display/sorting.
        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    // ── Events ───────────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function events(): array
    {
        return [
            ['id' => 1, 'slug' => 'festival-luz-2026', 'title' => 'Festival Luz 2026', 'category' => 'show', 'date' => self::dayAt(18, 18), 'endDate' => self::dayAt(20, 23), 'venue' => 'Arena Anhembi', 'city' => 'São Paulo', 'address' => 'Av. Olavo Fontoura, 1209 — Santana', 'cover' => self::cover('festival'), 'description' => 'Três dias de música com mais de 40 atrações nacionais e internacionais espalhadas por quatro palcos. Estrutura completa de gastronomia, área de descanso e ativações.', 'organizer' => 'Luz Produções', 'status' => 'published', 'featured' => true, 'lat' => -23.515, 'lng' => -46.633],
            ['id' => 2, 'slug' => 'rock-na-praca', 'title' => 'Rock na Praça', 'category' => 'show', 'date' => self::dayAt(7, 19), 'venue' => 'Praça da Estação', 'city' => 'Belo Horizonte', 'address' => 'Praça Rui Barbosa, s/n — Centro', 'cover' => self::cover('rock'), 'description' => 'Uma noite dedicada ao rock independente mineiro, com bandas autorais e DJ set de encerramento.', 'organizer' => 'Coletivo Som da Praça', 'status' => 'published', 'featured' => true, 'lat' => -19.918, 'lng' => -43.939],
            ['id' => 3, 'slug' => 'hamlet-revisitado', 'title' => 'Hamlet Revisitado', 'category' => 'teatro', 'date' => self::dayAt(12, 21), 'venue' => 'Teatro Municipal', 'city' => 'Rio de Janeiro', 'address' => 'Praça Floriano, s/n — Centro', 'cover' => self::cover('hamlet'), 'description' => 'Releitura contemporânea do clássico de Shakespeare, em montagem premiada que mistura teatro físico e projeções.', 'organizer' => 'Cia. Palco Aberto', 'status' => 'published', 'featured' => true, 'lat' => -22.908, 'lng' => -43.176],
            ['id' => 4, 'slug' => 'workshop-react-avancado', 'title' => 'Workshop React Avançado', 'category' => 'curso', 'date' => self::dayAt(5, 9), 'endDate' => self::dayAt(5, 18), 'venue' => 'Hub Inovação', 'city' => 'Florianópolis', 'address' => 'Rod. SC-401, 8600 — Sapiens Parque', 'cover' => self::cover('react'), 'description' => 'Imersão prática de um dia em padrões avançados de React 19, performance, testes e arquitetura de componentes.', 'organizer' => 'DevSchool', 'status' => 'published', 'featured' => false, 'lat' => -27.43, 'lng' => -48.45],
            ['id' => 5, 'slug' => 'maratona-da-serra', 'title' => 'Maratona da Serra', 'category' => 'esporte', 'date' => self::dayAt(30, 6), 'venue' => 'Parque Estadual', 'city' => 'Campos do Jordão', 'address' => 'Av. Pedro Paulo, km 3 — Capivari', 'cover' => self::cover('maratona'), 'description' => 'Percursos de 5km, 10km e 21km em meio à Mata Atlântica, com cronometragem oficial e kit do atleta.', 'organizer' => 'Serra Running', 'status' => 'published', 'featured' => true, 'lat' => -22.739, 'lng' => -45.591],
            ['id' => 6, 'slug' => 'baile-neon', 'title' => 'Baile Neon', 'category' => 'festa', 'date' => self::dayAt(3, 23), 'venue' => 'Club Vortex', 'city' => 'São Paulo', 'address' => 'Rua Augusta, 1500 — Consolação', 'cover' => self::cover('neon'), 'description' => 'A maior festa neon da cidade volta com line-up de DJs residentes, pintura fluorescente e open de drinks até meia-noite.', 'organizer' => 'Vortex Entertainment', 'status' => 'published', 'featured' => false, 'lat' => -23.554, 'lng' => -46.66],
            ['id' => 7, 'slug' => 'sinfonica-classicos', 'title' => 'Sinfônica: Clássicos do Cinema', 'category' => 'show', 'date' => self::dayAt(22, 20), 'venue' => 'Sala São Paulo', 'city' => 'São Paulo', 'address' => 'Praça Júlio Prestes, 16 — Campos Elíseos', 'cover' => self::cover('sinfonica'), 'description' => 'Orquestra completa interpretando trilhas inesquecíveis do cinema, com regência convidada e telão.', 'organizer' => 'Filarmônica SP', 'status' => 'published', 'featured' => false, 'lat' => -23.534, 'lng' => -46.643],
            ['id' => 8, 'slug' => 'comedia-stand-up-night', 'title' => 'Stand-Up Comedy Night', 'category' => 'teatro', 'date' => self::dayAt(9, 21), 'venue' => 'Teatro Rival', 'city' => 'Rio de Janeiro', 'address' => 'Rua Álvaro Alvim, 33 — Cinelândia', 'cover' => self::cover('standup'), 'description' => 'Quatro comediantes, uma noite de improviso e muito humor afiado. Classificação 16 anos.', 'organizer' => 'Riso Produções', 'status' => 'published', 'featured' => false, 'lat' => -22.911, 'lng' => -43.176],
            ['id' => 9, 'slug' => 'bootcamp-design-ux', 'title' => 'Bootcamp Design UX', 'category' => 'curso', 'date' => self::dayAt(40, 9), 'endDate' => self::dayAt(42, 17), 'venue' => 'Espaço Criativo', 'city' => 'Curitiba', 'address' => 'Rua XV de Novembro, 700 — Centro', 'cover' => self::cover('uxbootcamp'), 'description' => 'Três dias de bootcamp intensivo de UX: pesquisa, prototipação, testes de usabilidade e portfólio.', 'organizer' => 'UX Lab', 'status' => 'draft', 'featured' => false, 'lat' => -25.428, 'lng' => -49.273],
            ['id' => 10, 'slug' => 'classico-regional', 'title' => 'Clássico Regional de Futebol', 'category' => 'esporte', 'date' => self::dayAt(14, 16), 'venue' => 'Estádio Central', 'city' => 'Porto Alegre', 'address' => 'Av. Padre Cacique, 891 — Praia de Belas', 'cover' => self::cover('futebol'), 'description' => 'O clássico que para a cidade. Arquibancadas, cadeiras e camarotes disponíveis.', 'organizer' => 'Federação Estadual', 'status' => 'published', 'featured' => false, 'lat' => -30.071, 'lng' => -51.235],
            ['id' => 11, 'slug' => 'reveillon-na-orla', 'title' => 'Réveillon na Orla', 'category' => 'festa', 'date' => self::dayAt(60, 22), 'venue' => 'Praia de Iracema', 'city' => 'Fortaleza', 'address' => 'Av. Beira Mar, s/n — Meireles', 'cover' => self::cover('reveillon'), 'description' => 'Virada do ano à beira-mar com shows ao vivo, queima de fogos de 12 minutos e área lounge premium.', 'organizer' => 'Litoral Eventos', 'status' => 'published', 'featured' => true, 'lat' => -3.72, 'lng' => -38.51],
            ['id' => 12, 'slug' => 'mostra-jazz-encerrada', 'title' => 'Mostra de Jazz', 'category' => 'show', 'date' => self::dayAt(-20, 20), 'venue' => 'Centro Cultural', 'city' => 'São Paulo', 'address' => 'Rua Vergueiro, 1000 — Paraíso', 'cover' => self::cover('jazz'), 'description' => 'Edição encerrada da mostra anual de jazz, com músicos de oito países e jam sessions abertas.', 'organizer' => 'Jazz Coletivo', 'status' => 'ended', 'featured' => false, 'lat' => -23.571, 'lng' => -46.64],
        ];
    }

    public static function findEvent(string $slug): ?array
    {
        foreach (self::events() as $e) {
            if ($e['slug'] === $slug) {
                return $e;
            }
        }
        return null;
    }

    public static function findEventById(int $id): ?array
    {
        foreach (self::events() as $e) {
            if ($e['id'] === $id) {
                return $e;
            }
        }
        return null;
    }

    // ── Ticket tiers ───────────────────────────────────────────────────────────

    /** @param list<array<string,mixed>> $seeds @return list<array<string,mixed>> */
    private static function tiersFor(int $eventId, array $seeds): array
    {
        $out = [];
        foreach ($seeds as $i => $s) {
            $out[] = [
                'id' => "t{$eventId}-" . ($i + 1),
                'eventId' => $eventId,
                'name' => $s['name'],
                'price' => $s['price'],
                'total' => $s['total'],
                'sold' => $s['sold'],
                'active' => $s['active'] ?? true,
            ];
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    public static function tiers(): array
    {
        return array_merge(
            self::tiersFor(1, [
                ['name' => '1º Lote', 'price' => 180, 'total' => 2000, 'sold' => 2000, 'active' => false],
                ['name' => '2º Lote', 'price' => 240, 'total' => 3000, 'sold' => 1820],
                ['name' => 'Pista Premium', 'price' => 380, 'total' => 1500, 'sold' => 640],
                ['name' => 'VIP', 'price' => 640, 'total' => 400, 'sold' => 210],
            ]),
            self::tiersFor(2, [
                ['name' => 'Pista', 'price' => 60, 'total' => 1200, 'sold' => 540],
                ['name' => 'Front Stage', 'price' => 110, 'total' => 300, 'sold' => 96],
            ]),
            self::tiersFor(3, [
                ['name' => 'Plateia', 'price' => 90, 'total' => 600, 'sold' => 410],
                ['name' => 'Balcão', 'price' => 60, 'total' => 400, 'sold' => 180],
                ['name' => 'Camarote', 'price' => 150, 'total' => 80, 'sold' => 64],
            ]),
            self::tiersFor(4, [
                ['name' => 'Inscrição', 'price' => 320, 'total' => 80, 'sold' => 53],
                ['name' => 'Inscrição + Mentoria', 'price' => 520, 'total' => 20, 'sold' => 11],
            ]),
            self::tiersFor(5, [
                ['name' => '5km', 'price' => 90, 'total' => 1500, 'sold' => 980],
                ['name' => '10km', 'price' => 120, 'total' => 1200, 'sold' => 760],
                ['name' => '21km', 'price' => 160, 'total' => 800, 'sold' => 540],
            ]),
            self::tiersFor(6, [
                ['name' => '1º Lote', 'price' => 50, 'total' => 800, 'sold' => 800, 'active' => false],
                ['name' => 'Pista', 'price' => 80, 'total' => 1000, 'sold' => 430],
                ['name' => 'Open Bar', 'price' => 160, 'total' => 300, 'sold' => 120],
            ]),
            self::tiersFor(7, [
                ['name' => 'Plateia Inferior', 'price' => 140, 'total' => 700, 'sold' => 520],
                ['name' => 'Plateia Superior', 'price' => 90, 'total' => 500, 'sold' => 300],
            ]),
            self::tiersFor(8, [
                ['name' => 'Mesa', 'price' => 70, 'total' => 200, 'sold' => 150],
                ['name' => 'Cadeira', 'price' => 50, 'total' => 300, 'sold' => 210],
            ]),
            self::tiersFor(9, [
                ['name' => 'Inscrição', 'price' => 890, 'total' => 60, 'sold' => 0],
                ['name' => 'Early Bird', 'price' => 690, 'total' => 30, 'sold' => 0, 'active' => false],
            ]),
            self::tiersFor(10, [
                ['name' => 'Arquibancada', 'price' => 40, 'total' => 8000, 'sold' => 5200],
                ['name' => 'Cadeira', 'price' => 90, 'total' => 3000, 'sold' => 1800],
                ['name' => 'Camarote', 'price' => 350, 'total' => 200, 'sold' => 140],
            ]),
            self::tiersFor(11, [
                ['name' => 'Pista', 'price' => 120, 'total' => 5000, 'sold' => 2300],
                ['name' => 'Lounge Premium', 'price' => 480, 'total' => 800, 'sold' => 290],
                ['name' => 'Open Premium', 'price' => 720, 'total' => 300, 'sold' => 88],
            ]),
            self::tiersFor(12, [
                ['name' => 'Inteira', 'price' => 60, 'total' => 500, 'sold' => 500, 'active' => false],
            ]),
        );
    }

    /** @return list<array<string,mixed>> */
    public static function tiersForEvent(int $eventId): array
    {
        return array_values(array_filter(self::tiers(), fn ($t) => $t['eventId'] === $eventId));
    }

    public static function tierRemaining(array $tier): int
    {
        return max(0, $tier['total'] - $tier['sold']);
    }

    /** Lowest price among active, available tiers (0 = sold out). */
    public static function eventPriceFrom(int $eventId): float
    {
        $active = array_filter(
            self::tiersForEvent($eventId),
            fn ($t) => $t['active'] && self::tierRemaining($t) > 0
        );
        if (empty($active)) {
            return 0;
        }
        return min(array_map(fn ($t) => $t['price'], $active));
    }

    // ── Orders ───────────────────────────────────────────────────────────────

    private const BUYERS = [
        ['Mariana Costa', 'mariana.costa@email.com'],
        ['Rafael Lima', 'rafael.lima@email.com'],
        ['Beatriz Souza', 'beatriz.souza@email.com'],
        ['Lucas Pereira', 'lucas.pereira@email.com'],
        ['Camila Rocha', 'camila.rocha@email.com'],
        ['Thiago Alves', 'thiago.alves@email.com'],
        ['Juliana Dias', 'juliana.dias@email.com'],
        ['Pedro Santos', 'pedro.santos@email.com'],
        ['Aline Martins', 'aline.martins@email.com'],
        ['Bruno Ferreira', 'bruno.ferreira@email.com'],
    ];

    /** @return list<array<string,mixed>> */
    public static function orders(): array
    {
        $events = self::events();
        $byId = [];
        foreach ($events as $e) {
            $byId[$e['id']] = $e;
        }
        $sellable = array_values(array_filter(self::tiers(), fn ($t) => $t['active'] && $t['sold'] > 0));
        $count = count($sellable);
        $payments = ['card', 'pix', 'boleto'];
        $orders = [];
        for ($i = 0; $i < 30; $i++) {
            $tier = $sellable[$i % $count];
            $event = $byId[$tier['eventId']];
            [$buyerName, $buyerEmail] = self::BUYERS[$i % count(self::BUYERS)];
            $qty = ($i % 3) + 1;
            $subtotal = $tier['price'] * $qty;
            $fee = round($subtotal * self::FEE_RATE * 100) / 100;
            $payment = $payments[$i % 3];
            $status = $i % 7 === 0 ? 'pending' : 'paid';
            $daysAgo = ($i % 25) + 1;
            $created = new \DateTime('now');
            $created->modify("-{$daysAgo} day");
            $orders[] = [
                'id' => 'o-' . (1000 + $i),
                'code' => 'EVT-' . (48230 + $i * 7),
                'createdAt' => $created->format('Y-m-d\TH:i:s.000\Z'),
                'buyerName' => $buyerName,
                'buyerEmail' => $buyerEmail,
                'lines' => [[
                    'tierId' => $tier['id'],
                    'tierName' => $tier['name'],
                    'eventId' => $event['id'],
                    'eventTitle' => $event['title'],
                    'unitPrice' => $tier['price'],
                    'qty' => $qty,
                ]],
                'subtotal' => $subtotal,
                'fee' => $fee,
                'total' => $subtotal + $fee,
                'payment' => $payment,
                'status' => $status,
            ];
        }
        return $orders;
    }

    // ── Emitted tickets ──────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function tickets(): array
    {
        $tickets = [];
        $n = 0;
        foreach (self::orders() as $order) {
            if ($order['status'] !== 'paid') {
                continue;
            }
            foreach ($order['lines'] as $line) {
                for ($q = 0; $q < $line['qty']; $q++) {
                    $n++;
                    $tickets[] = [
                        'id' => "tk-{$n}",
                        'code' => 'TK' . strtoupper(base_convert((string) (900000 + $n * 13), 10, 36)) . '-' . $line['eventId'],
                        'orderId' => $order['id'],
                        'eventId' => $line['eventId'],
                        'eventTitle' => $line['eventTitle'],
                        'tierId' => $line['tierId'],
                        'tierName' => $line['tierName'],
                        'attendeeName' => $order['buyerName'],
                        'attendeeEmail' => $order['buyerEmail'],
                        'checkedIn' => $n % 3 === 0,
                        'checkedInAt' => $n % 3 === 0 ? (new \DateTime('now'))->format('Y-m-d\TH:i:s.000\Z') : null,
                    ];
                }
            }
        }
        return $tickets;
    }

    // ── Attendees ──────────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function attendees(): array
    {
        $orders = self::orders();
        $byOrder = [];
        foreach ($orders as $o) {
            $byOrder[$o['id']] = $o;
        }
        $out = [];
        foreach (self::tickets() as $i => $tk) {
            $out[] = [
                'id' => 5000 + $i,
                'name' => $tk['attendeeName'],
                'email' => $tk['attendeeEmail'],
                'eventId' => $tk['eventId'],
                'ticketCode' => $tk['code'],
                'tierName' => $tk['tierName'],
                'checkedIn' => $tk['checkedIn'],
                'purchasedAt' => $byOrder[$tk['orderId']]['createdAt'] ?? (new \DateTime('now'))->format('Y-m-d\TH:i:s.000\Z'),
            ];
        }
        return $out;
    }

    // ── Dashboard metrics & series ─────────────────────────────────────────────

    /** @return array<string,mixed> */
    public static function salesSeries(): array
    {
        return [
            'categories' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
            'sales' => [320, 410, 380, 520, 610, 740],
            'revenue' => [42000, 53800, 49200, 71500, 82400, 98600],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function categoryData(): array
    {
        return [
            ['category' => 'show', 'events' => 4, 'revenue' => 156000],
            ['category' => 'festa', 'events' => 2, 'revenue' => 88000],
            ['category' => 'esporte', 'events' => 2, 'revenue' => 64000],
            ['category' => 'teatro', 'events' => 2, 'revenue' => 31000],
            ['category' => 'curso', 'events' => 2, 'revenue' => 28000],
        ];
    }

    /** Derived dashboard KPIs (mirror query.ts computeMetrics). @return array<string,mixed> */
    public static function metrics(): array
    {
        $paid = array_filter(self::orders(), fn ($o) => $o['status'] === 'paid');
        $ticketsSold = 0;
        $revenue = 0;
        foreach ($paid as $o) {
            foreach ($o['lines'] as $l) {
                $ticketsSold += $l['qty'];
            }
            $revenue += $o['total'];
        }
        $tickets = self::tickets();
        $checkedIn = count(array_filter($tickets, fn ($t) => $t['checkedIn']));
        return [
            'totalSales' => count($paid),
            'ticketsSold' => $ticketsSold,
            'revenue' => $revenue,
            'checkInRate' => count($tickets) === 0 ? 0 : (int) round(($checkedIn / count($tickets)) * 100),
        ];
    }

    /** Demo organizer identity shown on the public ticket area. */
    public const DEMO_BUYER = ['name' => 'Visitante Demo', 'email' => 'organizador@eventos.com'];

    /** @return list<string> */
    public static function categories(): array
    {
        return ['show', 'teatro', 'curso', 'esporte', 'festa'];
    }

    /** @return list<string> */
    public static function cities(): array
    {
        $cities = array_unique(array_map(fn ($e) => $e['city'], self::events()));
        sort($cities);
        return array_values($cities);
    }
}
