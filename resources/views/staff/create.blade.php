<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Staff - KostManage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h1 { color: #243b53; }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin-top: 20px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-simpan { background: #198754; }
        .btn-kembali { background: #6c757d; }

        .error {
            color: #b02a37;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Staff</h1>
        <p>Isi formulir berikut untuk menambahkan staff KostManage.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('staff.store') }}" method="POST">
            @csrf

            <label for="nama">Nama Staff</label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama') }}"
                maxlength="100"
                required
            >

            <label for="posisi">Posisi</label>
            <input
                type="text"
                id="posisi"
                name="posisi"
                value="{{ old('posisi') }}"
                maxlength="100"
                required
            >

            <label for="area">Area</label>
            <input
                type="text"
                id="area"
                name="area"
                value="{{ old('area') }}"
                maxlength="100"
                required
            >

            <label for="detail">Detail</label>
            <textarea
                id="detail"
                name="detail"
                maxlength="255"
                required
            >{{ old('detail') }}</textarea>

            <button type="submit" class="btn btn-simpan">
                Simpan Staff
            </button>

            <a href="{{ route('staff.index') }}" class="btn btn-kembali">
                Kembali
            </a>
        </form>
    </div>
</body>
</html>