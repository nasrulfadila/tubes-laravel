<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waifu List - Future Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        /* Deep Cyber Blue Master Theme */
        body {
            background-color: #060913;
            color: #e2e8f0;
            font-family: 'Rajdhani', sans-serif;
            background-image: 
                radial-gradient(at 0% 0%, rgba(6, 182, 212, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        .cyber-brand {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #00f0ff;
            text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
            text-decoration: none;
        }

        .cyber-header {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #fff;
            text-shadow: 0 0 20px rgba(0, 240, 255, 0.6);
            font-weight: 700;
        }

        .cyber-subtitle {
            font-family: 'Orbitron', sans-serif;
            color: #00f0ff;
            letter-spacing: 1px;
            font-size: 0.9rem;
            text-shadow: 0 0 8px rgba(0, 240, 255, 0.3);
        }

        .cyber-card {
            background: rgba(13, 20, 38, 0.7) !important;
            border: 1px solid rgba(0, 240, 255, 0.2) !important;
            backdrop-filter: blur(8px);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border-radius: 12px !important;
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .cyber-card:hover {
            transform: translateY(-5px);
            border-color: #00f0ff !important;
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.35);
        }

        .cyber-img-container {
            position: relative;
            aspect-ratio: 1/1;
            overflow: hidden;
            border-bottom: 1px solid rgba(0, 240, 255, 0.15);
            background: #0d111a;
        }

        .cyber-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .cyber-card:hover .cyber-img {
            transform: scale(1.08);
        }

        .no-pic-box {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: rgba(0, 240, 255, 0.4);
            font-family: 'Orbitron', sans-serif;
        }

        .card-title-cyber {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
        }

        .cyber-badge {
            background: rgba(0, 240, 255, 0.08) !important;
            border: 1px solid rgba(0, 240, 255, 0.4) !important;
            color: #00f0ff !important;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem !important;
            letter-spacing: 0.5px;
        }

        .btn-cyber {
            background: transparent !important;
            border: 1px solid #00f0ff !important;
            color: #00f0ff !important;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
            font-size: 0.85rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-cyber:hover {
            background: #00f0ff !important;
            color: #060913 !important;
            box-shadow: 0 0 15px #00f0ff;
            font-weight: bold;
        }

        /* Kotak Pencarian */
        .form-cyber-input {
            background: rgba(13, 20, 38, 0.85) !important; 
            border: 1px solid rgba(0, 240, 255, 0.4) !important; 
            color: #ffffff !important; 
            font-size: 1.05rem;
            position: relative;
            z-index: 2;
        }
        
        .form-cyber-input::placeholder {
            color: #a5f3fc !important;
            opacity: 0.9 !important;
        }
        
        .form-cyber-input:focus {
            border-color: #00f0ff !important;
            box-shadow: 0 0 12px rgba(0, 240, 255, 0.5) !important;
        }

        /* Pagination Cyber Style */
        .cyber-pagination .page-link {
            background-color: rgba(13, 20, 38, 0.8) !important;
            border: 1px solid rgba(0, 240, 255, 0.3) !important;
            color: #00f0ff !important;
            font-family: 'Orbitron', sans-serif;
            margin: 0 4px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .cyber-pagination .page-link:hover {
            background-color: #00f0ff !important;
            color: #060913 !important;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.6);
        }

        .cyber-pagination .page-item.active .page-link {
            background-color: #00f0ff !important;
            border-color: #00f0ff !important;
            color: #060913 !important;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.5);
        }

        .cyber-pagination .page-item.disabled .page-link {
            background-color: rgba(6, 9, 19, 0.5) !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
            color: rgba(249, 249, 253, 0.2) !important;
        }

        .cyber-pagination p, 
        .cyber-pagination span, 
        .cyber-pagination div,
        .cyber-pagination .text-sm {
            color: #00f0ff !important;
            font-family: 'Rajdhani', sans-serif;
        }

        /* ─── TUNING MAINFRAME: EKSTREM GALAKSI DENSITAS BINTANG BULAT ─── */
        .cyber-space-container {
            position: fixed;
            top: 74px; /* Proteksi area navbar atas agar steril dari bintang */
            left: 0;
            width: 100%;
            height: calc(100% - 74px);
            pointer-events: none;
            z-index: 1;
        }

        /* Base class bintang bulat berukuran 5px */
        .cyber-dots {
            position: absolute;
            width: 5px;
            height: 5px;
            background: transparent;
            border-radius: 50%;
        }

        /* 🟦 GRUP CYAN 1 (Sangat Padat) */
        .cyan-group-1 {
            box-shadow: 
                4vw 8vh #00f0ff, 44vw 16vh #00f0ff, 84vw 28vh #00f0ff, 94vw 82vh #00f0ff,
                36vw 88vh #00f0ff, 74vw 26vh #00f0ff, 30vw 55vh #00f0ff, 58vw 12vh #00f0ff,
                3vw 62vh #00f0ff, 50vw 94vh #00f0ff, 12vw 50vh #00f0ff, 70vw 92vh #00f0ff,
                15vw 18vh #00f0ff, 25vw 72vh #00f0ff, 40vw 35vh #00f0ff, 62vw 84vh #00f0ff,
                82vw 50vh #00f0ff, 2vw 28vh #00f0ff, 47vw 66vh #00f0ff, 87vw 90vh #00f0ff,
                21vw 5vh #00f0ff, 67vw 58vh #00f0ff, 33vw 96vh #00f0ff, 79vw 15vh #00f0ff,
                10vw 15vh #00f0ff, 52vw 64vh #00f0ff, 88vw 3vh #00f0ff, 63vw 40vh #00f0ff,
                95vw 23vh #00f0ff, 18vw 45vh #00f0ff, 71vw 81vh #00f0ff, 38vw 76vh #00f0ff;
            animation: twinkleLogic 5s infinite ease-in-out;
            animation-delay: 0s;
        }

        /* 🟦 GRUP CYAN 2 (Sangat Padat - Delay) */
        .cyan-group-2 {
            box-shadow: 
                24vw 42vh rgba(0, 240, 255, 0.7), 64vw 72vh rgba(0, 240, 255, 0.6),
                14vw 78vh rgba(0, 240, 255, 0.7), 54vw 48vh rgba(0, 240, 255, 0.6),
                76vw 60vh rgba(0, 240, 255, 0.5), 8vw 32vh #00f0ff,
                18vw 22vh rgba(0, 240, 255, 0.6), 48vw 82vh #00f0ff,
                68vw 38vh rgba(0, 240, 255, 0.5), 88vw 68vh #00f0ff,
                96vw 10vh rgba(0, 240, 255, 0.6), 80vw 46vh #00f0ff,
                9vw 85vh rgba(0, 240, 255, 0.5), 29vw 15vh #00f0ff,
                38vw 60vh rgba(0, 240, 255, 0.6), 57vw 91vh #00f0ff,
                71vw 12vh rgba(0, 240, 255, 0.7), 89vw 40vh #00f0ff,
                5vw 52vh rgba(0, 240, 255, 0.5), 42vw 20vh #00f0ff,
                61vw 3vh rgba(0, 240, 255, 0.6), 75vw 80vh #00f0ff,
                19vw 97vh rgba(0, 240, 255, 0.5), 93vw 56vh #00f0ff,
                12vw 68vh rgba(0, 240, 255, 0.6), 33vw 3vh #00f0ff,
                50vw 25vh rgba(0, 240, 255, 0.5), 82vw 88vh #00f0ff,
                66vw 52vh rgba(0, 240, 255, 0.6), 45vw 70vh #00f0ff,
                27vw 83vh rgba(0, 240, 255, 0.4), 85vw 21vh #00f0ff;
            animation: twinkleLogic 6s infinite ease-in-out;
            animation-delay: -2.5s;
        }

        /* 🟩 GRUP HIJAU 1 (Sangat Padat) */
        .green-group-1 {
            box-shadow: 
                18vw 12vh #10b981, 34vw 68vh #10b981, 62vw 86vh #10b981, 86vw 52vh #10b981,
                92vw 20vh #10b981, 40vw 4vh #10b981, 66vw 46vh #10b981, 22vw 85vh #10b981,
                42vw 52vh #10b981, 72vw 64vh #10b981, 15vw 5vh #10b981, 56vw 74vh #10b981,
                7vw 19vh #10b981, 27vw 44vh #10b981, 51vw 8vh #10b981, 81vw 62vh #10b981,
                11vw 60vh #10b981, 49vw 87vh #10b981, 77vw 33vh #10b981, 98vw 80vh #10b981,
                32vw 27vh #10b981, 69vw 79vh #10b981, 85vw 5vh #10b981, 2vw 92vh #10b981,
                20vw 50vh #10b981, 58vw 28vh #10b981, 90vw 95vh #10b981, 44vw 61vh #10b981,
                60vw 15vh #10b981, 3vw 39vh #10b981, 73vw 8vh #10b981, 80vw 71vh #10b981;
            animation: twinkleLogic 7s infinite ease-in-out;
            animation-delay: -1.2s;
        }

        /* 🟩 GRUP HIJAU 2 (Sangat Padat - Delay) */
        .green-group-2 {
            box-shadow: 
                6vw 62vh rgba(16, 185, 129, 0.6), 48vw 30vh rgba(16, 185, 129, 0.7),
                78vw 10vh rgba(16, 185, 129, 0.5), 26vw 36vh rgba(16, 185, 129, 0.6),
                82vw 76vh rgba(16, 185, 129, 0.5), 10vw 70vh rgba(16, 185, 129, 0.5),
                52vw 18vh rgba(16, 185, 129, 0.6), 90vw 38vh rgba(16, 185, 129, 0.4),
                31vw 25vh rgba(16, 185, 129, 0.7), 84vw 94vh rgba(16, 185, 129, 0.5),
                60vw 58vh #10b981, 97vw 70vh #10b981,
                13vw 4vh rgba(16, 185, 129, 0.5), 23vw 53vh #10b981,
                39vw 81vh rgba(16, 185, 129, 0.6), 59vw 42vh #10b981,
                73vw 90vh rgba(16, 185, 129, 0.5), 88vw 15vh #10b981,
                1vw 16vh rgba(16, 185, 129, 0.6), 45vw 68vh #10b981,
                64vw 22vh rgba(16, 185, 129, 0.5), 80vw 55vh #10b981,
                35vw 93vh rgba(16, 185, 129, 0.6), 95vw 31vh #10b981,
                16vw 33vh rgba(16, 185, 129, 0.5), 55vw 5vh #10b981,
                28vw 66vh rgba(16, 185, 129, 0.6), 86vw 47vh #10b981,
                70vw 34vh rgba(16, 185, 129, 0.4), 41vw 89vh #10b981,
                51vw 50vh rgba(16, 185, 129, 0.5), 76vw 63vh #10b981;
            animation: twinkleLogic 8s infinite ease-in-out;
            animation-delay: -4s;
        }

        /* Animasi Transisi Kedip Acak (Meredup Sampai Hilang Total) */
        @keyframes twinkleLogic {
            0%, 100% { 
                opacity: 0; 
            }
            45%, 55% { 
                opacity: 0.9; 
            }
        }
    </style>
</head>
<body>

    <!-- KANVAS BACKGROUND BINTANG BULAT SUPER DENSE -->
    <div class="cyber-space-container">
        <div class="cyber-dots cyan-group-1"></div>
        <div class="cyber-dots cyan-group-2"></div>
        <div class="cyber-dots green-group-1"></div>
        <div class="cyber-dots green-group-2"></div>
    </div>

    <!-- NAVBAR (BEBAS DARI BINTANG) -->
    <nav class="navbar navbar-dark py-3" style="background: #04060d; border-bottom: 2px solid #00f0ff; position: relative; z-index: 10;">
        <div class="container">
            <a class="navbar-brand fw-bold cyber-brand" href="{{ url('/') }}">🌌 Waifu Core v2.6</a>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/admin') }}" class="btn btn-sm btn-cyber px-3" style="font-size: 0.8rem;">
                    CONSOLE PANEL
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container my-5" style="position: relative; z-index: 2;">
        <div class="text-center mb-5">
            <h1 class="cyber-header mb-2">Waifu Database Link</h1>
            <p class="cyber-subtitle text-uppercase">Sinkronisasi data karakter taktis beresolusi tinggi langsung dari mainframe database.</p>
        </div>

        <!-- SEARCH BOX -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form action="{{ url('/') }}" method="GET" class="d-flex gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control form-cyber-input" 
                        placeholder="Cari nama waifu atau anime..." 
                        value="{{ request('search') }}"
                    >
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #00f0ff; border-color: #00f0ff; color: #060913; font-family: 'Orbitron', sans-serif; font-weight: bold;">
                        Cari
                    </button>
                    
                    @if(request('search'))
                        <a href="{{ url('/') }}" class="btn btn-secondary" style="font-family: 'Orbitron', sans-serif;">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- SEARCH ALERT -->
        @if($all_waifu->isEmpty() && request('search'))
            <div class="alert alert-warning text-center rounded-0" style="background: rgba(255, 193, 7, 0.15); border: 1px solid #ffc107; color: #ffeb3b; font-family: 'Rajdhani', sans-serif; font-size: 1.1rem; text-shadow: 0 0 5px rgba(255,235,59,0.3);">
                Data waifu dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan bray.
            </div>
        @endif

        <!-- CARDS GRID -->
        <div class="row">
            @foreach($all_waifu as $w)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                    <div class="card cyber-card h-100">
                        
                        <div class="cyber-img-container">
                            @if($w->foto)
                                <img src="{{ asset('storage/waifu/' . $w->foto) }}" class="cyber-img" alt="{{ $w->nama }}">
                            @else
                                <div class="no-pic-box text-center">
                                    <div class="fs-4 mb-1">⚠️</div>
                                    <small>DATA EMPTY</small>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between p-3">
                            <div class="mb-3">
                                <h5 class="card-title card-title-cyber text-truncate mb-1">{{ $w->nama }}</h5>
                                <span class="badge cyber-badge text-truncate d-inline-block" style="max-width: 100%;">{{ $w->anime }}</span>
                            </div>
                            
                            <a href="{{ route('waifu.show', $w->id) }}" class="btn btn-cyber w-100 py-2 mt-2 text-center">
                                INITIALIZE DETAIL
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div> 

        <!-- PAGINATION -->
        <div class="d-flex justify-content-center mt-5 mb-4 cyber-pagination">
            {{ $all_waifu->links('pagination::bootstrap-5') }}
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>