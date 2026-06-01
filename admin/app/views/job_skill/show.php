<div class="mb-10">
    <a href="<?= BASEURL; ?>/jobskill" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight"><?= $data['job']['name']; ?></h1>
    <p class="text-slate-500 font-medium italic">Kelola kualifikasi skill untuk lowongan ini.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm h-fit">
        <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-6">Tambah Skill Baru</h3>
        <form action="<?= BASEURL; ?>/jobskill/store" method="POST">
            <input type="hidden" name="job_vacancy_id" value="<?= $data['job']['id']; ?>">
            <div class="mb-6">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block ml-1">Pilih Skill</label>
                <select name="skill_id" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 font-bold outline-none focus:border-slate-900 transition-all appearance-none">
                    <option value="">-- Pilih Skill --</option>
                    <?php foreach($data['all_skills'] as $skill) : ?>
                        <option value="<?= $skill['id']; ?>"><?= $skill['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">
                Tambahkan Skill
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Skill yang Dibutuhkan saat ini</h3>
        </div>
        <div class="p-4">
            <?php if(empty($data['current_skills'])) : ?>
                <div class="py-10 text-center">
                    <p class="text-slate-400 font-medium">Belum ada skill yang ditambahkan.</p>
                </div>
            <?php else : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <?php foreach($data['current_skills'] as $cs) : ?>
                    <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl group hover:border-rose-200 transition-all">
                        <span class="font-bold text-slate-700"><?= $cs['skill_name']; ?></span>
                        <a href="<?= BASEURL; ?>/jobskill/delete/<?= $cs['id']; ?>/<?= $data['job']['id']; ?>" 
                           onclick="return confirm('Hapus skill ini?')"
                           class="opacity-0 group-hover:opacity-100 p-2 text-rose-500 hover:bg-rose-100 rounded-xl transition-all">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>