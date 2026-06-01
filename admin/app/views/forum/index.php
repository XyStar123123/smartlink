<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Forum Diskusi</h1>
        <p class="text-slate-500 font-medium">Total postingan: <span class="text-slate-900 font-bold"><?= count($data['forum']); ?> Diskusi</span></p>
    </div>
    
    <div class="flex items-center gap-3">
        <form action="<?= BASEURL; ?>/forum" method="POST" class="relative">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="keyword" placeholder="Cari judul atau isi diskusi..." 
                value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : ''; ?>"
                class="bg-white border border-slate-200 rounded-2xl pl-12 pr-6 py-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all w-full md:w-64 shadow-sm">
        </form>
        
        <a href="<?= BASEURL; ?>/forum/create" class="bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/10">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span class="hidden md:inline">Buat Diskusi</span>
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
            Hasil pencarian forum: <span class="font-black italic">"<?= $_POST['keyword']; ?>"</span>
        </p>
    </div>
    <a href="<?= BASEURL; ?>/forum" class="text-xs font-black uppercase tracking-widest text-amber-600 hover:text-amber-800 bg-white px-4 py-2 rounded-xl border border-amber-200 shadow-sm transition-all hover:bg-amber-100">
        Bersihkan
    </a>
</div>
<?php endif; ?>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Topik & Konten</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Penulis / Kategori</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Interaksi</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Tanggal Post</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['forum'] as $forum) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4 max-w-xs md:max-w-md">
                            <div class="w-12 h-12 bg-slate-900 rounded-xl flex flex-shrink-0 items-center justify-center text-white shadow-inner">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                            </div>
                            <div class="truncate">
                                <p class="font-black text-slate-900 leading-tight truncate"><?= $forum['title']; ?></p>
                                <p class="text-xs text-slate-400 font-medium mt-1 truncate"><?= Str::shorten($forum['content'], 10); ?></p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <p class="text-sm font-bold text-slate-700"><?= $forum['author_name']; ?></p>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-amber-50 text-[10px] font-black uppercase tracking-wider text-amber-600 border border-amber-100">
                            <?= $forum['category_name']; ?>
                        </span>
                    </td>

                    <td class="px-6 py-5">
                        <div class="flex items-center justify-center gap-4">
                            <div class="text-center">
                                <p class="text-sm font-black text-slate-700"><?= $forum['total_comments'] ?? 0; ?></p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Komentar</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm font-black text-slate-700"><?= $forum['total_likes'] ?? 0; ?></p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Suka</p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <p class="text-xs font-bold text-slate-600"><?= date('d/m/Y', strtotime($forum['created_at'])); ?></p>
                        <p class="text-[10px] text-slate-400 font-medium"><?= date('H:i', strtotime($forum['created_at'])); ?> WIB</p>
                    </td>

                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?= BASEURL; ?>/forum/show/<?= $forum['id']; ?>" 
                               class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-900 hover:border-slate-300 transition-all shadow-sm" title="Lihat Diskusi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="<?= BASEURL; ?>/forum/edit/<?= $forum['id']; ?>" 
                               class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition-all shadow-sm">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <button onclick="confirmDelete('<?= BASEURL; ?>/forum/delete/<?= $forum['id']; ?>')"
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
    
    <?php if(empty($data['forum'])) : ?>
    <div class="p-20 text-center">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="message-circle-off" class="w-10 h-10 text-slate-200"></i>
        </div>
        <h3 class="text-lg font-black text-slate-900">Belum Ada Diskusi</h3>
        <p class="text-slate-400 text-sm mt-1">Mulai obrolan baru dengan para alumni sekarang.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(url) {
    if(confirm('Hapus diskusi ini? Semua komentar di dalamnya juga akan terhapus secara permanen.')) {
        window.location.href = url;
    }
}
</script>