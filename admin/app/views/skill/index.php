<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Skill</h1>
        <p class="text-slate-500 font-medium">Total: <span class="text-slate-900 font-bold"><?= count($data['skills']); ?> Skill</span></p>
    </div>
    
    <button onclick="openModal('add')" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">
        <i data-lucide="plus" class="w-5 h-5"></i> Tambah Skill
    </button>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/50 border-b border-slate-100">
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nama Skill</th>
                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            <?php foreach($data['skills'] as $skill) : ?>
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-8 py-5 font-bold text-slate-700"><?= $skill['name']; ?></td>
                <td class="px-8 py-5 flex justify-center gap-2">
                    <button onclick='openEditModal(<?= json_encode($skill); ?>)' class="p-2.5 rounded-xl border border-slate-200 text-slate-400 hover:text-amber-500 hover:bg-amber-50 transition-all">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>
                    <a href="<?= BASEURL; ?>/skill/delete/<?= $skill['id']; ?>" onclick="return confirm('Hapus Skill ini?')" class="p-2.5 rounded-xl border border-slate-200 text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="skillModal" class="fixed inset-0 z-[99] hidden">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] w-full max-w-md shadow-2xl relative overflow-hidden">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 id="modalTitle" class="text-xl font-black text-slate-900">Tambah Skill</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:bg-slate-100 p-2 rounded-full"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form id="skillForm" action="<?= BASEURL; ?>/skill/store" method="POST" class="p-8">
                <input type="hidden" name="id" id="skillId">
                <div class="mb-6">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block ml-1">Nama Skill</label>
                    <input type="text" name="name" id="name" required placeholder="Contoh: Rekayasa Perangkat Lunak"
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 font-bold outline-none focus:border-slate-900 transition-all">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 font-bold text-slate-400 text-sm">Batal</button>
                    <button type="submit" class="flex-1 bg-slate-900 text-white py-4 rounded-2xl font-black hover:bg-slate-800 transition-all text-sm shadow-xl shadow-slate-900/10">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('skillModal');
const form = document.getElementById('skillForm');

function openModal(mode) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Tambah Skill';
    form.setAttribute('action', '<?= BASEURL; ?>/skill/store');
    form.reset();
}

function openEditModal(data) {
    modal.classList.remove('hidden');
    document.getElementById('modalTitle').innerText = 'Edit Skill';
    form.setAttribute('action', '<?= BASEURL; ?>/skill/update');
    document.getElementById('skillId').value = data.id;
    document.getElementById('name').value = data.name;
}

function closeModal() { modal.classList.add('hidden'); }
</script>