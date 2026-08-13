<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\DemoEmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class DemoController extends Controller
{
    public function index()
    {
        return view('frontend.pages.demo');
    }

    public function store(Request $request)
    {
        // Honeypot : ignore silencieusement les bots
        if (filled($request->input('website'))) {
            return back()->with('success', 'Un email de confirmation a été envoyé. Veuillez vérifier votre boîte de réception.');
        }

        $startedAt = $request->input('_form_started_at');
        if ($startedAt && is_numeric($startedAt) && (time() - (int) $startedAt) < 3) {
            return back()->with('error', 'Veuillez patienter quelques secondes avant de soumettre le formulaire.');
        }

        $key = 'demo-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('error', 'Trop de tentatives. Veuillez réessayer dans quelques minutes.');
        }
        RateLimiter::hit($key, 600);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/\S+\s+\S+/u'],
            'email' => 'required|email|max:255',
            'company' => 'required|string|max:255|min:2',
            'phone' => 'required|string|max:50|min:8',
            'employees' => 'required|string|in:1-10,11-50,51-200,201-500,500+',
            'modules' => 'nullable|array',
            'modules.*' => 'string|in:paie,processus,performance,recrutement',
            'website' => 'nullable|string|max:255',
            '_form_started_at' => 'nullable|numeric',
        ], [
            'name.regex' => 'Veuillez indiquer votre nom et prénom.',
            'employees.in' => 'Veuillez sélectionner un nombre de collaborateurs valide.',
        ]);

        if ($this->looksLikeGibberish($validated['name']) || $this->looksLikeGibberish($validated['company'])) {
            return back()->with('error', 'Les informations saisies semblent invalides. Veuillez vérifier le formulaire.');
        }

        try {
            $response = Http::timeout(15)->post(config('services.saas_admin.url') . '/api/v1/demo-requests', [
                ...$validated,
                'website' => $request->input('website'),
                '_form_started_at' => $startedAt,
            ]);

            if ($response->status() === 422) {
                $errors = $response->json('errors') ?? [];
                if (isset($errors['phone'])) {
                    return back()->withInput()->with('error', 'Ce numéro de téléphone a déjà été utilisé pour une demande de démo.');
                }
                if (isset($errors['email'])) {
                    return back()->withInput()->with('error', 'Cette adresse email a déjà été utilisée pour une demande de démo.');
                }

                return back()->withInput()->with('error', 'Les informations saisies sont invalides. Veuillez vérifier le formulaire.');
            }

            if ($response->successful()) {
                $data = $response->json('data');

                // Ne pas envoyer d'email si l'API a renvoyé un faux succès anti-spam
                if (! empty($data['id']) && $data['id'] !== 0 && ! empty($data['verification_token'])) {
                    $verificationUrl = url('/verify-email/' . $data['verification_token']);

                    Mail::to($validated['email'])->send(new DemoEmailVerification([
                        'name' => $validated['name'],
                        'company' => $validated['company'],
                        'verification_url' => $verificationUrl,
                    ]));
                }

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

    private function looksLikeGibberish(string $value): bool
    {
        $value = trim($value);

        if ($value === '' || str_contains($value, ' ')) {
            return false;
        }

        if (! preg_match('/^[a-zA-Z]{8,}$/', $value)) {
            return false;
        }

        $letters = strtolower($value);
        $vowels = preg_match_all('/[aeiouy]/', $letters);
        $ratio = $vowels / max(strlen($letters), 1);

        return $ratio < 0.25;
    }
}
