
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Staff - KostManage</title>
</head>
<body>
    <h1>Edit Data Staff</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('staff.update', $staff->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama:</label><br>
        <input type="text" name="nama"
               value="{{ old('nama', $staff->nama) }}" required>
        <br><br>

        <label>Posisi:</label><br>
        <input type="text" name="posisi"
               value="{{ old('posisi', $staff->posisi) }}" required>
        <br><br>

        <label>Area:</label><br>
        <input type="text" name="area"
               value="{{ old('area', $staff->area) }}" required>
        <br><br>

        <label>Detail:</label><br>
        <textarea name="detail" required>{{ old('detail', $staff->detail) }}</textarea>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <br>
    <a href="{{ route('staff.index') }}">Kembali</a>
</body>
</html>