<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Core Database - {{ $waifu->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #060913;
            color: #e2e8f0;
            font-family: 'Rajdhani', sans-serif;
            background-image: 
                linear-gradient(rgba(6, 9, 19, 0.92), rgba(6, 9, 19, 0.92)),
                linear-gradient(to right, rgba(0, 240, 255, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 240, 255, 0.04) 1px, transparent 1px);
            background-size: 100% 100%, 40px 40px, 40px 40px;
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        .cyber-brand {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #ffffff;
        }

        .brand-purple {
            color: #ff00ff;
            text-shadow: 0 0 10px rgba(255, 0, 255, 0.6);
        }

        .cyber-panel {
            background: rgba(13, 20, 38, 0.9) !important;
            border: 1px solid #00f0ff;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 30px rgba(0, 240, 255, 0.15);
            padding: 35px;
            position: relative;
            z-index: 5;
        }

        .cyber-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(90deg, #00f0ff, #ff00ff);
        }

        .detail-title {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 2px;
            color: #ffffff;
            text-shadow: 0 0 15px rgba(0, 240, 255, 0.6);
        }

        .img-cyber-frame {
            border: 1px solid rgba(0, 240, 255, 0.4);
            padding: 0;
            background: #ffffff;
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.2);
        }

        .img-cyber-frame img {
            width: 100%;
            border-radius: 0;
            object-fit: cover;
            max-height: 450px;
            display: block;
        }

        .tech-tag-container {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
        }

        .tag-class {
            border: 1px solid #ff00ff;
            color: #ff00ff;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            padding: 3px 12px;
            text-transform: uppercase;
        }

        .tag-level {
            border: 1px solid #00f0ff;
            color: #00f0ff;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            padding: 3px 12px;
        }

        .btn-cyber-back {
            background: transparent;
            border: 1px solid #00f0ff;
            color: #00f0ff;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            border-radius: 0;
            position: relative;
            z-index: 10;
        }

        .btn-cyber-back:hover {
            background: rgba(0, 240, 255, 0.1);
            color: #ffffff;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
        }

        .cyber-label {
            color: #ffffff !important;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1.5px;
            font-size: 0.85rem;
            font-weight: 700;
            text-shadow: 0 0 8px rgba(0, 240, 255, 0.3);
        }

        .cyber-status {
            color: #ff00ff !important;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-shadow: 0 0 8px rgba(255, 0, 255, 0.4);
        }

        .cyber-sub-panel {
            background: rgba(6, 9, 19, 0.6);
            border: 1px solid rgba(0, 240, 255, 0.3);
            padding: 18px;
            height: 100%;
        }

        .sub-panel-header {
            font-family: 'Orbitron', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: #ffffff;
            border-bottom: 1px solid rgba(0, 240, 255, 0.3);
            padding-bottom: 8px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
        }

        .cyber-mock-tabs {
            display: flex;
            gap: 5px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
        }
        
        .mock-tab-item {
            padding: 6px 15px;
            border: 1px solid rgba(0, 240, 255, 0.3);
            color: rgba(0, 240, 255, 0.6);
            cursor: pointer;
            user-select: none;
            transition: all 0.2s ease-in-out;
        }
        
        .mock-tab-item:hover {
            background: rgba(0, 240, 255, 0.1);
            color: #00f0ff;
        }
        
        .mock-tab-item.active {
            background: #00f0ff;
            color: #000000;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
            border-color: #00f0ff;
        }

        .cyber-attribute-item {
            margin-bottom: 15px;
        }

        .cyber-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .cyber-progress-label {
            font-family: 'Orbitron', sans-serif;
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #cbd5e1;
            letter-spacing: 1px;
        }

        .cyber-progress-value {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: #00f0ff;
            text-shadow: 0 0 5px rgba(0, 240, 255, 0.5);
        }
        
        .cyber-progress-bg {
            background-color: rgba(0, 240, 255, 0.05) !important;
            border: 1px solid rgba(0, 240, 255, 0.3);
            height: 12px;
            border-radius: 0;
        }

        .cyber-progress-bar {
            background: linear-gradient(90deg, #00f0ff, #ff00ff) !important;
            box-shadow: 0 0 8px #00f0ff;
        }

        .media-grid-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            padding: 5px 0;
        }

        .media-thumb {
            border: 1px solid rgba(0, 240, 255, 0.3);
            background: rgba(13, 20, 38, 0.8);
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .media-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .thumb-locked {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(6, 9, 19, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff00ff;
            font-size: 1rem;
            font-family: 'Orbitron', sans-serif;
            cursor: pointer;
            transition: background 0.3s;
            z-index: 2;
        }

        .thumb-locked:hover {
            background: rgba(6, 9, 19, 0.7);
            color: #00f0ff;
        }

        .analysis-text {
            background: rgba(255, 0, 255, 0.03);
            border: 1px solid rgba(255, 0, 255, 0.2);
            padding: 12px;
            font-size: 0.95rem;
            color: #e2e8f0;
            text-align: justify;
        }

        .intel-feed-box {
            background: rgba(249, 115, 22, 0.03); 
            border: 1px solid rgba(249, 115, 22, 0.3);
        }

        .btn-cyber-news {
            background: transparent;
            border: 1px solid #f97316;
            color: #f97316;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 0;
        }

        .btn-cyber-news:hover {
            background: #f97316;
            color: #060913;
            box-shadow: 0 0 15px rgba(249, 115, 22, 0.5);
        }

        /* Cyberpunk Modal Styling */
        .cyber-modal-content {
            background: rgba(13, 20, 38, 0.95) !important;
            border: 2px solid #ff00ff !important;
            box-shadow: 0 0 25px rgba(255, 0, 255, 0.3);
            color: #e2e8f0;
            font-family: 'Rajdhani', sans-serif;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .cyber-modal-header {
            border-bottom: 1px solid rgba(255, 0, 255, 0.3);
            font-family: 'Orbitron', sans-serif;
        }

        .cyber-modal-footer {
            border-top: 1px solid rgba(255, 0, 255, 0.3);
        }

        .cyber-radio-label {
            display: block;
            padding: 10px 15px;
            background: rgba(6, 9, 19, 0.5);
            border: 1px solid rgba(0, 240, 255, 0.3);
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .cyber-radio-label:hover {
            background: rgba(0, 240, 255, 0.1);
            border-color: #00f0ff;
        }

        .cyber-radio-input:checked + .cyber-radio-label {
            background: rgba(255, 0, 255, 0.15);
            border-color: #ff00ff;
            box-shadow: 0 0 8px rgba(255, 0, 255, 0.3);
        }

        /* ==========================================
           CYBER SNOW GENERATOR (HIGH DENSITY PACK)
           ========================================== */
        .cyber-snow-field {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }

        .snow-particles {
            background: transparent;
            border-radius: 50%;
            animation: snowFall 22s linear infinite, colorShift 6s ease-in-out infinite;
        }

        .snow-layer-1 {
            width: 6px;
            height: 6px;
            box-shadow: 
                5vw 5vh #00f0ff, 15vw 12vh #10b981, 25vw 8vh #00f0ff, 35vw 22vh #10b981,
                45vw 15vh #00f0ff, 55vw 3vh #10b981, 65vw 18vh #00f0ff, 75vw 11vh #10b981,
                85vw 25vh #00f0ff, 95vw 7vh #10b981, 2vw 35vh #00f0ff, 12vw 42vh #10b981,
                22vw 31vh #00f0ff, 32vw 48vh #10b981, 42vw 33vh #00f0ff, 52vw 49vh #10b981,
                62vw 37vh #00f0ff, 72vw 41vh #10b981, 82vw 34vh #00f0ff, 92vw 46vh #10b981,
                7vw 55vh #00f0ff, 17vw 62vh #10b981, 27vw 58vh #00f0ff, 37vw 72vh #10b981,
                47vw 65vh #00f0ff, 57vw 53vh #10b981, 67vw 68vh #00f0ff, 77vw 61vh #10b981,
                87vw 75vh #00f0ff, 97vw 57vh #10b981, 4vw 85vh #00f0ff, 14vw 92vh #10b981,
                24vw 81vh #00f0ff, 34vw 98vh #10b981, 44vw 83vh #00f0ff, 54vw 99vh #10b981,
                64vw 87vh #00f0ff, 74vw 91vh #10b981, 84vw 84vh #00f0ff, 94vw 96vh #10b981;
            animation-duration: 15s;
        }

        .snow-layer-2 {
            width: 4px;
            height: 4px;
            box-shadow: 
                3vw 10vh #10b981, 13vw 4vh #00f0ff, 23vw 19vh #10b981, 33vw 13vh #00f0ff,
                43vw 27vh #10b981, 53vw 11vh #00f0ff, 63vw 5vh #10b981, 73vw 20vh #00f0ff,
                83vw 16vh #10b981, 93vw 29vh #00f0ff, 8vw 38vh #10b981, 18vw 47vh #00f0ff,
                28vw 36vh #10b981, 38vw 44vh #00f0ff, 48vw 39vh #10b981, 58vw 42vh #10b981,
                68vw 32vh #10b981, 78vw 45vh #00f0ff, 88vw 40vh #10b981, 98vw 35vh #10b981,
                9vw 52vh #10b981, 19vw 69vh #00f0ff, 29vw 54vh #10b981, 39vw 67vh #00f0ff,
                49vw 51vh #10b981, 59vw 63vh #00f0ff, 69vw 56vh #10b981, 79vw 66vh #00f0ff,
                89vw 59vh #10b981, 99vw 64vh #00f0ff, 1vw 78vh #10b981, 11vw 84vh #00f0ff,
                21vw 72vh #10b981, 31vw 89vh #00f0ff, 41vw 76vh #10b981, 51vw 82vh #00f0ff,
                61vw 79vh #10b981, 71vw 85vh #00f0ff, 81vw 73vh #10b981, 91vw 88vh #00f0ff;
            animation-duration: 20s;
            animation-delay: -6s;
        }

        @keyframes snowFall {
            0% { transform: translateY(-100vh); }
            100% { transform: translateY(100vh); }
        }

        @keyframes colorShift {
            0%, 100% { filter: drop-shadow(0 0 8px #00f0ff) hue-rotate(0deg); opacity: 0.5; }
            50% { filter: drop-shadow(0 0 12px #10b981) hue-rotate(120deg); opacity: 0.8; }
        }

        /* ==========================================
           FITUR BARU: ANIMASI VIZ & OVERLORD Title
           ========================================== */
        /* Fitur 1: Animasi Shake Merah saat Salah Jawab */
        @keyframes system-shake {
            0%, 100% { transform: translateX(0); border-color: rgba(255, 0, 255, 0.3); }
            20%, 60% { transform: translateX(-8px); border-color: #ff003c; box-shadow: 0 0 15px #ff003c; }
            40%, 80% { transform: translateX(8px); border-color: #ff003c; box-shadow: 0 0 15px #ff003c; }
        }
        .denied-shake {
            animation: system-shake 0.4s ease-in-out 2;
            border: 2px solid #ff003c !important;
        }

        /* Fitur 2: Efek Transisi Dekripsi Visual */
        .decrypting-viz {
            animation: decrypt-glitch 1s steps(4) forwards;
            filter: brightness(2) contrast(3) blur(10px);
        }
        @keyframes decrypt-glitch {
            0% { filter: brightness(3) blur(15px) hue-rotate(90deg); opacity: 0.3; }
            50% { filter: brightness(1.5) blur(5px); opacity: 0.7; }
            100% { filter: brightness(1) blur(0px); opacity: 1; }
        }

        /* Fitur 3: Overlord Txt Glitch */
        .overlord-text {
            color: #ff003c !important;
            font-weight: bold;
            text-shadow: 0 0 10px #ff003c, 0 0 20px #ff003c;
            animation: overlord-glitch 2s infinite;
        }
        @keyframes overlord-glitch {
            0%, 100% { opacity: 1; text-shadow: 0 0 10px #ff003c; }
            50% { opacity: 0.8; text-shadow: 0 0 20px #ff003c, 0 0 5px #fff; }
        }

        /* Fitur 4: Secret Terminal Styling */
        #secret-terminal-panel {
            background: rgba(10, 10, 15, 0.98);
            border: 1px solid #00ffcc;
            box-shadow: 0 0 20px rgba(0, 255, 204, 0.3);
            font-family: 'Courier New', Courier, monospace;
            transition: all 0.5s ease-in-out;
        }
        .terminal-glitch-green {
            color: #00ffcc;
            text-shadow: 0 0 5px #00ffcc;
        }
    </style>
</head>
<body>

    <div class="cyber-snow-field">
        <div class="snow-particles snow-layer-1"></div>
        <div class="snow-particles snow-layer-2"></div>
    </div>

    <nav class="navbar navbar-dark py-3" style="background: #04060d; border-bottom: 2px solid #00f0ff; position: relative; z-index: 10;">
        <div class="container">
            <a class="navbar-brand fw-bold cyber-brand" href="{{ url('/') }}">
                🎛️ TEAM WAIFU<span class="brand-purple">_CARE</span>
            </a>
            <a href="{{ url('/') }}" class="btn btn-cyber-back px-4">◀ RETURN TO MAIN FRAME</a>
        </div>
    </nav>

    <div class="container my-5" style="position: relative; z-index: 4;">
        <div class="cyber-panel">
            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="mb-1 cyber-label">CORE DATABASE // SYSTEM_VISUALIZATION</div>
                    <h2 class="detail-title text-uppercase">CORE DATABASE - {{ $waifu->nama }}</h2>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-12 col-md-4">
                    <div class="img-cyber-frame text-center">
                        @if($waifu->foto)
                            <img src="{{ asset('storage/waifu/' . $waifu->foto) }}" alt="{{ $waifu->nama }}">
                        @else
                            <div class="py-5 text-muted" style="font-family: 'Orbitron', sans-serif; background-color: #0b0f19;">
                                ⚠️ NO PICTURE DETECTED
                            </div>
                        @endif
                    </div>
                    
                    <div class="tech-tag-container">
                        <span class="tag-class">CLASS: {{ $waifu->kelas ?? 'CHAR' }}</span>
                        <span class="tag-level">★ LVL {{ $waifu->level ?? '9' }}</span>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    
                    <div class="cyber-mock-tabs mb-3">
                        <div class="mock-tab-item" id="tab-btn-overview" onclick="openCyberTab('overview')">[ OVERVIEW ]</div>
                        <div class="mock-tab-item" id="tab-btn-attributes" onclick="openCyberTab('attributes')">[ ATTRIBUTES ]</div>
                        <div class="mock-tab-item active" id="tab-btn-medialog" onclick="openCyberTab('medialog')">[ MEDIA LOG ]</div>
                    </div>

                    <div class="row g-3">
                        
                        <div class="col-12 cyber-tab-content d-none" id="content-overview">
                            <div class="cyber-sub-panel">
                                <div class="sub-panel-header">
                                    <span>CORE PROFILE // {{ strtoupper($waifu->nama) }}</span>
                                    <span style="color: #ff00ff;">OVERVIEW</span>
                                </div>
                                <div class="analysis-text mb-3" style="background: rgba(0, 240, 255, 0.02); border-color: rgba(0, 240, 255, 0.2);">
                                    <p class="mb-2"><strong style="color: #00f0ff;">Nama Lengkap:</strong> {{ $waifu->nama }}</p>
                                    <p class="mb-2"><strong style="color: #00f0ff;">Asal Semesta:</strong> {{ $waifu->anime }}</p>
                                    <p class="mb-0"><strong style="color: #00f0ff;">Status Enkripsi:</strong> Terverifikasi pada Database Core Waifu_Care.</p>
                                </div>
                                <div class="sub-panel-header mt-4" style="margin-bottom: 8px;">
                                    <span>BIOGRAPHY DATA</span>
                                </div>
                                <div class="analysis-text">
                                    {{ $waifu->deskripsi ?? 'Tidak ada deskripsi sistem yang tercatat untuk entitas ini.' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12 cyber-tab-content d-none" id="content-attributes">
                            <div class="cyber-sub-panel">
                                <div class="sub-panel-header">
                                    <span>TACTICAL ATTRIBUTES // {{ strtoupper($waifu->nama) }}</span>
                                    <span style="color: #00f0ff;">STATS</span>
                                </div>
                                
                                @php
                                    srand($waifu->id);
                                    $intel = rand(70, 98);
                                    $tsun  = rand(60, 99);
                                    $charm = rand(65, 95);
                                @endphp

                                <div class="cyber-attribute-item">
                                    <div class="cyber-progress-header">
                                        <span class="cyber-progress-label">Intelligence</span>
                                        <span class="cyber-progress-value">{{ $intel }}%</span>
                                    </div>
                                    <div class="progress cyber-progress-bg">
                                        <div class="progress-bar cyber-progress-bar" role="progressbar" style="width: {{ $intel }}%"></div>
                                    </div>
                                </div>

                                <div class="cyber-attribute-item">
                                    <div class="cyber-progress-header">
                                        <span class="cyber-progress-label">Tsundere Level</span>
                                        <span class="cyber-progress-value">{{ $tsun }}%</span>
                                    </div>
                                    <div class="progress cyber-progress-bg">
                                        <div class="progress-bar cyber-progress-bar" role="progressbar" style="width: {{ $tsun }}%"></div>
                                    </div>
                                </div>

                                <div class="cyber-attribute-item">
                                    <div class="cyber-progress-header">
                                        <span class="cyber-progress-label">Charm</span>
                                        <span class="cyber-progress-value">{{ $charm }}%</span>
                                    </div>
                                    <div class="progress cyber-progress-bg">
                                        <div class="progress-bar cyber-progress-bar" role="progressbar" style="width: {{ $charm }}%"></div>
                                    </div>
                                </div>

                                <div class="sub-panel-header mt-4" style="margin-bottom: 8px;">
                                    <span>DATABASE ANALYSIS BRIEF</span>
                                </div>
                                <div class="analysis-text">
                                    {{ Str::limit($waifu->deskripsi, 120, '...') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12 cyber-tab-content" id="content-medialog">
                            <div class="d-flex flex-column justify-content-between h-100">
                                
                                <div class="cyber-sub-panel mb-3 feed-box-orange" style="height: auto; border-color: rgba(249, 115, 22, 0.15);">
                                    <div class="sub-panel-header feed-header-orange" style="border-color: rgba(249, 115, 22, 0.3);">
                                        <span>SECURITY OVERRIDE STATUS</span>
                                        <span id="access-level-title" style="color: #cbd5e1;">LEVEL: ENCRYPTED</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="cyber-label text-white" style="font-size: 0.75rem;">DECRYPTION PROGRESS</div>
                                        <div class="cyber-status" style="font-size: 0.75rem;" id="decrypt-counter">0 / 8 ASSETS</div>
                                    </div>
                                    <div class="progress cyber-progress-bg" style="height: 8px; border-color: rgba(249, 115, 22, 0.2);">
                                        <div id="decrypt-progress-bar" class="progress-bar" role="progressbar" style="width: 0%; background: linear-gradient(90deg, #f97316, #ff00ff); box-shadow: 0 0 5px #f97316;"></div>
                                    </div>
                                </div>

                                <div class="cyber-sub-panel flex-grow-1">
                                    <div class="sub-panel-header">
                                        <span>TACTICAL ATTRIBUTES // ASSET LOG</span>
                                    </div>
                                    <div class="mb-2 text-uppercase" style="font-size: 0.8rem; color: #ff00ff; font-family: 'Orbitron';">Media Log // Active Data</div>
                                    
                                    <div class="media-grid-box">
                                        @php 
                                            $totalGalleries = $waifu->galleries ? $waifu->galleries->count() : 0; 
                                        @endphp

                                        @if($totalGalleries > 0)
                                            @foreach($waifu->galleries->take(8) as $index => $gallery)
                                                <div class="media-thumb gallery-item-box" id="gallery-box-{{ $index }}">
                                                    <img src="{{ asset('storage/waifu/gallery/' . $gallery->foto_mini) }}" alt="Asset Grid" class="media-content-viz">
                                                    @if($index >= 3)
                                                        <div class="thumb-locked" id="lock-overlay-{{ $index }}" onclick="triggerQuiz({{ $index }})">🔒</div>
                                                    @endif
                                                </div>
                                            @endforeach

                                            @for ($i = $totalGalleries; $i < 8; $i++)
                                                <div class="media-thumb gallery-item-box" id="gallery-box-{{ $i }}">
                                                    <div class="w-100 h-100" style="background: #0b0f19; display:flex; align-items:center; justify-content:center;">
                                                        <span style="color: rgba(0,240,255,0.1); font-size: 0.7rem; font-family:'Orbitron';">EMPTY</span>
                                                    </div>
                                                    <div class="thumb-locked" id="lock-overlay-{{ $i }}" onclick="triggerQuiz({{ $i }})">🔒</div>
                                                </div>
                                            @endfor
                                        @else
                                            @for ($i = 1; $i <= 8; $i++)
                                                <div class="media-thumb gallery-item-box" id="gallery-box-{{ $i }}">
                                                    @if($waifu->foto)
                                                        <img src="{{ asset('storage/waifu/' . $waifu->foto) }}" alt="Asset Grid Default" class="media-content-viz">
                                                    @else
                                                        <div class="w-100 h-100" style="background: #0b0f19;"></div>
                                                    @endif
                                                    
                                                    @if($i > 3)
                                                        <div class="thumb-locked" id="lock-overlay-{{ $i }}" onclick="triggerQuiz({{ $i }})">🔒</div>
                                                    @endif
                                                </div>
                                            @endfor
                                        @endif
                                    </div>
                                </div>

                                <div class="p-3 intel-feed-box mt-3 feeds-box-orange" style="border-color: rgba(249, 115, 22, 0.3);">
                                    <div class="cyber-label mb-2" style="font-size: 0.75rem; color: #f97316 !important;">LATEST INTELLIGENCE FEED</div>
                                    <p class="mb-2" style="font-size: 0.9rem; color: #cbd5e1; line-height: 1.4;">
                                        Track live updates, articles, and active siber trends for <strong>{{ $waifu->nama }}</strong>.
                                       
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="https://myanimelist.net/character.php?q={{ urlencode($waifu->nama) }}" target="_blank" class="btn btn-cyber-news px-3 py-1 feed-btn-orange" style="border-color: #f97316; color: #f97316;">
                                            🌐 MAL CORE
                                        </a>
                                        <a href="https://www.google.com/search?q={{ urlencode($waifu->nama . ' ' . $waifu->anime) }}" target="_blank" class="btn btn-cyber-news px-3 py-1 feed-btn-orange" style="border-color: #f97316; color: #f97316;">
                                            📰 FEED
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div> </div> 
            </div> 

            <div id="secret-terminal-panel" class="d-none mt-4 p-4 rounded position-relative" style="z-index: 10;">
                <div class="d-flex justify-content-between border-bottom border-secondary pb-2 mb-3">
                    <span class="terminal-glitch-green fw-bold">⚡ OVERRIDE TERMINAL // ACCESS GRANTED</span>
                    <button type="button" class="btn-close btn-close-white small" onclick="closeSecretTerminal()"></button>
                </div>
                <div class="terminal-body text-white">
                    <p class="text-success mb-1">> Injecting voice matrix sequence data...</p>
                    <p class="text-warning mb-3">> Playing decrypted audio file: <span class="text-info">{{ strtoupper($waifu->nama) }}_CLASSIFIED_VOICE.mp3</span></p>
                    
                    <audio id="secret-character-voice" src="{{ asset('storage/audio/' . strtolower($waifu->nama) . '_secret.mp3') }}"></audio>
                    
                    <div class="p-3 bg-black rounded border border-dark mb-2">
                        <span class="text-muted d-block small">CLASSIFIED DATA STATS // {{ strtoupper($waifu->nama) }}</span>
                        <ul class="list-unstyled m-0 text-info small" style="font-family: 'Courier New';">
                            <li>• Threat Level: High Spec Cipher</li>
                            <li>• Affiliation: Matrix Core Ovelord</li>
                            <li>• Core Frequency: Stable // Untraceable</li>
                            <li>• Status: <span class="text-danger overlord-text">OVERLORD ACTIVE</span></li>
                        </ul>
                    </div>
                    <p class="text-muted small m-0">> Terminal session active. Waiting for further commands...</p>
                </div>
            </div>
            
            <div class="row mt-4 pt-2" style="border-top: 1px solid rgba(0,240,255,0.1);">
                <div class="col-12">
                    <p class="mb-0 cyber-status">STATUS LAYER: ONLINE // TEAM WAIFU CARE 2026</p>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="cyberQuizModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cyber-modal-content">
                <div class="modal-header cyber-modal-header">
                    <h5 class="modal-title" id="quizTitle">🔒 SECURITY ENCRYPTION KEY</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="cyber-label text-warning mb-3">Jawab pertanyaan kebudayaan Jepang / Anime berikut untuk membuka enkripsi visual:</p>
                    <h6 class="mb-3 fw-bold text-white" id="quizQuestion">Memuat pertanyaan...</h6>
                    
                    <div id="quizOptions"></div>
                </div>
                <div class="modal-footer cyber-modal-footer">
                    <button type="button" class="btn btn-outline-secondary text-white rounded-0" data-bs-dismiss="modal">CANCEL</button>
                    <button type="button" class="btn btn-cyber-back px-4" onclick="verifyQuizAnswer()">SUBMIT KEY</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Bank Data 100 Soal Kebudayaan Jepang & Pop Kultur Anime (Format Minified Pas)
        const quizBank = [
            { question: "Pakaian tradisional Jepang untuk festival musim panas adalah...", options: ["Yukata", "Kimono", "Hakama", "Jinbei"], correctAnswer: "Yukata" },
            { question: "Seni melipat kertas khas Jepang dinamakan...", options: ["Origami", "Ikebana", "Ukiyo-e", "Kirigami"], correctAnswer: "Origami" },
            { question: "Seni merangkai bunga tradisional Jepang disebut...", options: ["Ikebana", "Bonsai", "Chanoyu", "Origami"], correctAnswer: "Ikebana" },
            { question: "Festival musim panas tradisional di Jepang disebut...", options: ["Matsuri", "Hanami", "Shogatsu", "Tanabata"], correctAnswer: "Matsuri" },
            { question: "Nasi gulung berbalut nori dengan isi ikan/sayuran disebut...", options: ["Sushi", "Ramen", "Takoyaki", "Sashimi"], correctAnswer: "Sushi" },
            { question: "Ibu kota Jepang saat ini berada di kota...", options: ["Tokyo", "Kyoto", "Osaka", "Hiroshima"], correctAnswer: "Tokyo" },
            { question: "Gunung tertinggi dan paling suci di Jepang adalah...", options: ["Gunung Fuji", "Gunung Aso", "Gunung Kita", "Gunung Tate"], correctAnswer: "Gunung Fuji" },
            { question: "Mata uang resmi yang digunakan di negara Jepang adalah...", options: ["Yen", "Won", "Yuan", "Dollar"], correctAnswer: "Yen" },
            { question: "Seni mengerdilkan pohon di dalam pot dangkal disebut...", options: ["Bonsai", "Ikebana", "Tatami", "Sudoku"], correctAnswer: "Bonsai" },
            { question: "Senjata pedang utama yang digunakan kaum Samurai adalah...", options: ["Katana", "Kunai", "Shuriken", "Tanto"], correctAnswer: "Katana" },
            { question: "Tradisi berkumpul menikmati mekarnya bunga Sakura disebut...", options: ["Hanami", "Tsukimi", "Tanabata", "Momiji"], correctAnswer: "Hanami" },
            { question: "Jepang dikenal di seluruh dunia dengan julukan...", options: ["Negeri Sakura", "Tirai Bambu", "Gajah Putih", "Negeri Kincir"], correctAnswer: "Negeri Sakura" },
            { question: "Upacara minum teh tradisional Jepang dikenal sebagai...", options: ["Chanoyu", "Sake Party", "Bento Box", "Matcha Time"], correctAnswer: "Chanoyu" },
            { question: "Prajurit elit Jepang kuno dengan kode etik Bushido adalah...", options: ["Samurai", "Ninja", "Shogun", "Ronin"], correctAnswer: "Samurai" },
            { question: "Distrik di Tokyo yang menjadi pusat otaku dan anime adalah...", options: ["Akihabara", "Shibuya", "Shinjuku", "Harajuku"], correctAnswer: "Akihabara" },
            { question: "Komik asli buatan Jepang biasa disebut dengan istilah...", options: ["Manga", "Manhwa", "Manhua", "Webtoon"], correctAnswer: "Manga" },
            { question: "Mie kuah gurih khas Jepang berkuah kaldu kental adalah...", options: ["Ramen", "Udon", "Soba", "Pasta"], correctAnswer: "Ramen" },
            { question: "Stasiun kereta paling padat dan sibuk di Tokyo adalah...", options: ["Shinjuku", "Shibuya", "Asakusa", "Ueno"], correctAnswer: "Shinjuku" },
            { question: "Kuil Budha tertua di kawasan Asakusa, Tokyo bernama...", options: ["Sensoji", "Kinkakuji", "Meiji", "Fushimi"], correctAnswer: "Sensoji" },
            { question: "Kuil Kyoto dengan ribuan gerbang Torii merah menyala bernama...", options: ["Fushimi Inari", "Kiyomizudera", "Kinkakuji", "Ginkakuji"], correctAnswer: "Fushimi Inari" },
            { question: "Seni teater tradisional Jepang bermasker/topeng adalah...", options: ["Teater Noh", "Kabuki", "Bunraku", "Rakugo"], correctAnswer: "Teater Noh" },
            { question: "Gulat tradisional Jepang antar petarung berbadan besar bernama...", options: ["Sumo", "Kendo", "Karate", "Judo"], correctAnswer: "Sumo" },
            { question: "Bela diri pedang bambu dengan pelindung armor bernama...", options: ["Kendo", "Aikido", "Kyudo", "Jujitsu"], correctAnswer: "Kendo" },
            { question: "Sebutkan istilah global untuk animasi buatan Jepang!", options: ["Anime", "Donghua", "Cartoon", "CGI"], correctAnswer: "Anime" },
            { question: "Sutradara legendaris sekaligus pendiri Studio Ghibli adalah...", options: ["Hayao Miyazaki", "Makoto Shinkai", "Hideaki Anno", "Mamoru Hosoda"], correctAnswer: "Hayao Miyazaki" },
            { question: "Mangaka legendaris yang menciptakan seri One Piece adalah...", options: ["Eiichiro Oda", "Masashi Kishimoto", "Tite Kubo", "Akira Toriyama"], correctAnswer: "Eiichiro Oda" },
            { question: "Siapakah karakter utama yang bercita-cita jadi Hokage di franchise Naruto?", options: ["Naruto Uzumaki", "Sasuke Uchiha", "Kakashi Hatake", "Boruto"], correctAnswer: "Naruto Uzumaki" },
            { question: "Benda magis bola bintang yang dicari dalam seri Dragon Ball berjumlah...", options: ["7", "6", "5", "8"], correctAnswer: "7" },
            { question: "Dinding terluar pelindung umat manusia di anime Attack on Titan adalah...", options: ["Wall Maria", "Wall Rose", "Wall Sina", "Wall Sheena"], correctAnswer: "Wall Maria" },
            { question: "Apa nama notebook pencabut nyawa dalam anime misteri karya Tsugumi Ohba?", options: ["Death Note", "Future Diary", "Anime Book", "Grimoire"], correctAnswer: "Death Note" },
            { question: "Makanan ringan berbentuk bola berisi potongan gurita disebut...", options: ["Takoyaki", "Okonomiyaki", "Taiyaki", "Dorayaki"], correctAnswer: "Takoyaki" },
            { question: "Siapakah nama karakter kapten bajak laut bertopi jerami di One Piece?", options: ["Luffy", "Zoro", "Sanji", "Ace"], correctAnswer: "Luffy" },
            { question: "Pancake jepang bulat berisi pasta kacang merah kesunakan Doraemon adalah...", options: ["Dorayaki", "Taiyaki", "Mochi", "Takoyaki"], correctAnswer: "Dorayaki" },
            { question: "Siapakah nama dewa kematian (Shinigami) pemilik Death Note pertama milik Light?", options: ["Ryuk", "Rem", "L", "Near"], correctAnswer: "Ryuk" },
            { question: "Mata bor ikonik merupakan simbol epik dari anime mecha...", options: ["Gurren Lagann", "Gundam", "Evangelion", "Code Geass"], correctAnswer: "Gurren Lagann" },
            { question: "Karakter utama berambut merah di anime basket Slam Dunk bernama...", options: ["Hanamichi Sakuragi", "Kaede Rukawa", "Takenori Akagi", "Mitsui"], correctAnswer: "Hanamichi Sakuragi" },
            { question: "Kastil emas mengapung yang menjadi latar utama game Sword Art Online Season 1 bernama...", options: ["Aincrad", "Alfheim", "Underworld", "Gun Gale"], correctAnswer: "Aincrad" },
            { question: "Apa judul anime bertema bola voli yang menceritakan tim SMA Karasuno?", options: ["Haikyuu!!", "Kuroko no Basket", "Blue Lock", "Ao Ashi"], correctAnswer: "Haikyuu!!" },
            { question: "Warna khas dari rambut Super Saiyan level 1 adalah...", options: ["Kuning/Emas", "Biru", "Merah", "Hijau"], correctAnswer: "Kuning/Emas" },
            { question: "Siapakah pemburu iblis bertopeng rubah dengan teknik pernapasan air?", options: ["Tanjiro Kamado", "Zenitsu Agatsuma", "Inosuke", "Giyu Tomioka"], correctAnswer: "Tanjiro Kamado" },
            { question: "Kue beras tradisional kenyal bertekstur lengket khas tahun baru adalah...", options: ["Mochi", "Dango", "Dorayaki", "Manju"], correctAnswer: "Mochi" },
            { question: "Istilah bahasa Jepang untuk fenomena komuter berdesakan di kereta adalah...", options: ["Tsukin Jigoku", "Hikikomori", "Otaku", "Salaryman"], correctAnswer: "Tsukin Jigoku" },
            { question: "Kota metropolitan Jepang yang terkenal dengan papan neon gari Glico Man adalah...", options: ["Osaka", "Kyoto", "Nagoya", "Fukuoka"], correctAnswer: "Osaka" },
            { question: "Simbol gerbang tradisional berwarna merah di pintu masuk kuil Shinto disebut...", options: ["Torii", "Fusuma", "Tatami", "Shimenawa"], correctAnswer: "Torii" },
            { question: "Istilah bagi orang yang menarik diri sepenuhnya dari kehidupan sosial di Jepang adalah...", options: ["Hikikomori", "Otaku", "Neet", "Salaryman"], correctAnswer: "Hikikomori" },
            { question: "Seni pertunjukan drama panggung tradisional dengan riasan wajah tebal adalah...", options: ["Kabuki", "Noh", "Bunraku", "Rakugo"], correctAnswer: "Kabuki" },
            { question: "Tikar anyaman jerami tradisional penutup lantai rumah Jepang bernama...", options: ["Tatami", "Futon", "Kotatsu", "Shoji"], correctAnswer: "Tatami" },
            { question: "Meja rendah dengan pemanas internal dan selimut tebal di musim dingin adalah...", options: ["Kotatsu", "Futon", "Tatami", "Zabuton"], correctAnswer: "Kotatsu" },
            { question: "Kasur lipat lantai tradisional Jepang yang praktis disimpan bernama...", options: ["Futon", "Tatami", "Kotatsu", "Makura"], correctAnswer: "Futon" },
            { question: "Pintu geser tradisional berlapis kertas tembus cahaya disebut...", options: ["Shoji", "Fusuma", "Ranma", "Engawa"], correctAnswer: "Shoji" },
            { question: "Sake adalah minuman beralkohol tradisional Jepang yang difermentasi dari...", options: ["Beras", "Gandum", "Anggur", "Kentang"], correctAnswer: "Beras" },
            { question: "Sup kuah fermentasi kedelai yang sering disajikan sebagai pendamping bento adalah...", options: ["Sup Miso", "Oden", "Sukiyaki", "Shabu-shabu"], correctAnswer: "Sup Miso" },
            { question: "Teknik menggoreng makanan dengan balutan tepung renyah tipis disebut...", options: ["Tempura", "Katsu", "Karaage", "Teriyaki"], correctAnswer: "Tempura" },
            { question: "Seni mendongeng tradisional Jepang bergenre komedi tunggal solo adalah...", options: ["Rakugo", "Kabuki", "Manzai", "Kodan"], correctAnswer: "Rakugo" },
            { question: "Sebutkan nama anjing setia ikonik yang patungnya ada di Shibuya!", options: ["Hachiko", "Shiba", "Akita", "Taromaru"], correctAnswer: "Hachiko" },
            { question: "Zodiak tradisional Jepang diadopsi dari siklus 12 nama...", options: ["Hewan (Shio)", "Bintang", "Dewa", "Unsur Alam"], correctAnswer: "Hewan (Shio)" },
            { question: "Distrik busana eksentrik, cosplay, dan kultur pop remaja di Tokyo adalah...", options: ["Harajuku", "Ginza", "Roppongi", "Ueno"], correctAnswer: "Harajuku" },
            { question: "Kawasan elit pusat perbelanjaan butik mewah dan kelas atas di Tokyo adalah...", options: ["Ginza", "Akihabara", "Ikebukuro", "Asakusa"], correctAnswer: "Ginza" },
            { question: "Istilah bagi pekerja kantoran korporat pria paruh waktu di Jepang adalah...", options: ["Salaryman", "Shokunin", "Ronin", "Otaku"], correctAnswer: "Salaryman" },
            { question: "Kotak bekal makanan bepergian estetis khas Jepang dinamakan...", options: ["Bento", "Onigiri", "Donburi", "Ramen"], correctAnswer: "Bento" },
            { question: "Nasi kepal segitiga berbalut rumput laut praktis adalah...", options: ["Onigiri", "Sushi", "Bento", "Sashimi"], correctAnswer: "Onigiri" },
            { question: "Hidangan irisan daging ikan segar mentah tanpa nasi dinamakan...", options: ["Sashimi", "Sushi", "Wasabi", "Gari"], correctAnswer: "Sashimi" },
            { question: "Sambal hijau menyengat pendamping wajib hidangan sushi adalah...", options: ["Wasabi", "Gari", "Shoyu", "Mirin"], correctAnswer: "Wasabi" },
            { question: "Kecap asin khas Jepang penambah rasa gurih umami disebut...", options: ["Shoyu", "Mirin", "Tsuyu", "Tare"], correctAnswer: "Shoyu" },
            { question: "Hari Kedewasaan merayakan pemuda berusia 20 tahun di Jepang disebut...", options: ["Seijin no Hi", "Kodomo no Hi", "Bunka no Hi", "Matsuri"], correctAnswer: "Seijin no Hi" },
            { question: "Festival anak-anak dengan simbol bendera kain ikan koi (Koinobori) disebut...", options: ["Kodomo no Hi", "Hinamatsuri", "Tanabata", "Setsubun"], correctAnswer: "Kodomo no Hi" },
            { question: "Festival bintang romantis di musim panas berdasarkan legenda Orihime-Hikoboshi adalah...", options: ["Tanabata", "Hanami", "Tsukimi", "Obon"], correctAnswer: "Tanabata" },
            { question: "Ritual melempar kacang kedelai mengusir roh jahat/demon di awal musim semi adalah...", options: ["Setsubun", "Obon", "Matsuri", "Shogatsu"], correctAnswer: "Setsubun" },
            { question: "Seni memotong kertas bermotif indah selain origami disebut...", options: ["Kirigami", "Origami", "Chiriye", "Ukiyo-e"], correctAnswer: "Kirigami" },
            { question: "Seni lukis balok kayu tradisional zaman Edo Jepang dinamakan...", options: ["Ukiyo-e", "Kakemono", "Sumie", "Emaki"], correctAnswer: "Ukiyo-e" },
            { question: "Seni melukis indah dengan tinta hitam monokromatik di atas kertas washi disebut...", options: ["Sumie", "Ukiyo-e", "Shodo", "Kanji"], correctAnswer: "Sumie" },
            { question: "Seni kaligrafi menulis aksara kuas tradisional Jepang disebut...", options: ["Shodo", "Kanji", "Hiragana", "Katakana"], correctAnswer: "Shodo" },
            { question: "Aksara fonetik Jepang asli penyambung kalimat berlekuk halus bernama...", options: ["Hiragana", "Katakana", "Kanji", "Romaji"], correctAnswer: "Hiragana" },
            { question: "Aksara Jepang bersudut tajam khusus menulis kata serapan asing adalah...", options: ["Katakana", "Hiragana", "Kanji", "Romaji"], correctAnswer: "Katakana" },
            { question: "Aksara logogram berbentuk simbol adaptasi dari Tiongkok kuno bernama...", options: ["Kanji", "Hiragana", "Katakana", "Romaji"], correctAnswer: "Kanji" },
            { question: "Penulisan alfabet latin untuk mengeja pelafalan bahasa Jepang dinamakan...", options: ["Romaji", "Kanji", "Hiragana", "Katakana"], ROMAJI: "Romaji" },
            { question: "Kata sapaan hormat netral yang diletakkan di akhir nama seseorang adalah...", options: ["San", "Chan", "Kun", "Sama"], correctAnswer: "San" },
            { question: "Sapaan akhir nama bernada imut khusus anak perempuan/hewan peliharaan adalah...", options: ["Chan", "San", "Kun", "Sama"], correctAnswer: "Chan" },
            { question: "Sapaan akhir nama santai untuk teman pria sebaya atau anak laki-laki adalah...", options: ["Kun", "Chan", "San", "Senpai"], correctAnswer: "Kun" },
            { question: "Sapaan akhir nama kasta tertinggi tanda hormat mutlak (misal ke Dewa/Raja) adalah...", options: ["Sama", "San", "Sensei", "Senpai"], correctAnswer: "Sama" },
            { question: "Panggilan hormat untuk guru, dokter, profesor, atau profesi ahli ahli adalah...", options: ["Sensei", "Senpai", "Kohai", "Sama"], correctAnswer: "Sensei" },
            { question: "Panggilan untuk kakak kelas, senior organisasi atau mentor kerja bernama...", options: ["Senpai", "Kohai", "Sensei", "Kun"], correctAnswer: "Senpai" },
            { question: "Istilah untuk adik kelas, junior instansi atau bimbingan magang bawah adalah...", options: ["Kohai", "Senpai", "Sensei", "San"], correctAnswer: "Kohai" },
            { question: "Salam penundukan kepala badan tanda hormat tulus di Jepang disebut...", options: ["Oshigi", "Ojigi", "Seiza", "Rei"], correctAnswer: "Ojigi" },
            { question: "Cara duduk bersimpuh formal lutut menekuk lantai di atas tatami bernama...", options: ["Seiza", "Agura", "Yoko-suwari", "Ojigi"], correctAnswer: "Seiza" },
            { question: "Penginapan penginapan tradisional Jepang berlantai tatami dengan onsen alami bernama...", options: ["Ryokan", "Capsule Hotel", "Minshuku", "Apato"], correctAnswer: "Ryokan" },
            { question: "Pemandian air panas belerang alami terbuka/tertutup khas Jepang dinamakan...", options: ["Onsen", "Sento", "Furo", "Ofuro"], correctAnswer: "Onsen" },
            { question: "Pemandian umum komunal perkotaan non-belerang di pemukiman padat disebut...", options: ["Sento", "Onsen", "Ofuro", "Ryokan"], correctAnswer: "Sento" },
            { question: "Alas kaki bakiak kayu tradisional bertumpu tinggi penahan kain kimono adalah...", options: ["Geta", "Zori", "Tabi", "Uwabaki"], correctAnswer: "Geta" },
            { question: "Sandal anyaman datar kain sutra/kulit pelengkap gaun formal kimono adalah...", options: ["Zori", "Geta", "Tabi", "Uwabaki"], correctAnswer: "Zori" },
            { question: "Kaos kaki putih tradisional dengan jempol terpisah khusus pemakaian geta/zori...", options: ["Tabi", "Uwabaki", "Geta", "Kimono"], correctAnswer: "Tabi" },
            { question: "Sepatu kain karet ringan khusus murid dalam ruangan sekolah Jepang dinamakan...", options: ["Uwabaki", "Tabi", "Sneakers", "Geta"], correctAnswer: "Uwabaki" },
            { question: "Kue beras tusuk bulat manis tiga warna bersiram saus gula kental dinamakan...", options: ["Dango", "Mochi", "Dorayaki", "Manju"], correctAnswer: "Dango" },
            { question: "Wafel berbentuk ikan hias ikonik berisi pasta cokelat atau kacang merah bernama...", options: ["Taiyaki", "Takoyaki", "Dorayaki", "Okonomiyaki"], correctAnswer: "Taiyaki" },
            { question: "Martabak telur gurih kubis panggang wajan datar khas Hiroshima/Kansai bernama...", options: ["Okonomiyaki", "Takoyaki", "Taiyaki", "Sukiyaki"], correctAnswer: "Okonomiyaki" },
            { question: "Sebutkan nama distrik hiburan gemerlap malam, kelab, neon di Shinjuku!", options: ["Kabukicho", "Dotonbori", "Akihabara", "Roppongi"], correctAnswer: "Kabukicho" },
            { question: "Festival musim gugur ziarah arwah leluhur dengan lentera air mengapung adalah...", options: ["Obon", "Tanabata", "Matsuri", "Hanami"], correctAnswer: "Obon" },
            { question: "Kue manis berbentuk daun khas daerah Miyajima berisi pasta manis dinamakan...", options: ["Momiji Manju", "Dango", "Mochi", "Taiyaki"], correctAnswer: "Momiji Manju" },
            { question: "Minuman alkohol sake versi manis berkadar rendah penambah sedap tumisan jepang...", options: ["Mirin", "Shoyu", "Sake", "Tsuyu"], correctAnswer: "Mirin" },
            { question: "Teh hijau bubuk halus premium penunjang utama upacara chanoyu dinamakan...", options: ["Matcha", "Sencha", "Oolong", "Genmaicha"], correctAnswer: "Matcha" }
        ];

        // Variabel Operasional
        let currentActiveIndex = null;
        let selectedQuestionData = null;
        const waifuId = "{{ $waifu->id }}";
        const waifuName = "{{ strtoupper($waifu->nama) }}"; // Untuk Fitur 4 Kode Rahasia
        const storageKey = `opened_locks_waifu_${waifuId}`;
        let keysPressedSequence = ""; // Penampung urutan ketikan user

        // ==========================================
        // AUDIO FEEDBACK SYSTEM (CYBERPUNK SYNTH)
        // ==========================================
        function playCyberSound(type) {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();
                
                if (type === 'success') {
                    // --- Access Granted (Chime Digital Naik Cepat) ---
                    const now = ctx.currentTime;
                    
                    const osc1 = ctx.createOscillator();
                    const gain1 = ctx.createGain();
                    osc1.type = 'sine';
                    osc1.frequency.setValueAtTime(880, now);
                    gain1.gain.setValueAtTime(0.1, now);
                    gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.15);
                    osc1.connect(gain1);
                    gain1.connect(ctx.destination);
                    osc1.start(now);
                    osc1.stop(now + 0.15);
                    
                    const osc2 = ctx.createOscillator();
                    const gain2 = ctx.createGain();
                    osc2.type = 'triangle';
                    osc2.frequency.setValueAtTime(1320, now + 0.08);
                    gain2.gain.setValueAtTime(0.15, now + 0.08);
                    gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.3);
                    osc2.connect(gain2);
                    gain2.connect(ctx.destination);
                    osc2.start(now + 0.08);
                    osc2.stop(now + 0.3);

                } else if (type === 'error') {
                    // --- Access Denied (Buzz/Glitch Peringatan) ---
                    const now = ctx.currentTime;
                    
                    const osc1 = ctx.createOscillator();
                    const gain1 = ctx.createGain();
                    osc1.type = 'sawtooth'; 
                    osc1.frequency.setValueAtTime(120, now);
                    osc1.frequency.linearRampToValueAtTime(80, now + 0.25);
                    
                    gain1.gain.setValueAtTime(0.2, now);
                    gain1.gain.linearRampToValueAtTime(0.001, now + 0.25);
                    
                    osc1.connect(gain1);
                    gain1.connect(ctx.destination);
                    osc1.start(now);
                    osc1.stop(now + 0.25);
                }
            } catch (e) {
                console.log("Audio API diblokir interaksi awal browser:", e);
            }
        }

        // ==========================================
        // LOGIKA CORE & STORAGE (JANGAN DIUBAH)
        // ==========================================
        function getOpenedLocks() {
            const data = localStorage.getItem(storageKey);
            return data ? JSON.parse(data) : [];
        }

        function saveOpenedLock(index) {
            let openedLocks = getOpenedLocks();
            if (!openedLocks.includes(index)) {
                openedLocks.push(index);
                localStorage.setItem(storageKey, JSON.stringify(openedLocks));
            }
        }

        function applyPersistentLocks() {
            const openedLocks = getOpenedLocks();
            openedLocks.forEach(index => {
                const lockOverlay = document.getElementById(`lock-overlay-${index}`);
                if (lockOverlay) {
                    lockOverlay.remove();
                }
            });
            // Update dashboard progress setelah menerapkan gembok terbuka
            updateDecryptionProgress();
        }

        function triggerQuiz(index) {
            currentActiveIndex = index;
            
            // Pilih satu soal acak dari bank data
            const randomIndex = Math.floor(Math.random() * quizBank.length);
            selectedQuestionData = quizBank[randomIndex];

            document.getElementById('quizQuestion').innerText = selectedQuestionData.question;

            const optionsContainer = document.getElementById('quizOptions');
            optionsContainer.innerHTML = '';

            // Gandakan array opsi agar tidak merusak data master bank soal, lalu di-shuffle
            let shuffledOptions = [...selectedQuestionData.options].sort(() => Math.random() - 0.5);

            shuffledOptions.forEach((option, i) => {
                optionsContainer.innerHTML += `
                    <div class="position-relative">
                        <input type="radio" name="cyberQuizOpt" id="opt-${i}" value="${option}" class="cyber-radio-input d-none">
                        <label for="opt-${i}" class="cyber-radio-label rounded text-start">
                            🤖 [NODE_${i+1}] &nbsp; ${option}
                        </label>
                    </div>
                `;
            });

            const myModal = new bootstrap.Modal(document.getElementById('cyberQuizModal'));
            myModal.show();
        }

        // ==========================================
        // FITUR VIZ & INTERAKTIF (BARU & AMAN)
        // ==========================================
        function verifyQuizAnswer() {
            const selectedOpt = document.querySelector('input[name="cyberQuizOpt"]:checked');
            const modalElement = document.getElementById('cyberQuizModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            const targetBox = document.getElementById(`gallery-box-${currentActiveIndex}`);

            if (!selectedOpt) {
                playCyberSound('error');
                alert("PROTOKOL REJECTED: Silakan tentukan satu kunci node terlebih dahulu!");
                // Langsung tutup modal jika asal kirim kosong
                if (modalInstance) modalInstance.hide();
                return;
            }

            if (selectedOpt.value === selectedQuestionData.correctAnswer) {
                playCyberSound('success');
                alert("DEKRIPSI BERHASIL: Node visual terbuka!");
                
                // --- FUNGSI CORE JANGAN DIUBAH ---
                const lockOverlay = document.getElementById(`lock-overlay-${currentActiveIndex}`);
                if (lockOverlay) lockOverlay.remove();
                saveOpenedLock(currentActiveIndex);
                // ---------------------------------

                // --- FITUR 2: Transisi Dekripsi Visual ---
                const targetImg = targetBox.querySelector('.media-content-viz');
                if (targetImg) {
                    targetImg.classList.add('decrypting-viz');
                    // Bersihkan class setelah 1 detik agar performa lancar
                    setTimeout(() => targetImg.classList.remove('decrypting-viz'), 1000);
                }

                if (modalInstance) modalInstance.hide();
                
                // Perbarui dashboard progress
                updateDecryptionProgress();

            } else {
                playCyberSound('error');
                alert("ENKRIPSI GAGAL: Kode salah. Sistem menutup kembali akses modal!");
                
                // --- FITUR 1: Animasi Shake Merah ---
                if (targetBox) {
                    targetBox.classList.add('denied-shake');
                    // Hapus class setelah 1 detik agar bisa dipicu lagi
                    setTimeout(() => targetBox.classList.remove('denied-shake'), 1000);
                }

                // --- LOGIKA TUTUP OTOMATIS SAAT SALAH (JANGAN DIUBAH) ---
                if (modalInstance) modalInstance.hide();
            }
        }

        // FITUR 3: Update Progress Dashboard & Title Overlord
        function updateDecryptionProgress() {
            const galleryItems = document.querySelectorAll('.gallery-item-box');
            const totalAssets = galleryItems.length;
            const openedLocks = getOpenedLocks();
            const unlockedCount = openedLocks.length;

            // Update Teks Counter
            const counterEl = document.getElementById('decrypt-counter');
            if (counterEl) counterEl.innerText = `${unlockedCount} / ${totalAssets} ASSETS UNLOCKED`;

            // Update Progress Bar
            const progressBar = document.getElementById('decrypt-progress-bar');
            if (progressBar && totalAssets > 0) {
                const percentage = (unlockedCount / totalAssets) * 100;
                progressBar.style.width = `${percentage}%`;
            }

            // Update Judul Berdasarkan Status (Fitur 3 OVERLORD)
            const titleEl = document.getElementById('access-level-title');
            if (titleEl) {
                if (unlockedCount === totalAssets && totalAssets > 0) {
                    titleEl.innerHTML = 'LEVEL: <span class="overlord-text">OVERLORD ACTIVE</span>';
                } else if (unlockedCount > 0) {
                    titleEl.innerText = 'LEVEL: NETRUNNER';
                } else {
                    titleEl.innerText = 'LEVEL: ENCRYPTED';
                }
            }
        }

        // FITUR 4: Kode Konami / Terminal Rahasia (Nama Karakter)
        function closeSecretTerminal() {
            const panel = document.getElementById('secret-terminal-panel');
            const audio = document.getElementById('secret-character-voice');
            if (panel) panel.classList.add('d-none');
            if (audio) audio.pause(); // Matikan suara saat ditutup
        }

        // Tab Kontroler Bawaan
        function openCyberTab(tabName) {
            document.querySelectorAll('.cyber-tab-content').forEach(content => {
                content.classList.add('d-none');
            });
            document.querySelectorAll('.mock-tab-item').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById(`content-${tabName}`).classList.remove('d-none');
            document.getElementById(`tab-btn-${tabName}`).classList.add('active');
        }

        // Inisialisasi awal saat dokumen siap
        document.addEventListener("DOMContentLoaded", function() {
            applyPersistentLocks();
            
            // --- FITUR 4: Listener Ketikan Keyboard ---
            document.addEventListener("keydown", function(e) {
                // Ambil karakter dan jadikan uppercase
                const key = e.key.toUpperCase();
                
                // Pastikan yang ditekan adalah huruf A-Z tunggal
                if (key.length === 1 && key.match(/[A-Z]/)) {
                    keysPressedSequence += key;
                    
                    // Batasi panjang string agar tidak kepanjangan (sesuai nama karakter)
                    if (keysPressedSequence.length > waifuName.length) {
                        keysPressedSequence = keysPressedSequence.substring(keysPressedSequence.length - waifuName.length);
                    }
                    
                    // Cek COCOK dengan nama waifu
                    if (keysPressedSequence === waifuName) {
                        const terminalPanel = document.getElementById('secret-terminal-panel');
                        const secretAudio = document.getElementById('secret-character-voice');
                        
                        if (terminalPanel) {
                            terminalPanel.classList.remove('d-none');
                            terminalPanel.scrollIntoView({ behavior: 'smooth' }); // Scroll otomatis ke terminal
                        }
                        
                        if (secretAudio) {
                            secretAudio.currentTime = 0; // Ulang dari awal
                            secretAudio.play().catch(err => console.log("Autoplay audio diblokir. Butuh interaksi user.", err));
                        }
                        
                        keysPressedSequence = ""; // Reset setelah sukses pemicu
                    }
                }
            });
        });
    </script>
</body>
</html>