<div id="modalAlumni" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalAlumni')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-lg p-8">
            <h3 class="text-2xl font-black mb-6 text-slate-900">Edit Profil Dasar</h3>
            <form action="<?= BASEURL; ?>/profile/update" method="POST" class="space-y-4">
                <input type="text" name="name" value="<?= $data['alumni']['name']; ?>" placeholder="Nama Lengkap" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                <input type="text" name="job_role" value="<?= $data['alumni']['job_role']; ?>" placeholder="Pekerjaan" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                <textarea name="description" placeholder="Tentang Saya" rows="4" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition resize-none"><?= $data['alumni']['description']; ?></textarea>
                <button type="submit" class="w-full py-4 bg-amber-500 text-white rounded-2xl font-black uppercase tracking-widest shadow-lg shadow-amber-200">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

<div id="modalSkill" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalSkill')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-md p-8">
            <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <i data-lucide="zap" class="w-8 h-8"></i>
            </div>
            <h3 class="text-2xl font-black mb-2 text-slate-900 text-center">Update Keahlian</h3>
            <p class="text-slate-500 text-sm mb-6 text-center">Pilih skill yang kamu kuasai (Gunakan ID dari sistem).</p>
            
            <form action="<?= BASEURL; ?>/profile/addSkill" method="POST" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Pilih Skill</label>
                    <select name="skill_id" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition appearance-none">
                        <option value="" disabled selected>Pilih Keahlian...</option>
                        <?php foreach($data['all_skills'] as $s) : ?>
                            <option value="<?= $s['id']; ?>"><?= $s['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber-500 transition">Tambahkan Skill</button>
            </form>
        </div>
    </div>
</div>

<div id="modalContact" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalContact')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-lg p-8">
            <h3 class="text-2xl font-black mb-6 text-slate-900">Tambah Media Sosial</h3>
            <form action="<?= BASEURL; ?>/profile/addContact" method="POST" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Platform</label>
                        <select name="type" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                            <option value="LinkedIn">LinkedIn</option>
                            <option value="Instagram">Instagram</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Facebook">Facebook</option>
                            <option value="X">X (Twitter)</option>
                            <option value="YouTube">YouTube</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Nama Tampilan</label>
                        <input type="text" name="name" placeholder="Username/Nama" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">URL Link</label>
                    <input type="url" name="link" placeholder="https://..." required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
                <button type="submit" class="w-full py-4 bg-amber-500 text-white rounded-2xl font-black uppercase tracking-widest shadow-lg shadow-amber-200">Simpan Kontak</button>
            </form>
        </div>
    </div>
</div>

<div id="modalExperience" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalExperience')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-lg p-8">
            <h3 class="text-2xl font-black mb-6 text-slate-900">Tambah Pengalaman Kerja</h3>
            <form action="<?= BASEURL; ?>/profile/addExperience" method="POST" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Posisi / Role</label>
                    <input type="text" name="role" placeholder="Contoh: Software Engineer" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Nama Perusahaan</label>
                    <input type="text" name="company" placeholder="Contoh: PT. Maju Jaya" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Tahun Mulai</label>
                        <input type="number" name="start_year" placeholder="2021" required 
                               class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Tahun Selesai</label>
                        <input type="number" name="end_year" placeholder="2024 (Kosongkan jika aktif)" 
                               class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Deskripsi Pekerjaan</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan tanggung jawab kamu..." 
                              class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition resize-none"></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber-500 transition shadow-lg">
                    Simpan Pengalaman
                </button>
            </form>
        </div>
    </div>
</div>

<div id="modalPrestation" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalPrestation')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-lg p-8">
            <h3 class="text-2xl font-black mb-6 text-slate-900">Tambah Prestasi</h3>
            <form action="<?= BASEURL; ?>/profile/addPrestation" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Nama Penghargaan/Lomba</label>
                    <input type="text" name="name" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Penyelenggara / Instansi</label>
                    <input type="text" name="instance" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Tahun</label>
                        <input type="number" name="start_year" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 ml-1">Upload Sertifikat (Opsional)</label>
                        <input type="file" name="certificate_img" accept="image/*" 
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-400 ml-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-amber-500 transition resize-none"></textarea>
                </div>

                <button type="submit" class="w-full py-4 bg-amber-500 text-white rounded-2xl font-black uppercase tracking-widest shadow-lg shadow-amber-200">
                    Tambah Prestasi
                </button>
            </form>
        </div>
    </div>
</div>

<div id="modalEducations" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('modalEducation')"></div>
        <div class="relative bg-white rounded-[40px] shadow-2xl w-full max-w-lg p-8">
            <h3 class="text-2xl font-black mb-6 text-slate-900">Tambah Pendidikan</h3>
            <form action="<?= BASEURL; ?>/profile/addEducation" method="POST" class="space-y-4">
                <input type="text" name="instance" placeholder="Nama Sekolah/Universitas" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none">
                <input type="text" name="degree" placeholder="Gelar/Jenjang (Contoh: S1 Teknik Informatika)" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none">
                <div class="grid grid-cols-2 gap-4">
                    <input type="number" name="graduate_year" placeholder="Tahun Lulus" required class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none">
                    <input type="text" name="graduate_score" placeholder="IPK/Nilai Akhir" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none">
                </div>
                <button type="submit" class="w-full py-4 bg-amber-500 text-white rounded-2xl font-black uppercase shadow-lg">Simpan Pendidikan</button>
            </form>
        </div>
    </div>
</div>