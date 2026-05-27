<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cuenta suspendida</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #1a1a1a;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-top: 4px solid #ef4444;
            border-radius: 12px;
            padding: 48px 40px;
            max-width: 480px;
            width: 90%;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }

        .icon {
            width: 56px;
            height: 56px;
            background: #fef2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .icon svg {
            width: 28px;
            height: 28px;
            color: #ef4444;
        }

        h1 {
            font-size: 1.375rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }

        p {
            font-size: 0.9375rem;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .contact {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #f3f4f6;
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .contact a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }

        .contact a:hover {
            text-decoration: underline;
        }

        .status-code {
            display: inline-block;
            margin-top: 20px;
            font-size: 0.75rem;
            color: #d1d5db;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>

        <h1>Cuenta suspendida</h1>

        <p>El acceso a esta cuenta ha sido suspendido temporalmente.</p>
        <p>Esto puede deberse a un problema con tu suscripción o a una revisión de cuenta.</p>

        <div class="contact">
            ¿Necesitas ayuda? Contacta a soporte en
            <a href="mailto:soporte@luper.io">soporte@luper.io</a>
        </div>

        <span class="status-code">HTTP 503 — Service Unavailable</span>
    </div>
</body>
</html>
