<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de demande de démo</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fa;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 40px 0;">
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%); padding: 40px 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 700;">
                                <span style="color: #7ab929;">Nexa</span>ERP
                            </h1>
                            <p style="margin: 10px 0 0; color: #80d9f2; font-size: 14px;">
                                Votre partenaire de gestion d'entreprise
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="margin: 0 0 20px; color: #1e3a5f; font-size: 24px; font-weight: 600;">
                                Bonjour {{ $name }},
                            </h2>
                            
                            <p style="margin: 0 0 20px; color: #4a5568; font-size: 16px; line-height: 1.6;">
                                Nous avons bien reçu votre demande de démonstration pour <strong style="color: #1e3a5f;">{{ $company }}</strong>. 
                                Notre équipe commerciale vous contactera dans les <strong>24 heures</strong> pour planifier votre session personnalisée.
                            </p>

                            <!-- Confirmation Box -->
                            <table role="presentation" style="width: 100%; margin: 30px 0; background-color: #f0fdf4; border-radius: 12px; border-left: 4px solid #7ab929;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" style="width: 100%;">
                                            <tr>
                                                <td style="width: 40px; vertical-align: top;">
                                                    <div style="width: 32px; height: 32px; background-color: #7ab929; border-radius: 50%; text-align: center; line-height: 32px;">
                                                        <span style="color: #ffffff; font-size: 18px;">✓</span>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: top;">
                                                    <p style="margin: 0; color: #166534; font-size: 16px; font-weight: 600;">
                                                        Demande confirmée
                                                    </p>
                                                    <p style="margin: 5px 0 0; color: #15803d; font-size: 14px;">
                                                        Votre demande a été enregistrée avec succès.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- What to expect -->
                            <h3 style="margin: 30px 0 15px; color: #1e3a5f; font-size: 18px; font-weight: 600;">
                                Ce qui vous attend :
                            </h3>
                            
                            <table role="presentation" style="width: 100%;">
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <table role="presentation">
                                            <tr>
                                                <td style="width: 30px; vertical-align: top;">
                                                    <span style="color: #00a0e3; font-size: 16px;">●</span>
                                                </td>
                                                <td style="color: #4a5568; font-size: 15px; line-height: 1.5;">
                                                    <strong>Démonstration personnalisée</strong> adaptée aux besoins de {{ $company }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <table role="presentation">
                                            <tr>
                                                <td style="width: 30px; vertical-align: top;">
                                                    <span style="color: #00a0e3; font-size: 16px;">●</span>
                                                </td>
                                                <td style="color: #4a5568; font-size: 15px; line-height: 1.5;">
                                                    <strong>Essai gratuit de 14 jours</strong> pour tester toutes les fonctionnalités
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0;">
                                        <table role="presentation">
                                            <tr>
                                                <td style="width: 30px; vertical-align: top;">
                                                    <span style="color: #00a0e3; font-size: 16px;">●</span>
                                                </td>
                                                <td style="color: #4a5568; font-size: 15px; line-height: 1.5;">
                                                    <strong>Accompagnement expert</strong> par notre équipe dédiée
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" style="width: 100%; margin: 35px 0;">
                                <tr>
                                    <td style="text-align: center;">
                                        <a href="https://nexaerp.pro/features" style="display: inline-block; padding: 16px 40px; background: linear-gradient(135deg, #00a0e3 0%, #0077b6 100%); color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 600; border-radius: 30px; box-shadow: 0 4px 15px rgba(0, 160, 227, 0.3);">
                                            Découvrir nos fonctionnalités
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; color: #4a5568; font-size: 15px; line-height: 1.6;">
                                En attendant, n'hésitez pas à explorer notre site pour en savoir plus sur les modules NexaERP.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 30px 40px; border-top: 1px solid #e2e8f0;">
                            <table role="presentation" style="width: 100%;">
                                <tr>
                                    <td style="text-align: center;">
                                        <p style="margin: 0 0 10px; color: #1e3a5f; font-size: 16px; font-weight: 600;">
                                            <span style="color: #7ab929;">Nexa</span>ERP
                                        </p>
                                        <p style="margin: 0 0 15px; color: #64748b; font-size: 13px;">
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

                <!-- Sub-footer -->
                <table role="presentation" style="max-width: 600px; margin: 20px auto 0;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="margin: 0; color: #94a3b8; font-size: 12px;">
                                Cet email a été envoyé à {{ $email }} suite à votre demande de démonstration.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
