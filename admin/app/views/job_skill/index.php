<div class="flex flex-col md:flex-row md:items-start justify-start gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Skill Per Lowongan</h1>
        <p class="text-slate-500 font-medium">Manajemen kualifikasi keahlian untuk lowongan kerja aktif.</p>
    </div>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/50 border-b border-slate-100">
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Lowongan Kerja</th>
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Perusahaan</th>
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Daftar Skill</th>
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            <?php foreach($data['job_skills'] as $js) : ?>
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-8 py-5 font-black text-slate-900"><?= $js['job_name']; ?></td>
                <td class="px-8 py-5">
                    <div class="flex items-center gap-2 text-slate-600">
                        <i data-lucide="building-2" class="w-4 h-4 text-slate-400"></i>
                        <span class="font-bold text-sm"><?= $js['company_name']; ?></span>
                    </div>
                </td>
                <td class="px-8 py-5">
                    <div class="flex flex-wrap gap-1">
                        <?php 
                        if(!empty($js['skills_list'])) :
                            $skills = explode(', ', $js['skills_list']);
                            foreach($skills as $skill) : 
                        ?>
                            <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md text-[10px] font-black uppercase tracking-wider border border-slate-200">
                                <?= $skill; ?>
                            </span>
                        <?php endforeach; 
                        else: ?>
                            <span class="text-slate-400 text-xs italic">Belum ada skill</span>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="px-8 py-5 text-center">
                    <div class="flex justify-center">
                        <a href="<?= BASEURL; ?>/jobskill/show/<?= $js['job_vacancy_id']; ?>" 
                        class="p-2.5 rounded-xl border border-slate-200 text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition-all shadow-sm group">
                            <i data-lucide="eye" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>