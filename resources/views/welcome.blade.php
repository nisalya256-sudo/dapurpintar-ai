<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DapurPintar AI - Asisten Resep Masakan Cerdas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('partials.theme-head')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
            transition: background-color 0.25s, color 0.25s;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Navbar */
        .navbar {
            background: var(--bg-card);
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.04);
            border-bottom: 1px solid var(--border-soft);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--text-main);
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary);
            color: #FFFFFF;
            padding: 12px 26px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(var(--primary-rgb), 0.35);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(var(--primary-rgb), 0.45);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 11px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* Container */
        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Hero Section */
        .hero {
            padding: 70px 0 60px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 50px;
        }

        .badge-ai {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            color: var(--primary);
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.25;
            color: var(--text-heading);
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 35px;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* Hero Card Mockup */
        .hero-card {
            background: var(--bg-card);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.07);
            border: 1px solid var(--border-soft);
            position: relative;
        }

        .hero-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-soft);
        }

        .hero-card-header i {
            font-size: 1.8rem;
            color: var(--primary);
        }

        .tags-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .tag-pill {
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .ai-result-preview {
            background: var(--primary-soft);
            border-left: 4px solid var(--primary);
            padding: 18px;
            border-radius: 12px;
            font-size: 0.9rem;
        }

        .ai-result-preview h4 {
            color: var(--primary);
            font-size: 1rem;
            margin-bottom: 8px;
        }

        /* Stats / Highlights */
        .features-strip {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 35px 25px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
            margin-bottom: 80px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border-soft);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .feature-text h4 {
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--text-heading);
        }

        .feature-text p {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* How It Works Section */
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 12px;
        }

        .section-title p {
            color: var(--text-muted);
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 90px;
        }

        .step-card {
            background: var(--bg-card);
            padding: 35px 25px;
            border-radius: 20px;
            border: 1px solid var(--border-soft);
            text-align: center;
            transition: all 0.3s;
            position: relative;
        }

        .step-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.06);
            border-color: var(--primary);
        }

        .step-number {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 32px;
            height: 32px;
            background: var(--primary);
            color: #FFFFFF;
            border-radius: 50%;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            margin-top: 10px;
        }

        .step-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-heading);
        }

        .step-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Banner CTA */
        .cta-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #FFFFFF;
            border-radius: 28px;
            padding: 60px 40px;
            text-align: center;
            margin-bottom: 80px;
            box-shadow: 0 20px 40px rgba(var(--primary-rgb), 0.3);
        }

        .cta-banner h2 {
            font-size: 2.3rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta-banner p {
            font-size: 1.05rem;
            opacity: 0.95;
            max-width: 650px;
            margin: 0 auto 30px;
        }

        .btn-white {
            background: #FFFFFF;
            color: var(--primary);
            padding: 14px 34px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.25s;
        }

        .btn-white:hover {
            transform: scale(1.04);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
            color: var(--primary-dark);
        }

        /* Footer */
        footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border-soft);
            padding: 30px 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .navbar {
                padding: 15px 20px;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }

            .hero-actions {
                justify-content: center;
            }

            .features-strip {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }

            .steps-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <i class="fa-solid fa-utensils"></i> DapurPintar AI
        </a>
        <div class="nav-right">
            <div class="nav-links">
                <a href="#fitur" class="nav-link">Keunggulan</a>
                <a href="#cara-kerja" class="nav-link">Cara Kerja</a>
                <a href="{{ route('recipes.index') }}" class="nav-link">Dapur AI</a>

                @guest
                    <a href="{{ route('login') }}" class="btn-outline" style="padding: 8px 20px; font-size: 0.9rem;">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">
                        <i class="fa-solid fa-user-plus"></i> Daftar
                    </a>
                @else
                    <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-body); display: inline-flex; align-items: center; gap: 6px; background: var(--bg-muted); padding: 6px 14px; border-radius: 20px;">
                        <i class="fa-solid fa-circle-user" style="color: var(--primary);"></i> {{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-outline" style="padding: 8px 18px; font-size: 0.88rem; cursor: pointer;">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
                        </button>
                    </form>
                @endguest
            </div>

            @include('partials.theme-menu')
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <div>
                <div class="badge-ai">
                    <i class="fa-solid fa-brain"></i> Didukung Gemini AI Cerdas
                </div>
                <h1>Kulkas Hampir Kosong? Biar <span>AI yang Racik</span> Resepnya!</h1>
                <p>
                    Tidak perlu bingung lagi mau masak apa hari ini. Masukkan bahan apa saja yang ada di dapurmu, dan biarkan AI kami menghasilkan panduan resep lezat, hemat, dan antigagal dalam hitungan detik.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('recipes.index') }}" class="btn-primary" style="padding: 15px 32px; font-size: 1.05rem;">
                        <i class="fa-solid fa-sparkles"></i> Mulai Racik Resep Sekarang
                    </a>
                    <a href="#cara-kerja" class="btn-outline">
                        <i class="fa-solid fa-circle-play"></i> Cara Kerja
                    </a>
                </div>
            </div>

            <!-- Hero Mockup Card -->
            <div class="hero-card">
                <div class="hero-card-header">
                    <i class="fa-solid fa-hat-chef"></i>
                    <div>
                        <strong style="color: var(--text-heading); display: block; font-size: 1.05rem;">Contoh Simulasi AI</strong>
                        <span style="color: var(--text-muted); font-size: 0.8rem;">Bahan yang dimasukkan pengguna:</span>
                    </div>
                </div>

                <div class="tags-preview">
                    <span class="tag-pill"><i class="fa-solid fa-bowl-rice"></i> Nasi Putih</span>
                    <span class="tag-pill"><i class="fa-solid fa-drumstick-bite"></i> Ayam Suwir</span>
                    <span class="tag-pill"><i class="fa-solid fa-bottle-droplet"></i> Kecap Manis</span>
                    <span class="tag-pill"><i class="fa-solid fa-egg"></i> Telur</span>
                </div>

                <div class="ai-result-preview">
                    <h4>👨‍🍳 Nasi Goreng Ayam Kecap Spesial</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 6px;">
                        <b>Waktu Memasak:</b> 10 Menit • <b>Tingkat:</b> Mudah
                    </p>
                    <p style="color: var(--text-body);">
                        Tumis bawang hingga harum, masukkan ayam suwir dan telur orak-arik. Masukkan nasi dan lumuri dengan kecap manis hingga beraroma smoky gurih!
                    </p>
                </div>
            </div>
        </section>

        <!-- Features Strip -->
        <section class="features-strip" id="fitur">
            <div class="feature-item">
                <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="feature-text">
                    <h4>Cepat & Instan</h4>
                    <p>Resep jadi dalam hitungan detik</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa-solid fa-kitchen-set"></i></div>
                <div class="feature-text">
                    <h4>Bahan Fleksibel</h4>
                    <p>Pakai apa pun yang ada di kulkas</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa-solid fa-list-check"></i></div>
                <div class="feature-text">
                    <h4>Langkah Praktis</h4>
                    <p>Instruksi memasak jelas & teratur</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fa-solid fa-piggy-bank"></i></div>
                <div class="feature-text">
                    <h4>Hemat & Bebas</h4>
                    <p>Anti mubazir dan 100% gratis</p>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="cara-kerja">
            <div class="section-title">
                <h2>3 Langkah Mudah Memasak</h2>
                <p>Hanya dengan tiga langkah praktis, kamu bisa mengubah bahan sederhana menjadi hidangan istimewa keluarga.</p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                    <h3>1. Masukkan Bahan</h3>
                    <p>Ketik bahan apa saja yang tersisa di dapur atau kulkasmu, lalu tekan tombol Enter untuk menambahkan tag.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <h3>2. AI Meracik Resep</h3>
                    <p>Kecerdasan buatan Gemini AI akan memadukan bumbu pelengkap dan menyusun takaran memasak terbaik.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon"><i class="fa-solid fa-utensils"></i></div>
                    <h3>3. Masak & Sajikan</h3>
                    <p>Ikuti panduan langkah demi langkah yang rapi dan hidangkan makanan hangat nan lezat di meja makan!</p>
                </div>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="cta-banner">
            <h2>Siap Berkreasi di Dapur Hari Ini?</h2>
            <p>Cobalah sekarang dan rasakan kemudahan menemukan inspirasi masakan baru tanpa perlu belanja keluar rumah.</p>
            <a href="{{ route('recipes.index') }}" class="btn-white">
                <i class="fa-solid fa-arrow-right"></i> Buka DapurPintar AI Sekarang
            </a>
        </section>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} <b>DapurPintar AI</b>. Solusi Pintar Memasak dari Rumah.</p>
        </div>
    </footer>

</body>
</html>
