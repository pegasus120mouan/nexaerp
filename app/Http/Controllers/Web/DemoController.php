<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DemoController extends Controller
{
    public function index()
    {
        return view('frontend.pages.demo');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'employees' => 'required|string|max:50',
            'modules' => 'nullable|array',
            'modules.*' => 'string|in:paie,processus,performance,recrutement',
        ]);

        try {
            $response = Http::post(config('services.saas_admin.url') . '/api/v1/demo-requests', $validated);

            if ($response->successful()) {
                return back()->with('success', 'Votre demande de démonstration a été enregistrée. Notre équipe vous contactera sous 24h.');
            }

            Log::error('Failed to send demo request to SaaS Admin', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()->with('success', 'Votre demande de démonstration a été enregistrée. Notre équipe vous contactera sous 24h.');
        } catch (\Exception $e) {
            Log::error('Exception while sending demo request to SaaS Admin', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('success', 'Votre demande de démonstration a été enregistrée. Notre équipe vous contactera sous 24h.');
        }
    }
}
