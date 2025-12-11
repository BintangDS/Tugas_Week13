<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Dashboard Modern</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0d1b2a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background elements */
        .bg-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.1;
            animation: float 8s ease-in-out infinite;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: #2563eb;
            top: -200px;
            left: -200px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: #3b82f6;
            bottom: -150px;
            right: -150px;
            animation-delay: 2s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }

        .container {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37),
                        0 0 50px rgba(37, 99, 235, 0.1),
                        inset 0 0 1px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(148, 163, 184, 0.1);
            position: relative;
            z-index: 10;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            color: #f1f5f9;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #e0e7ff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 35px;
            font-size: 14px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #cbd5e1;
            font-weight: 500;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 10px;
            background: rgba(30, 41, 59, 0.6);
            color: #f1f5f9;
            font-size: 14px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2563eb;
            background: rgba(30, 41, 59, 0.8);
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.3);
        }

        input::placeholder {
            color: #64748b;
        }

        .error {
            background: rgba(220, 38, 38, 0.1);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 38, 38, 0.3);
            font-size: 13px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 5px;
        }

        button:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5),
                        0 0 30px rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
        }

        .login-link p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .login-link a {
            display: inline-block;
            padding: 10px 20px;
            background: rgba(37, 99, 235, 0.15);
            color: #60a5fa;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            border: 1px solid rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .login-link a:hover {
            background: rgba(37, 99, 235, 0.25);
            border-color: rgba(37, 99, 235, 0.6);
            box-shadow: 0 0 15px rgba(37, 99, 235, 0.2);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
            font-size: 32px;
        }
    </style>
</head>
<body>
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>

    <div class="container">
        <div class="logo">📝</div>
        <h1>REGISTER</h1>
        <p class="subtitle">Buat akun baru Anda</p>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="error">⚠️ {{ $error }}</div>
            @endforeach
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">👤 Nama Lengkap</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label for="email">📧 Email</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">🔒 Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">✓ Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <div class="login-link">
            <p>Sudah punya akun?</p>
            <a href="/login">Login di sini</a>
        </div>
    </div>
</body>
</html>
