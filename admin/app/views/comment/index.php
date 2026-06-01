<div class="mb-10">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Moderasi Komentar</h1>
    <p class="text-slate-500 font-medium">Pantau dan kelola semua komentar yang masuk di forum diskusi.</p>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Penulis & Forum</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Isi Komentar</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['comments'] as $comment) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <p class="font-black text-slate-900 leading-tight"><?= $comment['author_name']; ?></p>
                        <p class="text-[10px] text-amber-600 font-bold uppercase mt-1">Di: <?= $comment['forum_title']; ?></p>
                    </td>
                    <td class="px-6 py-5">
                        <p class="text-sm text-slate-600 leading-relaxed"><?= $comment['comment']; ?></p>
                        <p class="text-[10px] text-slate-400 mt-2 italic"><?= date('d M Y, H:i', strtotime($comment['created_at'])); ?> WIB</p>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="<?= BASEURL; ?>/forum/show/<?= $comment['forum_id']; ?>" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-900 transition-all shadow-sm">
                                <i data-lucide="external-link" class="w-4 h-4"></i>
                            </a>
                            <button onclick="confirmDelete('<?= BASEURL; ?>/comment/delete/<?= $comment['id']; ?>')" class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition-all shadow-sm">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmDelete(url) {
    if(confirm('Hapus komentar ini secara permanen?')) {
        window.location.href = url;
    }
}
</script>