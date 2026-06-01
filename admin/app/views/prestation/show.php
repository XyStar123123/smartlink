<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <a href="<?= BASEURL; ?>/prestation" class="group inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-all font-bold text-sm mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Daftar
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Prestasi</h1>
        <p class="text-slate-500 font-medium">Mengelola pencapaian: <span class="text-slate-900"><?= $data['alumni']['name']; ?></span></p>
    </div>
    <button onclick="openModal('add')" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
        <i data-lucide="plus" class="w-5 h-5"></i> Tambah Prestasi
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php if(!empty($data['prestations'])) : ?>
        <?php foreach($data['prestations'] as $pres) : ?>
        <div class="bg-white rounded-[32px] border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all group relative overflow-hidden">
            <div class="flex gap-6">
                <div class="w-24 h-32 rounded-2xl bg-slate-100 shrink-0 overflow-hidden border border-slate-100">
                    <img src="<?= ASSETS_URL; ?>/img/prestations/<?= $pres['certificate_img'] ?? 'default.jpg'; ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                         alt="Sertifikat">
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-rose-500 bg-rose-50 px-2 py-1 rounded-md mb-2 inline-block">
                                <?= $pres['start_year']; ?>
                            </span>
                            <h3 class="text-lg font-black text-slate-900 truncate"><?= Str::shorten($pres['name'], 15); ?></h3>
                            <p class="text-sm font-bold text-slate-500"><?= $pres['instance']; ?></p>
                        </div>
                        
                        <div class="flex gap-1">
                            <button onclick='openEditModal(<?= json_encode($pres); ?>)' class="p-2 rounded-xl text-slate-400 hover:text-amber-500 hover:bg-amber-50 transition-all">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <form action="<?= BASEURL; ?>/prestation/delete" method="POST" onsubmit="return confirm('Hapus?')">
                                <input type="hidden" name="id" value="<?= $pres['id']; ?>">
                                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                                <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 line-clamp-2 mt-2 leading-relaxed italic">
                        "<?= $pres['description']; ?>"
                    </p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="md:col-span-2 py-20 text-center border-2 border-dashed border-slate-100 rounded-[40px]">
            <i data-lucide="award" class="w-12 h-12 text-slate-200 mx-auto mb-4"></i>
            <p class="text-slate-400 font-bold">Belum ada data prestasi tercatat.</p>
        </div>
    <?php endif; ?>
</div>

<div id="presModal" class="fixed inset-0 z-[99] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
        <div class="bg-white rounded-[40px] w-full max-w-lg shadow-2xl overflow-hidden pointer-events-auto relative">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 id="modalTitle" class="text-xl font-black text-slate-900">Tambah Prestasi</h3>
                <button onclick="closeModal()" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 transition-all"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <form id="presForm" action="<?= BASEURL; ?>/prestation/store" method="POST" enctype="multipart/form-data" class="p-8 space-y-4">
                <input type="hidden" name="id" id="presId">
                <input type="hidden" name="alumni_id" value="<?= $data['alumni']['id']; ?>">
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Nama Prestasi</label>
                        <input type="text" name="name" id="name" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 font-bold outline-none focus:border-rose-500 transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Penyelenggara</label>
                        <input type="text" name="instance" id="instance" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 font-bold outline-none focus:border-rose-500 transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Tahun</label>
                        <input type="number" name="start_year" id="start_year" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 font-bold outline-none focus:border-rose-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Foto / Sertifikat</label>
                    <div class="relative group">
                        <input type="file" name="certificate_img" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-4 flex items-center justify-center gap-3 text-slate-400 group-hover:border-rose-300 group-hover:text-rose-500 transition-all">
                            <i data-lucide="image-plus" class="w-5 h-5"></i>
                            <span class="text-xs font-bold">Pilih Gambar Prestasi</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 font-bold outline-none focus:border-rose-500 transition-all resize-none"></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition-all text-sm">Batal</button>
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-slate-800 transition-all text-sm shadow-xl shadow-slate-900/10">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('presModal');
const form = document.getElementById('presForm');

function openModal(mode) {
    modal.classList.remove('hidden');
    if(mode === 'add') {
        document.getElementById('modalTitle').innerText = 'Tambah Prestasi';
        form.setAttribute('action', '<?= BASEURL; ?>/prestation/store');
        form.reset();
        document.getElementById('presId').value = '';
    }
}

function openEditModal(data) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Edit Prestasi';
    form.setAttribute('action', '<?= BASEURL; ?>/prestation/update');
    
    document.getElementById('presId').value = data.id;
    document.getElementById('name').value = data.name;
    document.getElementById('instance').value = data.instance;
    document.getElementById('start_year').value = data.start_year;
    document.getElementById('description').value = data.description;
    
    lucide.createIcons();
}

function closeModal() { modal.classList.add('hidden'); }
</script>