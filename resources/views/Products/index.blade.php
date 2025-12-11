<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0d1b2a 100%);
            min-height: 100vh;
            color: #f1f5f9;
        }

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

        .navbar strong {
            font-size: 22px;
            background: linear-gradient(135deg, #60a5fa 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar a {
            color: #cbd5e1;
            margin-left: 25px;
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .navbar a:hover {
            color: #60a5fa;
            background: rgba(37, 99, 235, 0.1);
        }

        .navbar a:last-child {
            background: rgba(220, 38, 38, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }

        .navbar a:last-child:hover {
            background: rgba(220, 38, 38, 0.25);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 30px;
        }

        .btn-add:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5), 0 0 30px rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        .success {
            background: rgba(34, 197, 94, 0.1);
            color: #86efac;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(34, 197, 94, 0.3);
            border-left: 4px solid #22c55e;
        }

        .table-wrapper {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 16px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: rgba(37, 99, 235, 0.1);
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        }

        table th {
            padding: 20px;
            text-align: left;
            color: #cbd5e1;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        table td {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
            font-size: 14px;
        }

        table tbody tr:hover {
            background: rgba(37, 99, 235, 0.05);
        }

        .btn-edit, .btn-delete {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-right: 8px;
        }

        .btn-edit {
            background: rgba(37, 99, 235, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .btn-edit:hover {
            background: rgba(37, 99, 235, 0.25);
            box-shadow: 0 0 15px rgba(37, 99, 235, 0.2);
        }

        .btn-delete {
            background: rgba(220, 38, 38, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }

        .btn-delete:hover {
            background: rgba(220, 38, 38, 0.25);
            box-shadow: 0 0 15px rgba(220, 38, 38, 0.2);
        }

        .price-badge {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.15) 0%, rgba(34, 197, 94, 0.05) 100%);
            color: #86efac;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
            border: 1px solid rgba(34, 197, 94, 0.3);
            display: inline-block;
        }

        .empty {
            text-align: center;
            padding: 60px 40px;
            color: #94a3b8;
        }

        .empty h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .navbar a { margin-left: 10px; font-size: 11px; }
            .container { padding: 20px; }
            table th, table td { padding: 12px; font-size: 12px; }
        }
    </style>
</head>
<body>
<div class="navbar">
    <div><strong>📦 Dashboard Produk</strong></div>
    <div>
        <a href="/dashboard">Home</a>
        <a href="/products">Produk</a>
        <a href="/stores">Toko</a>
        <a href="/stocks">Stok</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="container">
    @if (session('success'))
        <div class="success">✓ Berhasil!</div>
    @endif

    <h2>📦 Daftar Produk</h2>
    <a href="{{ route('products.create') }}" class="btn-add">+ Tambah Produk</a>

    <div class="table-wrapper">
        @if (count($products) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                    <tr>
                        <td>#{{ $p->id }}</td>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td><span class="price-badge">Rp {{ number_format($p->price, 0, ',', '.') }}</span></td>
                        <td>{{ Str::limit($p->description ?? '-', 50) }}</td>
                        <td>
                            <a href="{{ route('products.edit', $p->id) }}" class="btn-edit">✏️ Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                <h3>📭 Belum Ada Produk</h3>
                <p>Mulai tambahkan produk pertama Anda sekarang</p>
                <br>
                <a href="{{ route('products.create') }}" class="btn-add">+ Tambah Produk</a>
            </div>
        @endif
    </div>
</div>

</body>
</html>