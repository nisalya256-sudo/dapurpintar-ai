<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DapurPintar AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('partials.theme-head')
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-page); color: var(--text-main); padding-bottom: 40px; transition: background-color 0.25s, color 0.25s; }
        .navbar { background: var(--bg-card); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-bottom: 1px solid var(--border-soft); position: sticky; top: 0; z-index: 100; }
        .brand { font-size: 1.3rem; font-weight: 700; color: var(--primary); }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .card { background: var(--bg-card); border-radius: 16px; padding: 25px; box-shadow: var(--shadow-card); margin-bottom: 25px; border: 1px solid var(--border-color); }
        .tag-input-container { border: 2px dashed var(--border-color); border-radius: 12px; padding: 10px; display: flex; flex-wrap: wrap; gap: 8px; min-height: 80px; background: var(--bg-input); align-content: flex-start; }
        .tag { background-color: var(--primary-light); color: var(--primary); padding: 5px 12px; border-radius: 20px; font-size: 0.9rem; font-weight: 500; display: flex; align-items: center; gap: 8px; }
        .tag i { cursor: pointer; }
        .tag-input { border: none; outline: none; background: transparent; color: var(--text-main); flex: 1; min-width: 150px; font-size: 0.95rem; padding: 5px; }
        .btn-submit { width: 100%; margin-top: 20px; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 12px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 14px rgba(var(--primary-rgb), 0.3); }
        .btn-submit:hover { background: var(--primary-dark); }
        .recipe-box { border-left: 4px solid var(--primary); background: var(--primary-soft); padding: 20px; border-radius: 8px; margin-top: 20px; }
        .recipe-content { font-size: 0.95rem; line-height: 1.7; margin-top: 12px; color: var(--text-main); background: var(--bg-card); padding: 18px; border-radius: 8px; border: 1px solid var(--border-color); }
        .recipe-content p { margin-bottom: 12px; }
        .recipe-content ul, .recipe-content ol { margin-left: 24px; margin-bottom: 14px; }
        .recipe-content li { margin-bottom: 6px; }
        .recipe-content h1, .recipe-content h2, .recipe-content h3, .recipe-content h4 { margin: 14px 0 8px; color: var(--text-heading); }
        .btn-submit:disabled { background: var(--primary-disabled); cursor: not-allowed; }
        .quota-banner { margin-bottom: 16px; padding: 12px 16px; border-radius: 12px; font-size: 0.88rem; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; background: var(--primary-soft); border: 1px solid var(--primary-light); color: var(--text-main); }
        .quota-lock-box { margin-top: 18px; padding: 20px; border-radius: 14px; background: var(--primary-soft); border: 1.5px dashed var(--primary); text-align: center; }
        .quota-lock-box h3 { color: var(--text-heading); font-size: 1.05rem; margin-bottom: 6px; }
        .quota-lock-box p { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 16px; }
        .quota-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .btn-auth-primary { background: var(--primary); color: #FFFFFF; padding: 10px 22px; border-radius: 50px; text-decoration: none; font-size: 0.9rem; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; }
        .btn-auth-primary:hover { background: var(--primary-dark); }
        .btn-auth-outline { border: 1.5px solid var(--primary); color: var(--primary); padding: 9px 20px; border-radius: 50px; text-decoration: none; font-size: 0.9rem; font-weight: 600; display: inline-flex; align-items: center; gap: 7px; }
        @media (max-width: 640px) {
            .navbar { padding: 14px 18px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand" style="text-decoration: none;">
            <i class="fa-solid fa-utensils"></i> DapurPintar AI
        </a>
        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            @include('partials.theme-menu')

            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem; font-weight: 500; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-arrow-left"></i> Beranda
            </a>

            @guest
                <a href="{{ route('login') }}" style="color: var(--primary); border: 1.5px solid var(--primary); padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </a>
                <a href="{{ route('register') }}" style="background: var(--primary); color: #FFFFFF; padding: 7px 15px; border-radius: 20px; text-decoration: none; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-user-plus"></i> Daftar
                </a>
            @else
                <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-body); background: var(--bg-muted); padding: 5px 12px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-circle-user" style="color: var(--primary);"></i> {{ Auth::user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #E53E3E; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
                    </button>
                </form>
            @endguest
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div style="background: rgba(56, 161, 105, 0.14); border-left: 4px solid #38A169; color: var(--text-main); padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.92rem; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check" style="color: #38A169;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <!-- Form Input -->
        <form action="{{ route('recipes.store') }}" method="POST" id="recipeForm">
            @csrf
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 8px;">
                    <h2 style="color: var(--text-heading);"><i class="fa-solid fa-wand-magic-sparkles" style="color: var(--primary);"></i> Mau masak apa hari ini?</h2>
                    @auth
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--primary); background: var(--primary-soft); border: 1px solid var(--primary-light); padding: 4px 12px; border-radius: 20px;">
                            <i class="fa-solid fa-infinity"></i> Akses AI Tanpa Batas
                        </span>
                    @endauth
                </div>

                @guest
                    @if(!$isGuestLimited)
                        <div class="quota-banner">
                            <div>
                                <i class="fa-solid fa-gift" style="color: var(--primary);"></i>
                                <b>Mode Tamu:</b> Tersisa <b>{{ $guestRemaining }} dari {{ $guestLimit }}</b> resep gratis. Daftar atau masuk untuk akses tanpa batas!
                            </div>
                            <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 600; text-decoration: none; white-space: nowrap;">
                                Daftar Gratis →
                            </a>
                        </div>
                    @endif
                @endguest

                @if($errors->has('ingredients'))
                    <div style="color: #E53E3E; font-size: 0.88rem; margin-bottom: 10px; font-weight: 500;">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first('ingredients') }}
                    </div>
                @endif

                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px;">Ketik bahan lalu tekan <b>Enter</b>:</p>

                <div class="tag-input-container" id="tagContainer" style="{{ !empty($isGuestLimited) ? 'opacity: 0.6; pointer-events: none;' : '' }}">
                    <input type="hidden" name="ingredients" id="ingredientsHidden">
                    <input type="text" id="tagInput" class="tag-input" placeholder="{{ !empty($isGuestLimited) ? 'Masuk atau daftar untuk melanjutkan...' : 'Ketik bahan & tekan Enter...' }}" {{ !empty($isGuestLimited) ? 'disabled' : '' }}>
                </div>

                @if(!empty($isGuestLimited))
                    <div class="quota-lock-box">
                        <h3><i class="fa-solid fa-lock" style="color: var(--primary);"></i> Kuota Coba Gratis (2 Resep) Sudah Terpakai</h3>
                        <p>Untuk menjaga layanan AI tetap optimal, tamu hanya bisa membuat maksimal <b>2 resep</b>. Silakan masuk atau daftar akun gratis untuk membuat resep sepuasnya!</p>
                        <div class="quota-actions">
                            <a href="{{ route('login') }}" class="btn-auth-primary">
                                <i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang
                            </a>
                            <a href="{{ route('register') }}" class="btn-auth-outline">
                                <i class="fa-solid fa-user-plus"></i> Daftar Akun Gratis
                            </a>
                        </div>
                    </div>
                @else
                    <button type="submit" class="btn-submit">BUATKAN RESEP SEKARANG</button>
                @endif
            </div>
        </form>

        <!-- Riwayat Resep -->
        <div class="card">
            <h2 style="color: var(--text-heading);"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i> Riwayat Resep Kamu</h2>
            
            @isset($recipes)
                @forelse($recipes as $recipe)
                    <div class="recipe-box">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h3 style="color: var(--primary); font-size: 1.1rem;">👨‍🍳 {{ $recipe->title }}</h3>
                            <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" onsubmit="return confirm('Hapus resep?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:none; background:none; color: #E53E3E; cursor:pointer; font-weight:bold;">Hapus</button>
                            </form>
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 8px 0;"><b>Bahan:</b> {{ $recipe->ingredients }}</p>
                        
                        <!-- GAMBAR MASAKAN AI -->
                        @if(!empty($recipe->image_url))
                            <div style="margin: 15px 0 18px 0; border-radius: 14px; overflow: hidden; position: relative; background: var(--primary-soft); border: 1px solid var(--primary-light); box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
                                <img 
                                    src="{{ $recipe->image_url }}" 
                                    alt="{{ $recipe->title }}" 
                                    style="width: 100%; height: 280px; object-fit: cover; display: block;" 
                                    loading="lazy"
                                    onerror="this.parentElement.style.display='none';"
                                >
                                <div style="position: absolute; bottom: 12px; left: 12px; background: rgba(0,0,0,0.65); backdrop-filter: blur(6px); color: #FFF; font-size: 0.78rem; font-weight: 600; padding: 5px 12px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-wand-magic-sparkles" style="color: #FFD43B;"></i> Foto Masakan Kreasi AI
                                </div>
                            </div>
                        @endif

                        <!-- INI BAGIAN UTAMA YANG MENAMPILKAN ISI RESEP -->
                        <div class="recipe-content">
                            {!! \Illuminate\Support\Str::markdown($recipe->content ?? 'Resep sedang diproses atau belum tersedia.') !!}
                        </div>
                    </div>
                @empty
                    <p style="color: var(--text-muted); text-align: center; margin-top: 20px;">Belum ada riwayat resep.</p>
                @endforelse
            @endisset
        </div>
    </div>

    <script>
        const tagContainer = document.getElementById('tagContainer');
        const tagInput = document.getElementById('tagInput');
        const ingredientsHidden = document.getElementById('ingredientsHidden');
        const recipeForm = document.getElementById('recipeForm');

        tagInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim() !== '') {
                e.preventDefault();
                addTag(this.value.trim());
                this.value = '';
            }
        });

        function addTag(text) {
            const tag = document.createElement('div');
            tag.className = 'tag';
            tag.innerHTML = `${text} <i class="fa-solid fa-xmark" onclick="this.parentElement.remove(); updateHiddenInput();"></i>`;
            tagContainer.insertBefore(tag, tagInput);
            updateHiddenInput();
        }

        function updateHiddenInput() {
            const tags = document.querySelectorAll('.tag');
            const bahanList = [];
            tags.forEach(tag => bahanList.push(tag.childNodes[0].textContent.trim()));
            ingredientsHidden.value = bahanList.join(', ');
        }

        recipeForm.addEventListener('submit', function(e) {
            updateHiddenInput();
            if (!ingredientsHidden.value.trim()) {
                e.preventDefault();
                alert('Masukkan minimal satu bahan dulu ya!');
                return;
            }
            const submitBtn = recipeForm.querySelector('.btn-submit');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Meracik resep & foto masakan bersama AI...';
            }
        });
    </script>
</body>
</html>