<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok</title>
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 40px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 30px;
            color: #f1f5f9;
        }

        .btn {
            padding: 12px 24px;
            display: inline-block;
            border-radius: 10px;
            margin: 5px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .btn-blue {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-blue:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5);
            transform: translateY(-2px);
        }

        .btn-green {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
        }

        .btn-green:hover {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.5);
            transform: translateY(-2px);
        }

        .btn-yellow {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-yellow:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
            transform: translateY(-2px);
        }

        .btn-red {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-red:hover {
            background: linear-gradient(135deg, #c82333 0%, #b02520 100%);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.5);
            transform: translateY(-2px);
        }

        .btn-wrapper {
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 12px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        table th, table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
        }

        table th {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.2) 0%, rgba(59, 130, 246, 0.1) 100%);
            font-weight: 700;
            color: #60a5fa;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        table tr:hover {
            background: rgba(37, 99, 235, 0.1);
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .success {
            background: rgba(34, 197, 94, 0.15);
            color: #86efac;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .empty {
            text-align: center;
            padding: 60px 40px;
            color: #94a3b8;
            font-size: 16px;
        }

        .empty a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
        }

        .empty a:hover {
            text-decoration: underline;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .quantity-badge {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .nav-links { gap: 15px; }
            .nav-links a { font-size: 11px; margin-left: 0; }
            .container { padding: 30px 20px; }
            .btn { padding: 10px 15px; font-size: 12px; }
            table th, table td { padding: 12px 8px; font-size: 13px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Kelola Stok</h2>
        <div class="nav-links">
            <a href="/dashboard">Home</a>
            <a href="/stores">Toko</a>
            <a href="/products">Produk</a>
            <a href="/stocks">Stok</a>
            <a href="/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <h1>📊 Daftar Stok Produk</h1>

        <a href="/stocks/create" class="btn btn-green">+ Tambah Stok Baru</a>

        @if (count($stocks) > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Toko</th>
                        <th>Produk</th>
                        <th>SKU</th>
                        <th>Jumlah Stok</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stocks as $index => $stock)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $stock->store->name }}</strong></td>
                            <td>{{ $stock->product->name }}</td>
                            <td>{{ $stock->sku ?? '-' }}</td>
                            <td><span class="quantity-badge">{{ $stock->quantity }}</span></td>
                            <td>{{ Str::limit($stock->notes ?? '-', 30) }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/stocks/{{ $stock->id }}/edit" class="btn btn-yellow">Edit</a>
                                    <form action="/stocks/{{ $stock->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus stok ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-red">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                <p>Belum ada stok. <a href="/stocks/create">Tambah stok pertama Anda sekarang.</a></p>
            </div>
        @endif
    </div>
</body>
</html>
