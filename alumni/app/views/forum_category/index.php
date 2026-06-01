<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Kategori Forum</h1>
        <p class="text-slate-500 font-medium">Mengelola label diskusi untuk komunitas alumni.</p>
    </div>
    <button onclick="openModal('add')" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Visual</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nama Kategori</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Kode Warna</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['categories'] as $cat) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-sm" style="background-color: <?= $cat['color']; ?>">
                            <i data-lucide="<?= $cat['icon']; ?>" class="w-6 h-6"></i>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <p class="font-black text-slate-900"><?= $cat['name']; ?></p>
                    </td>
                    <td class="px-6 py-5">
                        <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-md"><?= strtoupper($cat['color']); ?></span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-center gap-2">
                            <button onclick='openEditModal(<?= json_encode($cat); ?>)' 
                                    class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <form action="<?= BASEURL; ?>/forumcategory/delete" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                <input type="hidden" name="id" value="<?= $cat['id']; ?>">
                                <button type="submit" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="catModal" class="fixed inset-0 z-[99] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-[40px] w-full max-w-md shadow-2xl overflow-hidden relative">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                <h3 id="modalTitle" class="text-xl font-black text-slate-900">Tambah Kategori</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600"><i data-lucide="x"></i></button>
            </div>
            <form id="catForm" action="<?= BASEURL; ?>/forumcategory/store" method="POST" class="p-8 space-y-5">
                <input type="hidden" name="id" id="catId">
                
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Nama Kategori</label>
                    <input type="text" name="name" id="name" required placeholder="Contoh: Lowongan Kerja" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-slate-900/5 focus:border-slate-900 transition-all outline-none font-bold">
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Icon (Lucide Name)</label>
                    <input type="text" name="icon" id="icon" required placeholder="Contoh: briefcase, message-square" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-slate-900/5 focus:border-slate-900 transition-all outline-none font-bold">
                    <p class="text-[10px] text-slate-400 mt-2 italic font-medium">Lihat daftar icon di lucide.dev</p>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Warna Tema</label>
                    <div class="flex gap-4 items-center">
                        <input type="color" name="color" id="color" class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 p-1 cursor-pointer">
                        <p class="text-xs text-slate-500 font-bold">Pilih warna untuk background icon</p>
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
const modal = document.getElementById('catModal');
const form = document.getElementById('catForm');

function openModal(mode) {
    modal.classList.remove('hidden');
    if(mode === 'add') {
        document.getElementById('modalTitle').innerText = 'Tambah Kategori';
        form.setAttribute('action', '<?= BASEURL; ?>/forumcategory/store');
        form.reset();
        document.getElementById('catId').value = '';
    }
}

function openEditModal(data) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Edit Kategori';
    form.setAttribute('action', '<?= BASEURL; ?>/forumcategory/update');
    
    // Isi data ke input
    document.getElementById('catId').value = data.id;
    document.getElementById('name').value = data.name;
    document.getElementById('icon').value = data.icon;
    document.getElementById('color').value = data.color;
}

function closeModal() {
    modal.classList.add('hidden');
}
</script>