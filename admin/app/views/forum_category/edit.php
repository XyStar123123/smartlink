<div class="mb-10">
    <a href="<?= BASEURL; ?>/forumcategory" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Kategori</h1>
    <p class="text-slate-500 font-medium">Perbarui informasi label kategori <span class="text-slate-900">"<?= $data['category']['name']; ?>"</span></p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/forumcategory/update" method="POST" class="p-10">
        <input type="hidden" name="id" value="<?= $data['category']['id']; ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Identitas Kategori</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Kategori</label>
                    <input type="text" name="name" required value="<?= $data['category']['name']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Icon (Nama Lucide)</label>
                    <input type="text" name="icon" required value="<?= $data['category']['icon']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all font-mono">
                    <p class="text-[10px] text-slate-400 mt-2 italic ml-1 font-medium">Ganti icon jika perlu (contoh: briefcase, message-circle)</p>
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Visualisasi</h3>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Warna Tema</label>
                    <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4">
                        <input type="color" name="color" value="<?= $data['category']['color']; ?>"
                            class="w-12 h-12 rounded-xl border-none cursor-pointer bg-transparent">
                        <div>
                            <p class="text-sm font-bold text-slate-900 uppercase"><?= $data['category']['color']; ?></p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Warna Saat Ini</p>
                        </div>
                    </div>
                </div>
                
                <div class="pt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-4 ml-1">Preview Tampilan</label>
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white shadow-lg" style="background-color: <?= $data['category']['color']; ?>">
                        <i data-lucide="<?= $data['category']['icon']; ?>" class="w-8 h-8"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <a href="<?= BASEURL; ?>/forumcategory" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                Batal
            </a>
            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/10 flex items-center gap-3">
                <i data-lucide="refresh-cw" class="w-5 h-5 text-amber-500"></i>
                Perbarui Kategori
            </button>
        </div>

    </form>
</div>