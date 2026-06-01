<section class="hero-photo min-h-[92vh] flex items-end pt-28">
    <div class="max-w-7xl mx-auto px-6 w-full pb-12 md:pb-16">
        <div class="max-w-3xl text-white">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15 backdrop-blur text-xs font-black uppercase tracking-[0.18em] text-amber-200 mb-6">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                Ekosistem Alumni Terpadu
            </div>
            <h1 class="text-5xl md:text-7xl font-black tracking-tight leading-[0.95] mb-6">SmartLink Ecosystem</h1>
            <p class="text-lg md:text-xl text-slate-200 leading-relaxed max-w-2xl mb-8">
                Platform alumni untuk mempertemukan karier, diskusi teknis, prestasi, dan koneksi lintas angkatan dalam satu ruang digital.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= ALUMNI_URL; ?>/auth/register" class="inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl brand-gradient text-white font-black shadow-xl shadow-amber-950/20">
                    Mulai Terhubung
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <a href="#pathways" class="inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-white/10 border border-white/15 text-white font-bold backdrop-blur hover:bg-white/15 transition">
                    Lihat Akses
                    <i data-lucide="chevron-down" class="w-5 h-5"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-12 max-w-4xl">
            <?php foreach ($data['stats'] as $stat) : ?>
            <div class="bg-white/10 border border-white/15 backdrop-blur rounded-2xl p-5">
                <p class="text-2xl font-black text-white"><?= $stat['value']; ?></p>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-300 mt-1"><?= $stat['label']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-2xl mb-12">
            <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-3">Fitur Utama</p>
            <h2 class="text-3xl md:text-4xl font-black tracking-tight text-slate-950">Satu platform untuk alur alumni yang benar-benar dipakai.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-3xl border border-slate-200 p-7 bg-slate-50">
                <div class="w-12 h-12 rounded-2xl bg-slate-900 text-amber-500 flex items-center justify-center mb-6">
                    <i data-lucide="messages-square" class="w-6 h-6"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-3">Forum Diskusi</h3>
                <p class="text-sm leading-relaxed text-slate-600">Ruang tanya jawab, pengumuman, dan diskusi teknis antar alumni dengan kategori yang rapi.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 p-7 bg-slate-50">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center mb-6">
                    <i data-lucide="briefcase-business" class="w-6 h-6"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-3">Peta Kerja</h3>
                <p class="text-sm leading-relaxed text-slate-600">Publikasi lowongan, detail perusahaan, kebutuhan skill, dan akses melamar yang mudah dibagikan.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 p-7 bg-slate-50">
                <div class="w-12 h-12 rounded-2xl bg-slate-900 text-amber-500 flex items-center justify-center mb-6">
                    <i data-lucide="users-round" class="w-6 h-6"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-3">Direktori Alumni</h3>
                <p class="text-sm leading-relaxed text-slate-600">Temukan rekan berdasarkan angkatan, profil kerja, pengalaman, dan rekam prestasi.</p>
            </div>
        </div>
    </div>
</section>

<section id="pathways" class="py-20 bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-400 mb-3">Pilih Akses</p>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight mb-5">Masuk ke ruang yang sesuai dengan peranmu.</h2>
                <p class="text-slate-400 leading-relaxed">Landing ini menjadi pintu depan untuk aplikasi alumni dan panel pengelola, mengikuti pola folder aplikasi yang sudah ada di SmartLink.</p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <a href="<?= ALUMNI_URL; ?>/auth" class="group rounded-3xl bg-white text-slate-950 p-7 hover:-translate-y-1 transition">
                    <div class="flex items-center justify-between mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center">
                            <i data-lucide="user-round-check" class="w-6 h-6"></i>
                        </div>
                        <i data-lucide="arrow-up-right" class="w-5 h-5 text-slate-400 group-hover:text-amber-600 transition"></i>
                    </div>
                    <h3 class="text-xl font-black mb-2">Portal Alumni</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Forum, peta kerja, profil, direktori, dan pusat bantuan komunitas.</p>
                </a>

                <a href="<?= ADMIN_URL; ?>/auth" class="group rounded-3xl bg-slate-900 border border-slate-800 p-7 hover:-translate-y-1 transition">
                    <div class="flex items-center justify-between mb-8">
                        <div class="w-12 h-12 rounded-2xl bg-slate-800 text-amber-400 flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <i data-lucide="arrow-up-right" class="w-5 h-5 text-slate-500 group-hover:text-amber-400 transition"></i>
                    </div>
                    <h3 class="text-xl font-black mb-2">Panel Admin</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">Kelola alumni, forum, lowongan kerja, master data, dan laporan.</p>
                </a>
            </div>
        </div>
    </div>
</section>

<section id="community" class="py-20 bg-[#f8fafc]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="rounded-3xl overflow-hidden min-h-[420px] bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1400&q=80');"></div>
            <div>
                <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-3">Komunitas</p>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-slate-950 mb-5">Bangun jaringan alumni yang aktif, terukur, dan mudah dikelola.</h2>
                <p class="text-slate-600 leading-relaxed mb-8">SmartLink menyatukan interaksi harian alumni dengan kebutuhan pengelolaan data institusi, sehingga komunitas tidak berhenti di grup chat saja.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm font-bold text-slate-700">Profil dan riwayat alumni lebih mudah diperbarui.</p>
                    </div>
                    <div class="flex gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm font-bold text-slate-700">Lowongan kerja tersusun dengan kebutuhan skill.</p>
                    </div>
                    <div class="flex gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm font-bold text-slate-700">Diskusi dan komentar berada dalam kontrol moderasi.</p>
                    </div>
                    <div class="flex gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0"></i>
                        <p class="text-sm font-bold text-slate-700">Admin mendapat alur kelola konten yang terpisah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
