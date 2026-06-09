<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Waifu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark fw-bold">
                ✏️ Edit Data Waifu
            </div>
            <div class="card-body">
                <form action="{{ route('admin.update', $waifu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Waifu</label>
                        <input type="text" name="nama" class="form-control" value="{{ $waifu->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Asal Anime</label>
                        <input type="text" name="anime" class="form-control" value="{{ $waifu->anime }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Alasan Suka</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required>{{ $waifu->deskripsi }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Waifu Utama Baru (Opsional)</label>
                        <input type="file" name="foto" class="form-control mb-2" accept="image/*">
                        @if($waifu->foto)
                            <div class="text-muted small">Foto utama saat ini:</div>
                            <img src="{{ asset('storage/waifu/'.$waifu->foto) }}" width="80" class="rounded mt-1 border">
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-primary">Tambah Foto Mini Galeri (Bisa Pilih Banyak)</label>
                        <input type="file" name="foto_mini[]" class="form-control mb-2" multiple accept="image/*">
                        
                        {{-- Menampilkan foto mini yang sudah tersimpan di database saat ini --}}
                        @if($waifu->galleries->count() > 0)
                            <div class="text-muted small mb-1">Foto mini galeri aktif:</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($waifu->galleries as $gallery)
                                    <img src="{{ asset('storage/waifu/gallery/'.$gallery->foto_mini) }}" width="60" height="60" style="object-fit: cover;" class="rounded border">
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill fw-bold">Simpan Perubahan</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary fw-bold">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>