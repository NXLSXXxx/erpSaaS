<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BillingController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $company = $this->company();

        return view('billing.index', ['company' => $company, 'subscription' => $company->subscriptions()->with('plan')->latest()->first(), 'plans' => Plan::where('active', true)->orderBy('monthly_price')->get()]);
    }

    public function checkout(Request $request)
    {
        $this->manageableCompany();
        $data = $request->validate(['plan_id' => ['required', 'integer']]);
        $plan = Plan::where('active', true)->findOrFail($data['plan_id']);
        $request->session()->put('mock_checkout_plan_id', $plan->id);

        return redirect()->route('billing.mock-checkout');
    }

    public function mockCheckout(Request $request)
    {
        $this->manageableCompany();
        $plan = Plan::where('active', true)->findOrFail($request->session()->get('mock_checkout_plan_id'));

        return view('billing.mock-checkout', ['plan' => $plan, 'company' => $this->company()]);
    }

    public function mockPay(Request $request)
    {
        $company = $this->manageableCompany();
        $plan = Plan::where('active', true)->findOrFail($request->session()->pull('mock_checkout_plan_id'));
        $subscription = $company->subscriptions()->latest()->firstOrNew();
        $subscription->fill(['company_id' => $company->id, 'plan_id' => $plan->id, 'status' => 'active', 'starts_at' => now(), 'ends_at' => now()->addMonth(), 'provider' => 'mock', 'provider_subscription_id' => 'mock_'.Str::lower(Str::random(20))]);
        $subscription->save();

        return redirect()->route('billing.index')->with('success', "Pago simulado aprobado. Plan {$plan->name} activado.");
    }

    private function manageableCompany(): Company
    {
        $company = $this->company();
        $isOwner = $company->users()->whereKey(Auth::id())->wherePivot('is_owner', true)->exists();
        abort_unless(Auth::user()->is_platform_admin || $isOwner, 403, 'Solo el propietario puede gestionar la suscripción.');

        return $company;
    }
}
