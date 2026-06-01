<div class="mb-10">
    <a href="<?= BASEURL; ?>/forumcategory" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Tambah Kategori</h1>
    <p class="text-slate-500 font-medium">Buat label baru untuk mengelompokkan diskusi alumni.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/forumcategory/store" method="POST" class="p-10">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-blue-600 mb-8">Identitas Kategori</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Contoh: Lowongan Kerja"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Icon (Nama Lucide)</label>
                    <input type="text" name="icon" required placeholder="Contoh: briefcase, message-square"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-mono">
                    <p class="text-[10px] text-slate-400 mt-2 italic ml-1 font-medium italic">Lihat daftar icon di lucide.dev</p>
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-blue-600 mb-8">Visualisasi</h3>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Warna Tema</label>
                    <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4">
                        <input type="color" name="color" value="#6366f1"
                            class="w-12 h-12 rounded-xl border-none cursor-pointer bg-transparent">
                        <p class="text-sm font-bold text-slate-500 uppercase">Pilih Warna Background Icon</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <button type="reset" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                Reset Form
            </button>
            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/10 flex items-center gap-3">
                <i data-lucide="save" class="w-5 h-5 text-blue-400"></i>
                Simpan Kategori
            </button>
        </div>

    </form>
</div>