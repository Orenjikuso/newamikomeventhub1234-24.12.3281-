<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1']]);

        if ($request->qty > $event->stock) {
            return back()->withErrors(['qty' => 'Kuantitas melebihi stok tiket yang tersedia.']);
        }

        $cart = Cart::where('user_id', Auth::id())->where('event_id', $event->id)->first();

        if ($cart) {
            $newQty = $cart->qty + $request->qty;

            if ($newQty > $event->stock) {
                return back()->withErrors(['qty' => 'Total tiket di keranjang Anda melebihi stok tersedia.']);
            }

            $cart->update(['qty' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id,
                'qty' => $request->qty,
            ]);
        }

        return redirect()->route('user.dashboard')->with('success', 'Tiket berhasil ditambahkan ke keranjang.');
    }
}
