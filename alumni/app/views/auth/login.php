<div class="w-full max-w-[400px]">
    <div class="flex items-center justify-center gap-3 mb-8">
        <div class="brand-gradient p-2.5 rounded-2xl rotate-3 shadow-lg shadow-amber-500/20">
            <i data-lucide="zap" class="text-white w-8 h-8 fill-white"></i>
        </div>
        <h1 class="text-3xl font-black text-white tracking-tighter">SMART<span class="text-amber-500">LINK</span></h1>
    </div>

    <div class="bg-white rounded-[32px] shadow-2xl p-8 border border-slate-700/10">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
            <p class="text-slate-500 text-sm mt-1">Masuk untuk terhubung dengan alumni lainnya.</p>
        </div>

        <form action="<?= BASEURL ?>/auth/processLogin" method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">NIS</label>
                <input type="number" name="nomor_induk" placeholder="Masukkan NIS Anda"
                       class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Masukkan Nama Lengkap Anda" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all outline-none">
            </div>

            <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-bold text-sm hover:bg-slate-800 transition shadow-xl shadow-slate-900/20 flex items-center justify-center gap-2">
                Masuk Sekarang
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
</div>