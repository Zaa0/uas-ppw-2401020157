<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar Dokumen</title></head>
<body>
    <h1>Arsip Dokumen Program Studi</h1>
    <p>Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
    <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>

    <h2>Daftar Dokumen</h2>
    <form method="GET" action="{{ route('dokumen.index') }}">
        <p><label>Cari judul<br><input type="text" name="cari" value="{{ $cari }}" placeholder="Contoh: SOP"></label></p>
        <p><label>Kategori<br>
            <select name="kategori_id">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected((string) $kategoriId === (string) $kategori->id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </label></p>
        <button type="submit">Cari dan Filter</button>
        <a href="{{ route('dokumen.index') }}">Reset</a>
    </form>

    @error('cari')<p>{{ $message }}</p>@enderror
    @error('kategori_id')<p>{{ $message }}</p>@enderror
    @if (session('status'))<p>{{ session('status') }}</p>@endif

    @can('kelola-dokumen')<p><a href="{{ route('dokumen.create') }}">Tambah Dokumen</a></p>@endcan

    <table border="1" cellpadding="6">
        <thead><tr><th>Nomor</th><th>Judul</th><th>Kategori</th>@can('kelola-dokumen')<th>Aksi</th>@endcan</tr></thead>
        <tbody>
        @forelse ($dokumens as $dokumen)
            <tr>
                <td>{{ $dokumen->nomor }}</td>
                <td>{{ $dokumen->judul }}</td>
                <td>{{ $dokumen->kategori->nama }}</td>
                @can('kelola-dokumen')
                <td>
                    <a href="{{ route('dokumen.edit', $dokumen) }}">Ubah</a>
                    <form method="POST" action="{{ route('dokumen.destroy', $dokumen) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
                @endcan
            </tr>
        @empty
            <tr><td colspan="{{ auth()->user()->can('kelola-dokumen') ? 4 : 3 }}">Dokumen tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
