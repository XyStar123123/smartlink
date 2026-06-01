<div class="mb-10">
    <a href="<?= BASEURL; ?>/alumni" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Alumni</h1>
    <p class="text-slate-500 font-medium">Perbarui informasi biodata alumni: <span class="text-slate-900 font-bold"><?= $data['alumni']['name']; ?></span></p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/alumni/update" method="POST" class="p-10">
        <input type="hidden" name="id" value="<?= $data['alumni']['id']; ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Informasi Dasar</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required value="<?= $data['alumni']['name']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nomor Induk / NIK</label>
                    <input type="text" name="nomor_induk" required value="<?= $data['alumni']['nomor_induk']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all font-mono">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Jurusan</label>
                        <select name="major_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all appearance-none">
                            <?php foreach($data['majors'] as $major) : ?>
                                <option value="<?= $major['id']; ?>" <?= ($major['id'] == $data['alumni']['major_id']) ? 'selected' : ''; ?>>
                                    <?= $major['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Tahun Lulus</label>
                        <input type="number" name="graduated_year" required value="<?= $data['alumni']['graduated_year']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Informasi Karir (Opsional)</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Pekerjaan</label>
                        <input type="text" name="job_role" value="<?= $data['alumni']['job_role']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Perusahaan</label>
                        <input type="text" name="job_company" value="<?= $data['alumni']['job_company']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Lokasi</label>
                    <input type="text" name="location" value="<?= $data['alumni']['location']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Deskripsi / Bio Singkat</label>
                    <textarea name="description" rows="4"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all resize-none"><?= $data['alumni']['description']; ?></textarea>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <a href="<?= BASEURL; ?>/alumni" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">
                Batalkan
            </a>
            <button type="submit" class="bg-amber-500 text-slate-900 px-10 py-4 rounded-2xl font-black hover:bg-amber-400 transition-all shadow-xl shadow-amber-500/10 flex items-center gap-3">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                Update Data Alumni
            </button>
        </div>

    </form>
</div>