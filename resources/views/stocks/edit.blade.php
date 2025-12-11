<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Stok</title>
    <style>
        body {
            background: #eef1f7;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #4a76e2;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar h2 {
            margin: 0;
        }

        .nav-links a {
            margin-left: 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #4a76e2;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-right: 10px;
        }

        .btn-blue {
            background: #4a76e2;
            color: white;
        }

        .btn-blue:hover {
            background: #345dcc;
        }

        .btn-gray {
            background: #6c757d;
            color: white;
        }

        .btn-gray:hover {
            background: #5a6268;
        }

        .error {
            color: #d32f2f;
            font-size: 13px;
            margin-top: 5px;
        }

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
        <h2>Edit Stok</h2>
        <div class="nav-links">
            <a href="/dashboard">Home</a>
            <a href="/stocks">Stok</a>
            <a href="/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>✏️ Edit Stok</h1>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/stocks/{{ $stock->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="store_id">Toko *</label>
                <select id="store_id" name="store_id" required>
                    <option value="">-- Pilih Toko --</option>
                    @foreach ($stores as $store)
                        <option value="{{ $store->id }}" {{ $stock->store_id == $store->id ? 'selected' : '' }}>
                            {{ $store->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="product_id">Produk *</label>
                <select id="product_id" name="product_id" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ $stock->product_id == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Stok *</label>
                <input type="number" id="quantity" name="quantity" required value="{{ $stock->quantity }}" min="0">
            </div>

            <div class="form-group">
                <label for="sku">SKU</label>
                <input type="text" id="sku" name="sku" value="{{ $stock->sku ?? '' }}">
            </div>

            <div class="form-group">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes">{{ $stock->notes ?? '' }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn btn-blue">💾 Simpan Perubahan</button>
                <a href="/stocks" class="btn btn-gray">❌ Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
