<div class="mb-10">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Data Prestasi Alumni</h1>
    <p class="text-slate-500 font-medium">Pantau pencapaian dan penghargaan yang diraih para alumni.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nama Alumni</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nomor Induk</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Total Prestasi</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['alumni_stats'] as $stat) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-5 text-slate-900 font-black"><?= $stat['name']; ?></td>
                    <td class="px-6 py-5 text-sm text-slate-500 font-mono"><?= $stat['nomor_induk']; ?></td>
                    <td class="px-6 py-5">
                        <?php if($stat['total_prestation'] > 0) : ?>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-100">
                                <span class="text-xs font-bold"><?= $stat['total_prestation']; ?> Prestasi</span>
                            </div>
                        <?php else : ?>
                            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">Belum Ada</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <a href="<?= BASEURL; ?>/prestation/show/<?= $stat['id']; ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 transition-all text-xs font-bold shadow-sm">
                            <i data-lucide="eye" class="w-4 h-4"></i> Detail Prestasi
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>