<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <h1 class="text-4xl font-black text-slate-900 mb-3 tracking-tighter">Peta Kerja</h1>
            <p class="text-slate-500 font-medium">Temukan peluang karir strategis dari jaringan alumni dan perusahaan mitra.</p>
        </div>

        <form action="<?= BASEURL; ?>/job" method="post" class="relative w-full md:w-80 group">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-amber-500 transition-colors"></i>
            <input type="text" 
                   name="keyword" 
                   placeholder="Cari posisi atau kantor..." 
                   value="<?= $data['keyword']; ?>"
                   class="w-full bg-white border border-slate-200 rounded-2xl py-4 pl-12 pr-4 text-sm font-bold focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none shadow-sm">
            
            <?php if(!empty($data['keyword'])) : ?>
                <a href="<?= BASEURL; ?>/job" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-red-500 transition-colors">
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if(empty($data['jobs'])) : ?>
        <div class="bg-white rounded-[40px] border-2 border-dashed border-slate-200 p-20 text-center">
            <div class="w-24 h-24 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-8 text-slate-300">
                <i data-lucide="briefcase" class="w-12 h-12"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-2">Oops! Lowongan nihil.</h3>
            <p class="text-slate-500 max-w-sm mx-auto leading-relaxed">Belum ada lowongan untuk kata kunci tersebut. Coba cari bidang lain atau kembali nanti.</p>
            <a href="<?= BASEURL; ?>/job" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                Refresh Peta Kerja <i data-lucide="rotate-cw" class="w-4 h-4"></i>
            </a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach($data['jobs'] as $job) : ?>
        <div class="bg-white rounded-[32px] border border-slate-200 p-8 shadow-sm hover:shadow-2xl hover:border-amber-200 hover:-translate-y-2 transition-all duration-500 flex flex-col group/card">
            
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-800 shadow-lg group-hover/card:rotate-6 transition-transform">
                    <span class="text-xl font-black text-amber-500 uppercase">
                        <?= substr($job['company_name'], 0, 1); ?>
                    </span>
                </div>
                <span class="px-4 py-1.5 rounded-xl bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest border border-amber-100">
                    <?= $job['type']; ?>
                </span>
            </div>

            <div class="flex-grow">
                <h3 class="text-xl font-black text-slate-900 mb-1 group-hover/card:text-amber-600 transition-colors tracking-tight"><?= $job['name']; ?></h3>
                <p class="text-slate-400 font-bold text-xs uppercase tracking-tighter mb-4 italic"><?= $job['company_name']; ?></p>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-3">
                    <?= $job['description']; ?>
                </p>

                <div class="space-y-3 mb-8 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex items-center gap-3 text-slate-600">
                        <i data-lucide="map-pin" class="w-4 h-4 text-amber-500"></i>
                        <span class="text-xs font-bold"><?= $job['location']; ?></span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <i data-lucide="banknote" class="w-4 h-4 text-emerald-500"></i>
                        <span class="text-xs font-bold text-slate-700">
                            Rp <?= number_format($job['salary_start_range'], 0, ',', '.'); ?> - <?= number_format($job['salary_end_range'], 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 mb-8">
                    <?php foreach($job['skills'] as $skill) : ?>
                        <span class="px-3 py-1 bg-white border border-slate-200 text-slate-500 rounded-lg text-[10px] font-bold uppercase group-hover/card:border-amber-200 transition-colors">
                            # <?= $skill['name']; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="<?= Str::mail($job['main_contact'], $job['name']); ?>"
               target="_blank"
               class="w-full bg-slate-900 text-white text-center py-4 rounded-2xl font-bold text-sm hover:bg-amber-500 transition-all shadow-lg shadow-slate-200 flex items-center justify-center gap-3 group/btn">
                <i data-lucide="send" class="w-4 h-4 group-hover/btn:-translate-y-1 group-hover/btn:translate-x-1 transition-transform"></i>
                Lamar Sekarang
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>