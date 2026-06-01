<div class="mb-10">
    <a href="<?= BASEURL; ?>/alumni" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Tambah Alumni</h1>
    <p class="text-slate-500 font-medium">Lengkapi informasi biodata alumni di bawah ini.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/alumni/store" method="POST" class="p-10">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Informasi Dasar</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: John Doe"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nomor Induk / NIK</label>
                    <input type="text" name="nomor_induk" required placeholder="Contoh: 20210001"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all font-mono">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Jurusan</label>
                        <select name="major_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all appearance-none">
                            <option value="">Pilih Jurusan</option>
                            <?php foreach($data['majors'] as $major) : ?>
                                <option value="<?= $major['id']; ?>"><?= $major['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Tahun Lulus</label>
                        <input type="number" name="graduated_year" required placeholder="2023"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Informasi Karir (Opsional)</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Pekerjaan</label>
                        <input type="text" name="job_role" placeholder="Software Engineer"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Perusahaan</label>
                        <input type="text" name="job_company" placeholder="Google Inc"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Lokasi</label>
                    <input type="text" name="location" placeholder="Jakarta, Indonesia"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Deskripsi / Bio Singkat</label>
                    <textarea name="description" rows="4" placeholder="Ceritakan singkat tentang alumni ini..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all resize-none"></textarea>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <button type="reset" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                Reset Form
            </button>
            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/10 flex items-center gap-3">
                <i data-lucide="save" class="w-5 h-5 text-amber-500"></i>
                Simpan Data Alumni
            </button>
        </div>

    </form>
</div>