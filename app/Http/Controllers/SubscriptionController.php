<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('subscriptions.index', ['subscriptions' => Subscription::with(['company', 'plan'])->latest()->paginate(25)]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $request->validate(['status' => ['required', 'in:pending,active,trialing,past_due,canceled']]);
        $subscription->update(['status' => $data['status'], 'starts_at' => $subscription->starts_at ?? now()]);

        return back()->with('success', 'Suscripción actualizada.');
    }
}
