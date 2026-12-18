<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    private function company(): Company
    {
        return Auth::user()->companies()->whereKey(session('company_id'))->firstOrFail();
    }

    public function index()
    {
        $branches = $this->company()->branches()->withCount('warehouses')->orderBy('name')->get();

        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create', ['branch' => null]);
    }

    public function store(Request $request)
    {
        $company = $this->company();
        $plan = Auth::user()->activePlan($company->id);
        if ($plan?->max_branches !== null && $company->branches()->where('active', true)->count() >= $plan->max_branches) {
            return back()->withErrors(['name' => "El plan {$plan->name} permite hasta {$plan->max_branches} sucursal(es)."])->withInput();
        }
        $company->branches()->create($this->validated($request, $company));

        return redirect()->route('branches.index')->with('success', 'Sucursal creada correctamente.');
    }

    public function edit(Branch $branch)
    {
        abort_unless($branch->company_id === $this->company()->id, 404);

        return view('branches.create', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $company = $this->company();
        abort_unless($branch->company_id === $company->id, 404);
        $branch->update($this->validated($request, $company, $branch));

        return redirect()->route('branches.index')->with('success', 'Sucursal actualizada.');
    }

    public function destroy(Branch $branch)
    {
        abort_unless($branch->company_id === $this->company()->id, 404);
        $branch->update(['active' => false]);

        return back()->with('success', 'Sucursal desactivada.');
    }

    private function validated(Request $request, Company $company, ?Branch $branch = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:30', Rule::unique('branches', 'code')->where(fn ($query) => $query->where('company_id', $company->id))->ignore($branch?->id)],
            'address' => ['nullable', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_main' => ['boolean'],
        ]);
    }
}
