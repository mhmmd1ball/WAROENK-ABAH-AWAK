<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waroenk Abah Awak - Coffee & Soul</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .category-btn.active { background-color: #b45309; color: white; border-color: #b45309; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.4s ease forwards;
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-900">

    <header class="relative h-[80vh] flex items-center justify-center bg-stone-900 text-white">
        <div class="absolute inset-0 opacity-50 bg-[url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1470')] bg-cover bg-center"></div>
        <div class="relative text-center z-10 px-4 flex flex-col items-center">
            <img src="<?php echo e(asset('storage/logo_abah.jpg')); ?>" alt="Logo Waroenk Abah Awak" class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-amber-600 mb-6 shadow-2xl bg-white p-1">

            <h1 class="text-5xl md:text-7xl font-bold mb-4 tracking-tighter">Waroenk Abah Awak</h1>

            <p class="text-xl md:text-2xl font-light tracking-[0.3em] uppercase italic text-amber-200">Authentic Coffee Experience</p>

            <div class="mt-4 inline-flex items-center gap-2 bg-stone-800/80 border border-stone-700 px-5 py-2 rounded-full text-sm font-medium text-white shadow-sm">
                <svg class="w-4 h-4 text-amber-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>Jam Buka: <?php echo e(\App\Models\Setting::where('key', 'jam_buka')->first()?->value ?? 'Setiap Hari (10:00 - 22:00)'); ?></span>
            </div>

            <a href="#menu-section" class="mt-8 inline-block bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-8 rounded-full transition-all transform hover:scale-105 shadow-xl"> Lihat Menu </a>
        </div>
    </header>

    <main id="menu-section" class="max-w-7xl mx-auto px-4 py-20">

        <div class="max-w-4xl mx-auto mb-20">
            <div class="bg-stone-900 rounded-[3rem] p-8 md:p-12 shadow-2xl relative overflow-hidden border border-amber-600/30 text-center">

                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-32 h-32 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
                </div>

                <div class="relative z-10">

                   <span class="bg-amber-600 text-white text-[10px] font-bold px-4 py-1 rounded-full uppercase tracking-widest mb-4 inline-block">Saran Spesial dari Abah</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Lagi ngerasa gimana hari ini?</h2>

                    <div class="flex flex-wrap justify-center gap-3 mb-10">

                        <button onclick="rekomendasi('ngantuk')" class="bg-stone-800 hover:bg-amber-700 text-stone-300 hover:text-white px-6 py-3 rounded-2xl transition-all border border-stone-700 font-medium">🥱 Ngantuk Berat</button>
                        <button onclick="rekomendasi('panas')" class="bg-stone-800 hover:bg-amber-700 text-stone-300 hover:text-white px-6 py-3 rounded-2xl transition-all border border-stone-700 font-medium">☀️ Butuh yang Seger</button>
                        <button onclick="rekomendasi('lapar')" class="bg-stone-800 hover:bg-amber-700 text-stone-300 hover:text-white px-6 py-3 rounded-2xl transition-all border border-stone-700 font-medium">🍽️ Lapar Melanda</button>
                        <button onclick="rekomendasi('santai')" class="bg-stone-800 hover:bg-amber-700 text-stone-300 hover:text-white px-6 py-3 rounded-2xl transition-all border border-stone-700 font-medium">🍃 Pengen Chill</button>
                    </div>

                    <div id="hasil-rekomendasi" class="hidden animate-fade-in">

                       <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 border border-white/10 inline-block">
                            <p class="text-amber-200 text-sm mb-2 italic">Abah saranin kamu pesen:</p>
                            <h3 id="nama-rekomendasi" class="text-2xl font-black text-white uppercase tracking-tighter"></h3>

                       </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center mb-16 text-center">
            <h2 class="text-4xl font-bold border-b-4 border-amber-600 pb-2 inline-block">Daftar Menu Kami</h2>

            <p class="mt-4 text-stone-500 max-w-lg">Dari biji kopi pilihan hingga hidangan spesial, semua disiapkan dengan hati untuk warga Tanjung Morawa.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="category-btn active px-6 py-2 rounded-full border border-amber-600 font-semibold transition-all" data-category="semua">Semua</button>
            <button class="category-btn px-6 py-2 rounded-full border border-amber-600 text-amber-700 font-semibold transition-all hover:bg-amber-600 hover:text-white" data-category="makanan">Makanan</button>

            <button class="category-btn px-6 py-2 rounded-full border border-amber-600 text-amber-700 font-semibold transition-all hover:bg-amber-600 hover:text-white" data-category="minuman">Minuman</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="menu-item group bg-white rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-stone-100 flex flex-col" data-type="<?php echo e(strtolower($menu->category)); ?>">

                    <div class="relative h-80 overflow-hidden bg-stone-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menu->image): ?>
                            <img src="<?php echo e(asset('storage/' . $menu->image)); ?>"
                                 alt="<?php echo e($menu->name); ?>"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"

                                 onerror="this.onerror=null; this.src='<?php echo e(asset('menus/' . basename($menu->image))); ?>'; this.addEventListener('error', function() { this.src='https://placehold.co/600x400?text=Foto+Menyusul'; }, {once: true});">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="absolute top-4 left-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menu->is_available): ?>

                                 <span class="bg-emerald-500/90 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-widest">Tersedia</span>
                            <?php else: ?>
                                <span class="bg-red-500/90 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-widest">Habis</span>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 px-4 py-2 rounded-2xl text-lg font-black shadow-lg">

                             Rp<?php echo e(number_format($menu->price, 0, ',', '.')); ?>

                        </div>
                    </div>
                    <div class="p-8 flex-grow flex flex-col">

                         <div class="mb-2">
                             <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-600"><?php echo e($menu->category ?? 'Premium'); ?></span>
                        </div>
                        <h3 class="text-2xl font-bold mb-3 text-stone-800 group-hover:text-amber-700 transition-colors"><?php echo e($menu->name); ?></h3>
                        <p class="text-stone-500 text-sm leading-relaxed mb-6 flex-grow"><?php echo e($menu->description ?? 'Nikmati varian rasa terbaik yang kami sajikan khusus untuk kamu di Tanjung Morawa.'); ?></p>

                        <a href="https://wa.me/<?php echo e(\App\Models\Setting::where('key', 'whatsapp')->first()?->value ?? '628123456789'); ?>?text=Halo%20Abah%20Awak,%20saya%20mau%20pesan%20*<?php echo e(urlencode($menu->name)); ?>*%20sebanyak%201%20porsi.%20Tolong%20disiapkan%20ya!"
                           target="_blank"
                           class="flex items-center justify-center gap-2 bg-stone-900 hover:bg-amber-700 text-white font-bold py-4 rounded-2xl transition-all active:scale-95 shadow-lg">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Pesan via WhatsApp
                        </a>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full text-center py-24 bg-white rounded-3xl border-2 border-dashed border-stone-200">
                    <p class="text-stone-400 italic text-lg tracking-wide">Belum ada menu yang disajikan hari ini.</p>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </main>

    <footer class="bg-stone-900 text-stone-500 py-20 text-center">
        <div class="max-w-4xl mx-auto px-4 flex flex-col items-center">
            <img src="<?php echo e(asset('storage/logo_abah.jpg')); ?>" alt="Logo Waroenk Abah Awak" class="w-16 h-16 rounded-full mb-6 opacity-80 grayscale hover:grayscale-0 transition-all">

            <h2 class="text-white text-2xl font-bold mb-4">Waroenk Abah Awak</h2>
            <p class="mb-4 text-stone-400">Jl. Tanjung Morawa No. 123, Deli Serdang</p>

            <a href="<?php echo e(\App\Models\Setting::where('key', 'instagram')->first()?->value ?? '#'); ?>" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2 mb-8 bg-gradient-to-tr from-yellow-500 via-pink-500 to-purple-600 text-white rounded-full shadow-sm hover:opacity-90 transition duration-300">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <span class="text-sm font-semibold tracking-wide">Instagram Kami</span>
            </a>

            <p class="text-xs uppercase tracking-widest text-stone-600">&copy; 2026 Kerja Praktik - Kedai Kopi Kebanggaan Tanjung Morawa</p>
        </div>
    </footer>

    <script>
        function rekomendasi(mood) {
            const hasilDiv = document.getElementById('hasil-rekomendasi');
            const namaText = document.getElementById('nama-rekomendasi');
            let saran = "";

            if (mood === 'ngantuk') {
                saran = "Naraya Citrus (Coffee + Lemon)";
            } else if (mood === 'panas') {
                saran = "Juice Bene-Bene";
            } else if (mood === 'lapar') {
                saran = "Gurame Asam Manis";
            } else if (mood === 'santai') {
                saran = "Sahalana PineApple (Cold Brew)";
            }

            namaText.innerText = saran;
            hasilDiv.classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            const menuItems = document.querySelectorAll('.menu-item');

            categoryBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    categoryBtns.forEach(b => {

                        b.classList.remove('active', 'bg-amber-600', 'text-white');
                        b.classList.add('text-amber-700');
                    });
                    btn.classList.add('active', 'bg-amber-600', 'text-white');

                    btn.classList.remove('text-amber-700');

                    const selectedCategory = btn.getAttribute('data-category');
                    menuItems.forEach(item => {
                        const itemCategory = item.getAttribute('data-type');

                        if (selectedCategory === 'semua' || itemCategory === selectedCategory) {
                            item.style.display = 'flex';
                            item.classList.add('animate-fade-in');
                        } else {
                            item.style.display = 'none';
                            item.classList.remove('animate-fade-in');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\WEB4\WAROENK-ABAH-AWAK\resources\views/welcome.blade.php ENDPATH**/ ?>