
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Staff - KostManage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h1 { color: #243b53; }

        .btn {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-tambah { background: #198754; }
        .btn-edit { background: #0d6efd; }
        .btn-hapus { background: #dc3545; }
        .btn-logout { background: #6c757d; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #243b53;
            color: white;
        }

        tr:nth-child(even) { background: #f8f9fa; }

        .aksi {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .aksi form { margin: 0; }
        .kosong { text-align: center; color: #666; }

        .sukses {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 5px;
        }

        .atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="atas">
            <div>
                <h1>Data Staff KostManage</h1>
                <p>
                    Login sebagai:
                    <strong>{{ auth()->user()->name }}</strong>
                    ({{ auth()->user()->role }})
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">
                    Logout
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="sukses">{{ session('success') }}</div>
        @endif

        <a href="{{ route('staff.create') }}" class="btn btn-tambah">
            + Tambah Staff
        </a>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Area</th>
                    <th>Detail</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($staff as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->posisi }}</td>
                        <td>{{ $item->area }}</td>
                        <td>{{ $item->detail }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('staff.edit', $item->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form action="{{ route('staff.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada data staff.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>