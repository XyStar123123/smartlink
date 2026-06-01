<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <a href="<?= BASEURL; ?>/education" class="group inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-all font-bold text-sm mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Daftar
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Pendidikan</h1>
        <p class="text-slate-500 font-medium">Mengelola data akademik: <span class="text-slate-900"><?= $data['alumni']['name']; ?></span></p>
    </div>
    <button onclick="openModal('add')" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Tambah Riwayat
    </button>
</div>

<div class="grid grid-cols-1 gap-6">
    <?php if(!empty($data['educations'])) : ?>
        <?php foreach($data['educations'] as $edu) : ?>
        <div class="bg-white rounded-[32px] border border-slate-200 p-8 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
            
            <div class="flex flex-col md:flex-row md:items-start gap-6 relative">
                <div class="w-16 h-16 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-600 shrink-0">
                    <i data-lucide="graduation-cap" class="w-8 h-8"></i>
                </div>

                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <div>
                            <h3 class="text-xl font-black text-slate-900 mb-1"><?= $edu['instance']; ?></h3>
                            <p class="text-amber-600 font-bold text-sm uppercase tracking-wider"><?= $edu['degree']; ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick='openEditModal(<?= json_encode($edu); ?>)' 
                                    class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <form action="<?= BASEURL; ?>/education/delete" method="POST" onsubmit="return confirm('Hapus riwayat pendidikan ini?')">
                                <input type="hidden" name="id" value="<?= $edu['id']; ?>">
                                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                                <button type="submit" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                                <i data-lucide="calendar" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Tahun Lulus</p>
                                <p class="text-sm font-bold text-slate-700"><?= $edu['graduate_year']; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                                <i data-lucide="award" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Skor / IPK</p>
                                <p class="text-sm font-bold text-slate-700"><?= $edu['graduate_score']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <?php endif; ?>
</div>

<div id="eduModal" class="fixed inset-0 z-[99] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-[40px] w-full max-w-lg shadow-2xl overflow-hidden relative">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                <h3 id="modalTitle" class="text-xl font-black text-slate-900">Tambah Riwayat</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600"><i data-lucide="x"></i></button>
            </div>
            <form id="eduForm" action="<?= BASEURL; ?>/education/store" method="POST" class="p-8 space-y-5">
                <input type="hidden" name="id" id="eduId">
                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Nama Instansi / Kampus</label>
                    <input type="text" name="instance" id="instance" required placeholder="Contoh: Universitas Gadjah Mada" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-bold">
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Gelar / Jenjang</label>
                    <input type="text" name="degree" id="degree" required placeholder="Contoh: S1 Teknik Informatika" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-bold">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Tahun Lulus</label>
                        <input type="number" name="graduate_year" id="graduate_year" required placeholder="2023" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-bold">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">IPK / Skor</label>
                        <input type="text" name="graduate_score" id="graduate_score" required placeholder="3.85" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-bold">
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('eduModal');
const form = document.getElementById('eduForm');

function openModal(mode) {
    modal.classList.remove('hidden');
    if(mode === 'add') {
        document.getElementById('modalTitle').innerText = 'Tambah Riwayat';
        form.setAttribute('action', '<?= BASEURL; ?>/education/store');
        form.reset();
        document.getElementById('eduId').value = '';
    }
}

function openEditModal(data) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Edit Riwayat';
    form.setAttribute('action', '<?= BASEURL; ?>/education/update');
    
    // Fill data
    document.getElementById('eduId').value = data.id;
    document.getElementById('instance').value = data.instance;
    document.getElementById('degree').value = data.degree;
    document.getElementById('graduate_year').value = data.graduate_year;
    document.getElementById('graduate_score').value = data.graduate_score;
}

function closeModal() {
    modal.classList.add('hidden');
}

function confirmDelete(url) {
    if(confirm('Hapus riwayat pendidikan ini?')) window.location.href = url;
}
</script>