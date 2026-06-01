<div class="mb-10">
    <a href="<?= BASEURL; ?>/job" class="flex items-center gap-2 text-slate-400 hover:text-slate-900 transition-all font-bold text-sm mb-4">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Peta Kerja
    </a>
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Lowongan</h1>
    <p class="text-slate-500 font-medium">Perbarui informasi lowongan kerja untuk posisi <span class="text-amber-600 font-bold"><?= $data['job']['name']; ?></span>.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <form action="<?= BASEURL; ?>/job/update" method="POST" class="p-10">
        <input type="hidden" name="id" value="<?= $data['job']['id']; ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Detail Pekerjaan</h3>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Posisi / Nama Pekerjaan</label>
                    <input type="text" name="name" required value="<?= $data['job']['name']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Perusahaan</label>
                    <select name="company_id" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all appearance-none">
                        <option value="">Pilih Perusahaan Mitra</option>
                        <?php foreach($data['companies'] as $company) : ?>
                            <option value="<?= $company['id']; ?>" <?= ($company['id'] == $data['job']['company_id']) ? 'selected' : ''; ?>>
                                <?= $company['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Tipe Kontrak</label>
                        <select name="type" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all appearance-none">
                            <?php $types = ['Full-time', 'Part-time', 'Contract', 'Internship']; ?>
                            <?php foreach($types as $type) : ?>
                                <option value="<?= $type; ?>" <?= ($data['job']['type'] == $type) ? 'selected' : ''; ?>>
                                    <?= $type; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Lokasi</label>
                        <input type="text" name="location" required value="<?= $data['job']['location']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] text-amber-600 mb-8">Kompensasi & Kontak</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Gaji Minimal (Rp)</label>
                        <input type="number" name="salary_start_range" required value="<?= $data['job']['salary_start_range']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Gaji Maksimal (Rp)</label>
                        <input type="number" name="salary_end_range" required value="<?= $data['job']['salary_end_range']; ?>"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Kontak Utama (Email/WA)</label>
                    <input type="text" name="main_contact" required value="<?= $data['job']['main_contact']; ?>"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Deskripsi Pekerjaan</label>
                    <textarea name="description" rows="4"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-slate-900 focus:outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all resize-none"><?= $data['job']['description']; ?></textarea>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-10 border-t border-slate-100 flex items-center justify-end gap-4">
            <a href="<?= BASEURL; ?>/job" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all text-center">
                Batal
            </a>
            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/10 flex items-center gap-3">
                <i data-lucide="refresh-cw" class="w-5 h-5 text-amber-500"></i>
                Perbarui Lowongan
            </button>
        </div>

    </form>
</div>