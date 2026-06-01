<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <a href="<?= BASEURL; ?>/experience" class="group inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-all font-bold text-sm mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Daftar
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Pekerjaan</h1>
        <p class="text-slate-500 font-medium">Mengelola profil profesional: <span class="text-slate-900"><?= $data['alumni']['name']; ?></span></p>
    </div>
    <button onclick="openModal('add')" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Tambah Karir
    </button>
</div>

<div class="grid grid-cols-1 gap-6">
    <?php if(!empty($data['experiences'])) : ?>
        <?php foreach($data['experiences'] as $exp) : ?>
        <div class="bg-white rounded-[32px] border border-slate-200 p-8 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
            
            <div class="flex flex-col md:flex-row md:items-start gap-6 relative">
                <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-600 shrink-0">
                    <i data-lucide="briefcase" class="w-8 h-8"></i>
                </div>

                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <h3 class="text-xl font-black text-slate-900 mb-1"><?= $exp['role']; ?></h3>
                            <p class="text-blue-600 font-bold text-sm uppercase tracking-wider"><?= $exp['company']; ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick='openEditModal(<?= json_encode($exp); ?>)' 
                                    class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <form action="<?= BASEURL; ?>/experience/delete" method="POST" onsubmit="return confirm('Hapus riwayat pekerjaan ini?')">
                                <input type="hidden" name="id" value="<?= $exp['id']; ?>">
                                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                                <button type="submit" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium"><?= $exp['description']; ?></p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                                <i data-lucide="calendar" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Periode</p>
                                <p class="text-sm font-bold text-slate-700"><?= $exp['start_year']; ?> — <?= $exp['end_year'] ?? 'Sekarang'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="bg-white rounded-[32px] border border-dashed border-slate-300 p-20 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center text-slate-300 mx-auto mb-6">
                <i data-lucide="briefcase" class="w-10 h-10"></i>
            </div>
            <h3 class="text-lg font-black text-slate-900 mb-2">Belum ada riwayat karir</h3>
            <p class="text-slate-500 max-w-xs mx-auto text-sm font-medium leading-relaxed">Alumni ini belum mencantumkan pengalaman kerja mereka.</p>
        </div>
    <?php endif; ?>
</div>

<div id="expModal" class="fixed inset-0 z-[99] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
        <div class="bg-white rounded-[40px] w-full max-w-lg shadow-2xl overflow-hidden relative pointer-events-auto">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                <h3 id="modalTitle" class="text-xl font-black text-slate-900">Tambah Karir</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600"><i data-lucide="x"></i></button>
            </div>
            <form id="expForm" action="<?= BASEURL; ?>/experience/store" method="POST" class="p-8 space-y-5">
                <input type="hidden" name="id" id="expId">
                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Posisi / Role</label>
                    <input type="text" name="role" id="role" required placeholder="Contoh: Senior Developer" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-bold">
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Nama Perusahaan</label>
                    <input type="text" name="company" id="company" required placeholder="Contoh: Google Inc." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-bold">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Tahun Mulai</label>
                        <input type="number" name="start_year" id="start_year" required placeholder="2020" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-bold">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Tahun Selesai</label>
                        <input type="number" name="end_year" id="end_year" placeholder="2024 (kosongkan jika masih aktif)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-bold">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Deskripsi Pekerjaan</label>
                    <textarea name="description" id="description" rows="3" placeholder="Jelaskan tanggung jawab Anda..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-bold resize-none"></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">Simpan Karir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('expModal');
const form = document.getElementById('expForm');

function openModal(mode) {
    modal.classList.remove('hidden');
    if(mode === 'add') {
        document.getElementById('modalTitle').innerText = 'Tambah Karir';
        form.setAttribute('action', '<?= BASEURL; ?>/experience/store');
        form.reset();
        document.getElementById('expId').value = '';
    }
}

function openEditModal(data) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Edit Karir';
    form.setAttribute('action', '<?= BASEURL; ?>/experience/update');
    
    document.getElementById('expId').value = data.id;
    document.getElementById('role').value = data.role;
    document.getElementById('company').value = data.company;
    document.getElementById('start_year').value = data.start_year;
    document.getElementById('end_year').value = data.end_year;
    document.getElementById('description').value = data.description;
}

function closeModal() {
    modal.classList.add('hidden');
}
</script>