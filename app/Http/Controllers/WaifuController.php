<?php

namespace App\Http\Controllers;

use App\Models\Waifu;
use App\Models\WaifuGallery; // PENTING: Memanggil model galeri foto mini yang baru
use Illuminate\Http\Request;

class WaifuController extends Controller
{
    // 1. Menampilkan halaman blog utama (Frontend) dengan fitur pencarian
    public function index(Request $request)
    {
        // Ambil kata kunci pencarian dari input bernama 'search'
        $keyword = $request->get('search');

        // Inisialisasi query model Waifu
        $query = Waifu::query();

        // Jika user mengetikkan sesuatu di search bar, lakukan filter data
        if ($keyword) {
            $query->where('nama', 'LIKE', "%{$keyword}%")
                  ->orWhere('anime', 'LIKE', "%{$keyword}%");
        }

        // Ambil datanya dengan pagination
        // appends() berguna agar saat pindah ke halaman, keyword pencariannya tidak hilang
        $all_waifu = $query->paginate(8)->appends(['search' => $keyword]);

        // Kirim data ke view blog bawaan kamu
        return view('blog', compact('all_waifu'));
    }

    // 2. Menampilkan halaman admin (Backend Panel)
    public function admin()
    {
        $all_waifu = Waifu::latest()->get();
        return view('admin', compact('all_waifu'));
    }

    // 3. Memproses penyimpanan data waifu baru beserta multi foto mini galeri
    public function store(Request $request)
    {
        // Validasi input data utama dan array file foto mini
        $request->validate([
            'nama' => 'required',
            'anime' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'foto_mini.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Validasi tiap file mini
        ]);

        // Proses upload foto utama jika ada memakai metode move()
        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/waifu'), $namaFoto);
        }

        // Simpan data utama ke tabel waifus
        $waifu = Waifu::create([
            'nama' => $request->nama,
            'anime' => $request->anime,
            'deskripsi' => $request->deskripsi,
            'foto' => $namaFoto
        ]);

        // PROSES LOOPING: Simpan Banyak Foto Mini Ke Tabel waifu_galleries
        if ($request->hasFile('foto_mini')) {
            foreach ($request->file('foto_mini') as $fileMini) {
                // Generate nama unik untuk tiap item foto mini
                $namaFotoMini = time() . '_' . uniqid() . '.' . $fileMini->getClientOriginalExtension();
                
                // Pindahkan file fisik ke folder public/storage/waifu/gallery
                $fileMini->move(public_path('storage/waifu/gallery'), $namaFotoMini);

                // Catat baris data baru ke tabel database berelasi
                WaifuGallery::create([
                    'waifu_id' => $waifu->id, // Mengikat ke ID waifu yang baru dibuat di atas
                    'foto_mini' => $namaFotoMini
                ]);
            }
        }

        return redirect()->route('admin.index')->with('sukses', 'Waifu dan Asset Log berhasil ditambahkan!');
    }

    // 4. Menampilkan halaman form edit data
    public function edit($id)
    {
        // Mengambil data waifu beserta relasi galerinya secara eager loading biar ringan
        $waifu = Waifu::with('galleries')->findOrFail($id);
        return view('edit', compact('waifu'));
    }

    // 5. Memproses update data di database beserta tambahan foto mini baru
    public function update(Request $request, $id)
    {
        $waifu = Waifu::findOrFail($id);

        // Validasi data input teks, foto utama, dan array foto mini baru
        $request->validate([
            'nama' => 'required',
            'anime' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:15360',
            'foto_mini.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Update Foto Utama jika ada file baru yang diunggah
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/waifu'), $namaFoto);

            // Hapus berkas file fisik foto utama yang lama dari folder
            if ($waifu->foto && file_exists(public_path('storage/waifu/' . $waifu->foto))) {
                unlink(public_path('storage/waifu/' . $waifu->foto));
            }

            $waifu->foto = $namaFoto;
        }

        // Update records teks pada tabel waifus
        $waifu->update([
            'nama' => $request->nama,
            'anime' => $request->anime,
            'deskripsi' => $request->deskripsi,
            'foto' => $waifu->foto
        ]);

        // PROSES LOOPING TAMBAHAN: Simpan Foto Mini Baru saat proses Edit Data berjalan
        if ($request->hasFile('foto_mini')) {
            foreach ($request->file('foto_mini') as $fileMini) {
                $namaFotoMini = time() . '_' . uniqid() . '.' . $fileMini->getClientOriginalExtension();
                $fileMini->move(public_path('storage/waifu/gallery'), $namaFotoMini);

                WaifuGallery::create([
                    'waifu_id' => $waifu->id, // Mengikat langsung ke ID waifu aktif saat ini
                    'foto_mini' => $namaFotoMini
                ]);
            }
        }

        return redirect()->route('admin.index')->with('sukses', 'Data Waifu dan Asset Log berhasil diperbarui!');
    }

    // 6. Menghapus data waifu dari database (otomatis menghapus foto galeri karena efek CASCADE)
    public function destroy($id)
    {
        $waifu = Waifu::findOrFail($id);

        // 1. Ambil semua data foto mini galeri yang terikat untuk dihapus berkas fisiknya
        foreach ($waifu->galleries as $gallery) {
            if ($gallery->foto_mini && file_exists(public_path('storage/waifu/gallery/' . $gallery->foto_mini))) {
                unlink(public_path('storage/waifu/gallery/' . $gallery->foto_mini));
            }
        }

        // 2. Hapus berkas file fisik foto utama waifu
        if ($waifu->foto && file_exists(public_path('storage/waifu/' . $waifu->foto))) {
            unlink(public_path('storage/waifu/' . $waifu->foto));
        }

        // 3. Eksekusi hapus data dari database. 
        // Data di tabel waifu_galleries otomatis terhapus berkat onDelete('cascade') di migration
        $waifu->delete();

        return redirect()->route('admin.index')->with('sukses', 'Waifu berhasil dihapus dari list!');
    }

    // 7. Menampilkan halaman detail waifu khusus (Halaman Utama Log Cyberpunk)
    public function show($id)
    {
        // Memuat data waifu berikut koleksi galeri foto mininya bray!
        $waifu = Waifu::with('galleries')->findOrFail($id);
        
        return view('detail', compact('waifu'));
    }
}