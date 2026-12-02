<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Kata Sandi</title>
</head>
<body>
    <h1>Ganti Kata Sandi Admin</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form action="{{ route('akun.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password">Kata Sandi Saat Ini</label><br>
            <input type="password" id="current_password" name="current_password" required>
            @error('current_password')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Kata Sandi Baru</label><br>
            <input type="password" id="password" name="password" required>
            @error('password')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <br>

        <div>
            <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">Simpan Kata Sandi</button>
    </form>
</body>
</html>