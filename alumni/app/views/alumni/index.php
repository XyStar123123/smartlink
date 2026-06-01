<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <h1 class="text-4xl font-black text-slate-900 mb-3">Direktori Alumni</h1>
            <p class="text-slate-500 font-medium">Terhubung kembali dengan rekan angkatan dan bangun jaringan profesional.</p>
        </div>

        <form action="<?= BASEURL; ?>/alumni" method="post" class="relative w-full md:w-80">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" 
                   name="keyword" 
                   placeholder="Cari nama, jurusan, kantor..." 
                   value="<?= $data['keyword']; ?>"
                   class="w-full bg-white border border-slate-200 rounded-2xl py-4 pl-12 pr-4 text-sm font-bold focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none shadow-sm">
            <?php if(!empty($data['keyword'])) : ?>
                <a href="<?= BASEURL; ?>/alumni" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if(empty($data['alumni'])) : ?>
        <div class="bg-white rounded-[40px] border border-dashed border-slate-300 p-20 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6 text-slate-300">
                <i data-lucide="users" class="w-10 h-10"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900 mb-2">Alumni tidak ditemukan</h3>
            <p class="text-slate-500">Coba gunakan kata kunci lain seperti nama jurusan atau perusahaan.</p>
            <a href="<?= BASEURL; ?>/alumni" class="inline-block mt-6 text-amber-600 font-bold hover:underline">Reset Pencarian</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach($data['alumni'] as $alumni) : ?>
            <div class="bg-white rounded-[32px] border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <div class="p-8 flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-[32px] bg-slate-900 flex items-center justify-center text-white mb-6 rotate-3 group-hover:rotate-0 transition-transform duration-500 shadow-xl shadow-slate-200">
                        <span class="text-3xl font-black"><?= substr($alumni['name'], 0, 1); ?></span>
                    </div>

                    <h3 class="text-xl font-black text-slate-900 mb-1"><?= $alumni['name']; ?></h3>
                    <p class="text-amber-600 font-bold text-xs uppercase tracking-widest mb-4 italic">
                        <?= $alumni['major_name']; ?> • Angkatan <?= $alumni['graduated_year']; ?>
                    </p>

                    <div class="flex items-center gap-2 px-4 py-2 bg-slate-50 rounded-xl mb-6">
                        <i data-lucide="briefcase" class="w-4 h-4 text-slate-400"></i>
                        <span class="text-sm font-bold text-slate-600">
                            <?= $alumni['job_role']; ?> <span class="text-slate-300 font-medium">at</span> <?= $alumni['job_company']; ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 w-full border-t border-slate-50 pt-6 mb-8">
                        <div class="text-center">
                            <span class="block text-xl font-black text-slate-900"><?= $alumni['total_posts']; ?></span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Diskusi</span>
                        </div>
                        <div class="text-center border-l border-slate-100">
                            <span class="block text-xl font-black text-slate-900"><?= $alumni['total_prestations']; ?></span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Prestasi</span>
                        </div>
                    </div>

                    <a href="<?= BASEURL; ?>/alumni/detail/<?= $alumni['id']; ?>" 
                       class="w-full bg-slate-100 text-slate-900 py-4 rounded-2xl font-bold text-sm hover:bg-slate-900 hover:text-white transition-all duration-300 flex items-center justify-center gap-2">
                        Lihat Profil Lengkap
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>