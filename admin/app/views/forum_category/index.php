<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Kategori Forum</h1>
        <p class="text-slate-500 font-medium">Mengelola label diskusi untuk komunitas alumni.</p>
    </div>
    <a href="<?= BASEURL; ?>/forumcategory/create" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-200">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Tambah Kategori
    </a>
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
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-sm" style="background-color: <?= $cat['color'] ?>;">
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
                            <a href="<?= BASEURL; ?>/forumcategory/edit/<?= $cat['id']; ?>" 
                               class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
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