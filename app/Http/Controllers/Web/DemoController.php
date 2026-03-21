<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\DemoEmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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
                $data = $response->json('data');
                
                // Construire l'URL de vérification
                $verificationUrl = url('/verify-email/' . $data['verification_token']);
                
                // Envoyer l'email de vérification au prospect
                Mail::to($validated['email'])->send(new DemoEmailVerification([
                    'name' => $validated['name'],
                    'company' => $validated['company'],
                    'verification_url' => $verificationUrl,
                ]));

                return back()->with('success', 'Un email de confirmation a été envoyé à ' . $validated['email'] . '. Veuillez vérifier votre boîte de réception pour confirmer votre demande.');
            }

            Log::error('Failed to send demo request to SaaS Admin', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        } catch (\Exception $e) {
            Log::error('Exception while sending demo request to SaaS Admin', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }
}
