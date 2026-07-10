<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function dashboard()
    {
        $carts = Cart::with('event')->where('user_id', Auth::id())->get();
        $totalCartPrice = $carts->sum(fn ($cart) => $cart->qty * $cart->event->price);
        $transactions = Transaction::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', compact('carts', 'totalCartPrice', 'transactions'));
    }

    public function checkout(Request $request)
    {
        $carts = Cart::with('event')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return back()->withErrors(['pesan' => 'Keranjang Anda kosong.']);
        }

        DB::transaction(function () use ($carts) {
            foreach ($carts as $cart) {
                if ($cart->event->stock < $cart->qty) {
                    throw new \Exception('Stok tiket untuk ' . $cart->event->title . ' tidak mencukupi.');
                }
            }

            $totalAmount = $carts->sum(fn ($cart) => $cart->event->price * $cart->qty);
            $orderId = 'TRX-' . time() . '-' . Auth::id();

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'order_id' => $orderId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'snap_token' => 'mock-' . uniqid(),
            ]);

            foreach ($carts as $cart) {
                $cart->event->decrement('stock', $cart->qty);

                for ($i = 0; $i < $cart->qty; $i++) {
                    Ticket::create([
                        'transaction_id' => $transaction->id,
                        'event_id' => $cart->event_id,
                        'ticket_code' => strtoupper(uniqid('TIX-')),
                    ]);
                }
            }

            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('user.dashboard')->with('success', 'Checkout berhasil. Silakan lanjutkan pembayaran.');
    }

    public function completePayment(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->update(['status' => 'paid']);

        return redirect()->route('user.dashboard')->with('success', 'Pembayaran berhasil. Tiket Anda siap digunakan.');
    }

    public function showTicket(Ticket $ticket)
    {
        if ($ticket->transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $ticket->load('event', 'transaction');

        return view('user.ticket', compact('ticket'));
    }
}
