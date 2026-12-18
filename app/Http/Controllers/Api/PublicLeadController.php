<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicLeadController extends Controller
{
    public function store(Request $request, Company $company): JsonResponse
    {
        abort_unless($company->active, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:120'],
            'project_type' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:3000'],
            'website' => ['nullable', 'string', 'max:0'],
        ]);

        unset($data['website']);

        $lead = Lead::create([
            ...$data,
            'company_id' => $company->id,
            'source' => 'website',
            'status' => 'new',
            'metadata' => [
                'ip_hash' => hash('sha256', $request->ip().'|'.config('app.key')),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ],
        ]);

        return response()->json([
            'message' => 'Solicitud recibida. Nos pondremos en contacto contigo.',
            'id' => $lead->id,
        ], 201);
    }
}
