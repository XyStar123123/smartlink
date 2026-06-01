<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Peta Kerja</h1>
        <p class="text-slate-500 font-medium">Total lowongan: <span class="text-slate-900 font-bold"><?= count($data['job']); ?> Posisi</span></p>
    </div>
    
    <div class="flex items-center gap-3">
        <form action="<?= BASEURL; ?>/job" method="POST" class="relative">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="keyword" placeholder="Cari posisi atau perusahaan..." 
                value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : ''; ?>"
                class="bg-white border border-slate-200 rounded-2xl pl-12 pr-6 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all w-full md:w-64 shadow-sm">
        </form>
        
        <a href="<?= BASEURL; ?>/job/create" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span class="hidden md:inline">Tambah Lowongan</span>
        </a>
    </div>
</div>

<?php if(isset($_POST['keyword']) && $_POST['keyword'] != '') : ?>
<div class="mb-6 flex items-center justify-between bg-amber-50 border border-amber-100 px-6 py-3 rounded-2xl animate-in fade-in slide-in-from-top-4 duration-300">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-amber-500/10 rounded-lg flex items-center justify-center text-amber-600">
            <i data-lucide="filter" class="w-4 h-4"></i>
        </div>
        <p class="text-sm text-amber-800 font-medium">
            Menampilkan hasil pencarian untuk: <span class="font-black italic">"<?= $_POST['keyword']; ?>"</span>
        </p>
    </div>
    <a href="<?= BASEURL; ?>/job" class="text-xs font-black uppercase tracking-widest text-amber-600 hover:text-amber-800 bg-white px-4 py-2 rounded-xl border border-amber-200 shadow-sm transition-all hover:bg-amber-100">
        Bersihkan
    </a>
</div>
<?php endif; ?>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Posisi & Perusahaan</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Tipe / Lokasi</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Estimasi Gaji</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Kontak Utama</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['job'] as $job) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-slate-900 rounded-xl flex items-center justify-center text-white shadow-inner">
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-black text-slate-900 leading-tight"><?= $job['name']; ?></p>
                                <p class="text-xs text-amber-600 font-bold mt-1 uppercase tracking-tight"><?= $job['company_name']; ?></p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <span class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                            <?= $job['type']; ?>
                        </span>
                        <p class="text-xs text-slate-400 font-medium"><?= $job['location']; ?></p>
                    </td>

                    <td class="px-6 py-5">
                        <p class="text-sm font-bold text-slate-700">Rp <?= number_format($job['salary_start_range'], 0, ',', '.'); ?></p>
                        <p class="text-[10px] text-slate-400 font-medium italic">Sampai Rp <?= number_format($job['salary_end_range'], 0, ',', '.'); ?></p>
                    </td>

                    <td class="px-6 py-5 text-sm font-mono font-bold text-slate-600">
                        <?= $job['main_contact']; ?>
                    </td>

                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?= BASEURL; ?>/job/edit/<?= $job['id']; ?>" 
                               class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <button onclick="confirmDelete('<?= BASEURL; ?>/job/delete/<?= $job['id']; ?>')"
                               class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all shadow-sm">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if(empty($data['job'])) : ?>
    <div class="p-20 text-center">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="database-zap" class="w-10 h-10 text-slate-200"></i>
        </div>
        <h3 class="text-lg font-black text-slate-900">Belum Ada Data</h3>
        <p class="text-slate-400 text-sm mt-1">Silakan tambahkan data lowongan baru untuk melihat daftar ini.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(url) {
    if(confirm('Apakah Anda yakin ingin menghapus data lowongan ini?')) {
        window.location.href = url;
    }
}
</script>