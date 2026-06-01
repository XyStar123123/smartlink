<div class="mb-10">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Data Pendidikan Alumni</h1>
    <p class="text-slate-500 font-medium">Pantau kelengkapan riwayat pendidikan tinggi para alumni.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nama Alumni</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nomor Induk</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Total Pendidikan</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['alumni_stats'] as $stat) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <p class="font-black text-slate-900 leading-tight"><?= $stat['name']; ?></p>
                    </td>
                    <td class="px-6 py-5">
                        <span class="text-sm text-slate-500 font-mono"><?= $stat['nomor_induk']; ?></span>
                    </td>
                    <td class="px-6 py-5">
                        <?php if($stat['total_education'] > 0) : ?>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span class="text-xs font-bold"><?= $stat['total_education']; ?> Riwayat</span>
                            </div>
                        <?php else : ?>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                <span class="text-xs font-bold">Belum Ada</span>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center">
                            <a href="<?= BASEURL; ?>/education/show/<?= $stat['id']; ?>" 
                               class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:border-slate-300 transition-all shadow-sm text-xs font-bold">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                Detail Pendidikan
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>