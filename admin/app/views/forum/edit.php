<div class="mb-10">
    <a href="<?= BASEURL; ?>/forum" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Forum Diskusi
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Diskusi</h1>
    <p class="text-slate-500 font-medium">Perbarui informasi atau konten diskusi yang telah diterbitkan.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/forum/update" method="POST" class="p-10">
        <input type="hidden" name="id" value="<?= $data['forum']['id']; ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Informasi Dasar</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Judul Diskusi</label>
                    <input type="text" name="title" required 
                        value="<?= $data['forum']['title']; ?>"
                        placeholder="Contoh: Info Lowongan Kerja Batch 2"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all font-bold">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Kategori Forum</label>
                    <select name="category_id" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all appearance-none">
                        <?php foreach($data['categories'] as $cat) : ?>
                            <option value="<?= $cat['id']; ?>" <?= ($cat['id'] == $data['forum']['category_id']) ? 'selected' : ''; ?>>
                                <?= $cat['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="p-6 bg-amber-50/50 rounded-2xl border border-amber-100">
                    <div class="flex gap-3 text-amber-600 mb-2">
                        <i data-lucide="info" class="w-4 h-4 mt-0.5"></i>
                        <span class="text-[10px] font-black uppercase tracking-wider">Status Edit</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed font-medium">
                        Perubahan pada konten akan secara otomatis memperbarui waktu pembaruan terakhir di sistem.
                    </p>
                </div>
            </div>

            <div class="md:col-span-2 space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Isi Postingan</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Konten Lengkap</label>
                    <textarea name="content" rows="15" required placeholder="Tuliskan isi diskusi secara detail..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all resize-none"><?= $data['forum']['content']; ?></textarea>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <a href="<?= BASEURL; ?>/forum" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                Batalkan
            </a>
            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/10 flex items-center gap-3">
                <i data-lucide="save" class="w-5 h-5 text-amber-500"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>