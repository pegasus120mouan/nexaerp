<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmez votre adresse email</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fa;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 40px 0;">
                <!-- Logo -->
                <table role="presentation" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center; padding-bottom: 20px;">
                            <h1 style="margin: 0; font-size: 32px;">
                                <span style="color: #7ab929;">Nexa</span><span style="color: #1e3a5f;">ERP</span>
                            </h1>
                        </td>
                    </tr>
                </table>

                <!-- Main Card -->
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0;">
                    <!-- Content -->
                    <tr>
                        <td style="padding: 50px 40px;">
                            <h2 style="margin: 0 0 25px; color: #1e3a5f; font-size: 24px; font-weight: 600;">
                                Bonjour {{ $name }},
                            </h2>
                            
                            <p style="margin: 0 0 25px; color: #4a5568; font-size: 16px; line-height: 1.7;">
                                Merci pour votre demande de démonstration de NexaERP pour <strong style="color: #1e3a5f;">{{ $company }}</strong>. 
                                Avant de continuer, nous devons vérifier votre adresse email. Veuillez cliquer sur le bouton ci-dessous pour confirmer votre inscription.
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" style="width: 100%; margin: 35px 0;">
                                <tr>
                                    <td style="text-align: center;">
                                        <a href="{{ $verificationUrl }}" style="display: inline-block; padding: 18px 50px; background-color: #7ab929; color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 600; border-radius: 8px; box-shadow: 0 4px 15px rgba(122, 185, 41, 0.3);">
                                            Confirmer mon adresse email
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 25px 0 0; color: #64748b; font-size: 14px; line-height: 1.6;">
                                Si vous avez des difficultés à cliquer sur le bouton ci-dessus, copiez et collez l'URL suivante dans votre navigateur :
                            </p>
                            <p style="margin: 10px 0 0; word-break: break-all;">
                                <a href="{{ $verificationUrl }}" style="color: #00a0e3; font-size: 13px; text-decoration: none;">{{ $verificationUrl }}</a>
                            </p>

                            <hr style="margin: 35px 0; border: none; border-top: 1px solid #e2e8f0;">

                            <p style="margin: 0; color: #94a3b8; font-size: 13px; line-height: 1.6;">
                                Si vous n'avez pas demandé de démonstration NexaERP, vous pouvez ignorer cet email en toute sécurité.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table role="presentation" style="max-width: 600px; margin: 30px auto 0;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="margin: 0 0 10px; color: #1e3a5f; font-size: 16px; font-weight: 600;">
                                <span style="color: #7ab929;">Nexa</span>ERP
                            </p>
                            <p style="margin: 0 0 10px; color: #64748b; font-size: 13px;">
                                La solution ERP complète pour votre entreprise
                            </p>
                            <p style="margin: 0; color: #94a3b8; font-size: 12px;">
                                © {{ date('Y') }} NexaERP. Tous droits réservés.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
