<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class EmailVerificationController extends Controller
{
    public function verify(string $token)
    {
        try {
            $response = Http::get(config('services.saas_admin.url') . '/api/v1/demo-requests/verify/' . $token);

            if ($response->successful()) {
                $data = $response->json();
                return view('frontend.pages.email-verified', [
                    'success' => true,
                    'message' => $data['message'],
                    'already_verified' => $data['already_verified'] ?? false,
                ]);
            }

            return view('frontend.pages.email-verified', [
                'success' => false,
                'message' => $response->json('message') ?? 'Token de vérification invalide ou expiré.',
            ]);

        } catch (\Exception $e) {
            return view('frontend.pages.email-verified', [
                'success' => false,
                'message' => 'Une erreur est survenue lors de la vérification.',
            ]);
        }
    }
}
