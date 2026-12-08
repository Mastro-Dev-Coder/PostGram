<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Codice di verifica</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .email-wrapper {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #f97316 0%, #ec4899 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .email-body {
            padding: 40px 30px;
        }
        .code-box {
            background-color: #f8fafc;
            border: 2px dashed #e2e8f0;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .code {
            font-size: 42px;
            font-weight: 700;
            color: #f97316;
            letter-spacing: 12px;
            margin: 0;
        }
        .code-label {
            color: #64748b;
            font-size: 14px;
            margin-top: 10px;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px 20px;
            border-radius: 0 8px 8px 0;
            margin: 20px 0;
        }
        .warning p {
            color: #92400e;
            margin: 0;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="email-wrapper">
            <div class="email-header">
                <h1>🔐 Postgram</h1>
            </div>
            <div class="email-body">
                <p style="font-size: 18px; color: #1e293b; margin-bottom: 20px;">
                    Ciao <strong>{{ $user->name ?? $user->profile->username ?? 'Utente' }}</strong>,
                </p>
                
                <p style="color: #475569; margin-bottom: 20px;">
                    Hai richiesto di attivare l'autenticazione a due fattori. Il tuo codice di verifica è:
                </p>
                
                <div class="code-box">
                    <p class="code">{{ $code }}</p>
                    <p class="code-label">Codice di verifica</p>
                </div>
                
                <div class="warning">
                    <p><strong>⚠️ Importante:</strong> Questo codice scade tra 10 minuti. Se non hai richiesto questo codice, ignora questa email.</p>
                </div>
                
                <p style="color: #64748b; font-size: 14px;">
                    Se hai problemi o domande, contatta il supporto.
                </p>
            </div>
            <div class="footer">
                <p>© {{ date('Y') }} Postgram. Tutti i diritti riservati.</p>
            </div>
        </div>
    </div>
</body>
</html>
