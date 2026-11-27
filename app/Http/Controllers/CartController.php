<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public cart / checkout / my-tickets pages. All state (cart lines, orders,
 * issued tickets) lives client-side in the Alpine stores (ev-cart / ev-events)
 * mirroring the React zustand stores — these actions only render the shells.
 */
class CartController extends Controller
{
    public function cart(): View
    {
        return view('pages.cart', ['pageTitle' => 'Carrinho']);
    }

    public function checkout(): View
    {
        return view('pages.checkout', ['pageTitle' => 'Finalizar compra']);
    }

    public function myTickets(): View
    {
        return view('pages.my-tickets', ['pageTitle' => 'Meus ingressos']);
    }
}
