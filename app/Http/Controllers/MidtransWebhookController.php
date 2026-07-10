<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Midtrans webhook', $payload);

        $orderId = $payload['order_id'] ?? null;
        $status = $payload['transaction_status'] ?? null;

        if (! $orderId) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $transaction = Transaction::where('order_id', $orderId)->first();

        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if (in_array($transaction->status, ['paid', 'expired', 'failed'])) {
            return response()->json(['message' => 'Already processed']);
        }

        DB::transaction(function () use ($transaction, $status) {
            if (in_array($status, ['settlement', 'capture'])) {
                $transaction->update(['status' => 'paid']);
            } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
                $transaction->update(['status' => 'expired']);

                $tickets = Ticket::where('transaction_id', $transaction->id)->get();
                $grouped = $tickets->groupBy('event_id');

                foreach ($grouped as $eventId => $eventTickets) {
                    Event::where('id', $eventId)->increment('stock', $eventTickets->count());
                }

                Ticket::where('transaction_id', $transaction->id)->delete();
            }
        });

        return response()->json(['message' => 'Webhook received']);
    }
}
