<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Toko</title>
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
            max-width: 600px;
            margin: 50px auto;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.6) 100%);
            border: 1px solid rgba(148, 163, 184, 0.15);
            padding: 40px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 25px;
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

        input, textarea {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            background: rgba(30, 41, 59, 0.6);
            color: #f1f5f9;
            font-size: 15px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            font-family: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            background: rgba(30, 41, 59, 0.8);
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.3);
        }

        input::placeholder, textarea::placeholder {
            color: #64748b;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: white;
            font-size: 15px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        button:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5), 0 0 30px rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        .back-btn {
            flex: 1;
            padding: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: rgba(148, 163, 184, 0.1);
            color: #cbd5e1;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid rgba(148, 163, 184, 0.2);
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .back-btn:hover {
            background: rgba(148, 163, 184, 0.2);
            color: #f1f5f9;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .navbar a { margin-left: 10px; font-size: 11px; }
            .container { padding: 25px; margin: 25px; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>✏️ Edit Toko</strong></div>
    <div>
        <a href="/dashboard">Home</a>
        <a href="/products">Produk</a>
        <a href="/stores">Toko</a>
        <a href="/stocks">Stok</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="container">
    <h2>✏️ Edit Toko</h2>

    <form action="{{ route('stores.update', $store->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">🏪 Nama Toko</label>
            <input type="text" id="name" name="name" placeholder="Nama toko..." required value="{{ $store->name }}">
        </div>

        <div class="form-group">
            <label for="address">📍 Alamat</label>
            <input type="text" id="address" name="address" placeholder="Alamat toko..." required value="{{ $store->address }}">
        </div>

        <div class="form-group">
            <label for="city">🏙️ Kota</label>
            <input type="text" id="city" name="city" placeholder="Kota..." required value="{{ $store->city }}">
        </div>

        <div class="form-group">
            <label for="phone">📞 Nomor Telepon</label>
            <input type="text" id="phone" name="phone" placeholder="Nomor telepon..." required value="{{ $store->phone }}">
        </div>

        <div class="form-group">
            <label for="description">📝 Deskripsi</label>
            <textarea id="description" name="description" placeholder="Deskripsi toko..." required>{{ $store->description }}</textarea>
        </div>

        <div class="button-group">
            <button type="submit">💾 Simpan Perubahan</button>
            <a href="{{ route('stores.index') }}" class="back-btn">❌ Batal</a>
        </div>
    </form>
</div>

</body>
</html>

        .errors {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Edit Toko</h2>
        <div class="nav-links">
            <a href="/dashboard">Home</a>
            <a href="/stores">Toko</a>
            <a href="/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>✏️ Edit Toko</h1>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/stores/{{ $store->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Toko *</label>
                <input type="text" id="name" name="name" required value="{{ $store->name }}">
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <input type="text" id="address" name="address" value="{{ $store->address ?? '' }}">
            </div>

            <div class="form-group">
                <label for="city">Kota</label>
                <input type="text" id="city" name="city" value="{{ $store->city ?? '' }}">
            </div>

            <div class="form-group">
                <label for="phone">Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ $store->phone ?? '' }}">
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description">{{ $store->description ?? '' }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn btn-blue">💾 Simpan Perubahan</button>
                <a href="/stores" class="btn btn-gray">❌ Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
