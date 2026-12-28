<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $dokumen->exists ? 'Ubah' : 'Tambah' }} Dokumen</title></head>
<body>
    <h1>{{ $dokumen->exists ? 'Ubah' : 'Tambah' }} Dokumen</h1>
    @if ($errors->any())<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    <form method="POST" action="{{ $dokumen->exists ? route('dokumen.update', $dokumen) : route('dokumen.store') }}">
        @csrf
        @if ($dokumen->exists) @method('PUT') @endif
        <p><label>Nomor<br><input name="nomor" value="{{ old('nomor', $dokumen->nomor) }}" required></label></p>
        <p><label>Judul<br><input name="judul" value="{{ old('judul', $dokumen->judul) }}" required></label></p>
        <p><label>Kategori<br><select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected((string) old('kategori_id', $dokumen->kategori_id) === (string) $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select></label></p>
        <button type="submit">Simpan</button>
        <a href="{{ route('dokumen.index') }}">Kembali</a>
    </form>
</body>
</html>
