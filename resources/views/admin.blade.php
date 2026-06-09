<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Waifu Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🛠️ Admin Panel (Backend)</a>
            <a href="{{ route('blog.index') }}" class="btn btn-outline-light btn-sm">Lihat Blog Depan</a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white fw-bold">Tambah Waifu Baru</div>
                    <div class="card-body">
                        
                        @if(session('sukses'))
                            <div class="alert alert-success">{{ session('sukses') }}</div>
                        @endif

                        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Waifu</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Rem" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Asal Anime</label>
                                <input type="text" name="anime" class="form-control" placeholder="Contoh: Re:Zero" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Deskripsi / Alasan Suka</label>
                                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tulis alasan kenapa kamu suka karakter ini..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Foto Waifu</label>
                                <input type="file" name="foto" class="form-control">
                                <small class="text-muted">Format: jpg, jpeg, png, webp (Max: 15MB)</small>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Simpan ke Database</button>
                        </form>

                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold">Data Waifu Terdaftar</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 80px;">Foto</th>
                                        <th>Nama</th>
                                        <th>Anime</th>
                                        <th style="width: 150px;">Aksi</th> </tr>
                                </thead>
                                <tbody>
                                    @foreach($all_waifu as $w)
                                    <tr>
                                        <td>
                                            @if($w->foto)
                                                <img src="{{ asset('storage/waifu/' . $w->foto) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted">No Pic</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $w->nama }}</strong></td>
                                        <td><span class="badge bg-secondary">{{ $w->anime }}</span></td>
                                        <td>
                                            <a href="{{ route('admin.edit', $w->id) }}" class="btn btn-warning btn-sm fw-bold mb-1">Edit</a>

                                            <form action="{{ route('admin.destroy', $w->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus waifu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm fw-bold mb-1">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>