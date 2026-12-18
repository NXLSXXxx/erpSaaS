<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $secret = (string) config('services.payments.webhook_secret');
        abort_unless($secret !== '', 503, 'El webhook de pagos no está configurado.');

        $signature = (string) $request->header('X-Webhook-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        abort_unless($signature !== '' && hash_equals($expected, $signature), 401, 'Firma de webhook no válida.');

        $data = $request->validate([
            'provider_subscription_id' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:active,trialing,past_due,canceled'],
            'ends_at' => ['nullable', 'date'],
        ]);
        $subscription = Subscription::where('provider_subscription_id', $data['provider_subscription_id'])->firstOrFail();
        $subscription->update(['status' => $data['status'], 'ends_at' => $data['ends_at'] ?? $subscription->ends_at, 'starts_at' => $subscription->starts_at ?? now()]);

        return response()->json(['received' => true]);
    }
}
