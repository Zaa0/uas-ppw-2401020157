<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - Arsip Dokumen</title></head>
<body>
    <h1>Arsip Dokumen Program Studi</h1>
    <h2>Login</h2>
    @if (session('status'))<p>{{ session('status') }}</p>@endif
    @if ($errors->any())
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    @endif
    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <p><label>Email<br><input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Password<br><input type="password" name="password" required></label></p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
