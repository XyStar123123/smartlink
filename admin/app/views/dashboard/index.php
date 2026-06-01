<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    
    <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all">
            <i data-lucide="users" class="w-7 h-7"></i>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Total Alumni</p>
        <h3 class="text-4xl font-black text-slate-900 mt-1"><?= $data['count']['alumni']; ?></h3>
    </div>

    <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group">
        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 group-hover:text-white transition-all">
            <i data-lucide="briefcase" class="w-7 h-7"></i>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Lowongan Aktif</p>
        <h3 class="text-4xl font-black text-slate-900 mt-1"><?= $data['count']['jobs']; ?></h3>
    </div>

    <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all">
            <i data-lucide="message-square" class="w-7 h-7"></i>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Diskusi Forum</p>
        <h3 class="text-4xl font-black text-slate-900 mt-1"><?= $data['count']['forums']; ?></h3>
    </div>

    <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group">
        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-all">
            <i data-lucide="building-2" class="w-7 h-7"></i>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Mitra Perusahaan</p>
        <h3 class="text-4xl font-black text-slate-900 mt-1"><?= $data['count']['companies']; ?></h3>
    </div>

</div>

<div class="bg-slate-900 rounded-[40px] p-10 relative overflow-hidden shadow-2xl shadow-slate-900/20">
    <div class="relative z-10 max-w-2xl">
        <h1 class="text-4xl font-black text-white leading-tight mb-4">
            Halo, <span class="text-amber-500"><?= $_SESSION['admin_username']; ?>!</span> <br>
            Sistem SmartLink Siap Dikelola.
        </h1>
        <p class="text-slate-400 font-medium text-lg mb-8">
            Gunakan panel navigasi di sebelah kiri untuk memantau data alumni, memverifikasi lowongan pekerjaan, atau membersihkan konten forum yang tidak sesuai.
        </p>
        <div class="flex gap-4">
            <a href="<?= BASEURL; ?>/alumni" class="bg-amber-500 text-slate-900 px-8 py-4 rounded-2xl font-black hover:bg-amber-400 transition-all">Kelola Alumni</a>
            <a href="<?= BASEURL; ?>/job" class="bg-white/10 text-white border border-white/10 px-8 py-4 rounded-2xl font-black hover:bg-white/20 transition-all">Lihat Lowongan</a>
        </div>
    </div>
    
    <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
    <div class="absolute right-20 top-10 text-white/5 uppercase font-black text-9xl select-none pointer-events-none tracking-tighter">
        ADMIN
    </div>
</div>