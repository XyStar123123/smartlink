<div class="max-w-3xl mx-auto px-6 py-12">
    <a href="<?= BASEURL; ?>/forum" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition mb-8 font-bold text-sm group">
        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
        Kembali ke Forum
    </a>

    <div class="bg-white rounded-[40px] shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 p-8 md:p-10 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-2xl md:text-3xl font-black tracking-tight">Buat Postingan Baru</h1>
                <p class="text-slate-400 mt-2 text-sm md:text-base">Bagikan pemikiran, lowongan kerja, atau pertanyaan ke komunitas alumni.</p>
            </div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
        </div>

        <form action="<?= BASEURL; ?>/forum/store" method="POST" class="p-8 md:p-10 space-y-8">
            
            <div class="space-y-2">
                <label for="title" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Judul Diskusi</label>
                <input type="text" name="title" id="title" required
                       placeholder="Contoh: Info Lowongan Frontend Developer di Jakarta"
                       class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-medium">
            </div>

            <div class="space-y-2">
                <label for="category_id" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Kategori</label>
                <div class="relative">
                    <select name="category_id" id="category_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none appearance-none font-medium cursor-pointer text-slate-700">
                        <option value="" disabled selected>Pilih kategori diskusi...</option>
                        <?php foreach($data['categories'] as $cat) : ?>
                            <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label for="content" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Isi Postingan</label>
                <textarea name="content" id="content" rows="8" required
                          placeholder="Tuliskan detail diskusi atau informasi di sini..."
                          class="w-full bg-slate-50 border border-slate-200 rounded-3xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-medium resize-none"></textarea>
            </div>

            <div class="pt-4 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-amber-200 transition-all flex items-center justify-center gap-2 tracking-wide">
                    <i data-lucide="send" class="w-5 h-5"></i>
                    TERBITKAN POSTINGAN
                </button>
                <a href="<?= BASEURL; ?>/forum" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-4 px-8 rounded-2xl transition-all text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>