<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Pengaturan Profil</h1>
            <p class="text-slate-500 mt-1">Perbarui informasi publik dan detail profesional Anda.</p>
        </div>
        <a href="<?= BASEURL; ?>/profile" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
        </a>
    </div>

    <form action="<?= BASEURL; ?>/profile/update" method="POST" class="space-y-6">
        <div class="bg-white rounded-[40px] border border-slate-200 p-8 md:p-10 shadow-sm space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= $data['alumni']['name']; ?>" required
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-400 ml-1 flex items-center gap-2">
                        Nomor Induk (NI)
                        <i data-lucide="lock" class="w-3 h-3"></i> 
                        <span class="text-[10px] uppercase tracking-tighter text-slate-400 font-normal">(Data Paten)</span>
                    </label>
                    <div class="w-full px-5 py-4 rounded-2xl bg-slate-100 border border-slate-200 text-slate-400 font-bold cursor-not-allowed">
                        <?= $data['alumni']['nomor_induk']; ?>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Tahun Lulus</label>
                    <input type="number" name="graduated_year" value="<?= $data['alumni']['graduated_year']; ?>" required
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Lokasi Saat Ini</label>
                    <input type="text" name="location" value="<?= $data['alumni']['location']; ?>" placeholder="Contoh: Jakarta, Indonesia"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Pekerjaan / Peran</label>
                    <input type="text" name="job_role" value="<?= $data['alumni']['job_role']; ?>" placeholder="Contoh: Software Engineer"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Perusahaan / Instansi</label>
                    <input type="text" name="job_company" value="<?= $data['alumni']['job_company']; ?>" placeholder="Contoh: Google"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Tentang Saya</label>
                <textarea name="description" rows="5" 
                          class="w-full px-5 py-4 rounded-3xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition resize-none"><?= $data['alumni']['description']; ?></textarea>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-grow py-5 bg-amber-500 text-white rounded-[24px] font-black hover:bg-amber-600 transition shadow-lg shadow-amber-200 uppercase tracking-widest">
                Simpan Perubahan
            </button>
            <a href="<?= BASEURL; ?>/profile" class="px-10 py-5 bg-slate-100 text-slate-500 rounded-[24px] font-bold hover:bg-slate-200 transition uppercase tracking-widest text-center">
                Batal
            </a>
        </div>
    </form>
</div>