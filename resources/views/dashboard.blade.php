<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Modern</title>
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
            color: #f1f5f9;
        }

        /* Navbar */
        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar h2 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #60a5fa 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .nav-links a:hover {
            color: #60a5fa;
            background: rgba(37, 99, 235, 0.1);
        }

        .nav-links a.logout {
            background: rgba(220, 38, 38, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }

        .nav-links a.logout:hover {
            background: rgba(220, 38, 38, 0.25);
            color: #fecaca;
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 40px;
        }

        .welcome-section {
            margin-bottom: 60px;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-card {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(59, 130, 246, 0.05) 100%);
            border: 1px solid rgba(37, 99, 235, 0.2);
            border-radius: 16px;
            padding: 40px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(37, 99, 235, 0.1);
        }

        .welcome-card h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #f1f5f9;
        }

        .welcome-card p {
            font-size: 18px;
            color: #cbd5e1;
            margin-bottom: 5px;
        }

        .user-name {
            background: linear-gradient(135deg, #60a5fa 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .subtitle-text {
            color: #94a3b8;
            margin-top: 10px;
            font-size: 14px;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0) 0%, rgba(37, 99, 235, 0.1) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(37, 99, 235, 0.4);
            box-shadow: 0 16px 32px rgba(37, 99, 235, 0.2),
                        0 0 40px rgba(37, 99, 235, 0.1);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: inline-block;
        }

        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
            color: #f1f5f9;
            font-weight: 600;
        }

        .feature-card p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .feature-btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .feature-btn:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5),
                        0 0 30px rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                padding: 30px 20px;
            }

            .welcome-card {
                padding: 25px;
            }

            .welcome-card h2 {
                font-size: 24px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <div class="navbar">
        <h2>🚀 Dashboard</h2>
        <div class="nav-links">
            <a href="/dashboard">Home</a>
            <a href="/products">📦 Produk</a>
            <a href="/stores">🏪 Toko</a>
            <a href="/stocks">📊 Stok</a>
            <a href="/logout" class="logout">Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container">
        <div class="welcome-section">
            <div class="welcome-card">
                <h2>Selamat Datang! 🎉</h2>
                <p>Halo, <span class="user-name">{{ session('user')->name ?? 'User' }}</span></p>
                <p class="subtitle-text">Kelola semua fitur bisnis Anda dengan dashboard yang modern dan intuitif</p>
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Kelola Produk</h3>
                <p>Tambah, edit, dan hapus produk dengan mudah. Kelola inventori produk Anda dengan efisien.</p>
                <a href="/products" class="feature-btn">Buka Produk</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏪</div>
                <h3>Kelola Toko</h3>
                <p>Atur informasi toko Anda dengan lengkap. Kelola multiple toko dalam satu dashboard.</p>
                <a href="/stores" class="feature-btn">Buka Toko</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Kelola Stok</h3>
                <p>Monitor stok produk per toko secara real-time. Pantau inventory dengan data yang akurat.</p>
                <a href="/stocks" class="feature-btn">Buka Stok</a>
            </div>
        </div>
    </div>
</body>
</html></body>
</html>