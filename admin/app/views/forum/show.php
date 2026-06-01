<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <a href="<?= BASEURL; ?>/forum" class="group inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-all font-bold text-sm mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Daftar Forum
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Detail Moderasi</h1>
    </div>
    
    <div class="flex items-center gap-3">
        <button onclick="confirmDelete('<?= BASEURL; ?>/forum/delete/<?= $data['forum']['id']; ?>')" class="bg-rose-50 text-rose-600 px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2 hover:bg-rose-100 transition-all border border-rose-100">
            <i data-lucide="trash-2" class="w-5 h-5"></i>
            Hapus Postingan
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <article class="bg-white rounded-[40px] border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-8 md:p-10">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-600">
                        <i data-lucide="user" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900"><?= $data['forum']['author_name']; ?></h4>
                        <p class="text-xs text-slate-400 font-medium">Diposting pada <?= date('d M Y, H:i', strtotime($data['forum']['created_at'])); ?> WIB</p>
                    </div>
                    <span class="ml-auto px-3 py-1 rounded-full bg-slate-100 text-[10px] font-black uppercase tracking-wider text-slate-500 border border-slate-200">
                        <?= $data['forum']['category_name']; ?>
                    </span>
                </div>

                <h2 class="text-2xl font-black text-slate-900 mb-6 leading-tight"><?= $data['forum']['title']; ?></h2>
                <div class="prose prose-slate max-w-none">
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line"><?= $data['forum']['content']; ?></p>
                </div>
            </div>
            
            <div class="px-8 py-5 bg-slate-50/50 border-t border-slate-100 flex items-center gap-6">
                <div class="flex items-center gap-2 text-slate-500 font-bold text-xs">
                    <i data-lucide="heart" class="w-4 h-4"></i>
                    <?= $data['forum']['total_likes'] ?? 0; ?> Suka
                </div>
                <div class="flex items-center gap-2 text-slate-500 font-bold text-xs">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <?= count($data['comments']); ?> Komentar
                </div>
            </div>
        </article>

        <div class="bg-white rounded-[32px] border border-slate-200 p-8 shadow-sm">
            <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-3">
                <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center text-white">
                    <i data-lucide="reply" class="w-4 h-4"></i>
                </div>
                Berikan Respon Admin
            </h3>
            <form action="<?= BASEURL; ?>/comment/store" method="POST" class="space-y-4">
                <input type="hidden" name="forum_id" value="<?= $data['forum']['id']; ?>">
                <textarea name="comment" required placeholder="Tulis tanggapan atau instruksi resmi..." 
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-medium resize-none" rows="4"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-xl font-bold text-sm hover:bg-slate-800 transition shadow-lg">
                        Kirim Komentar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <h3 class="text-xl font-black text-slate-900 flex items-center gap-2">
            Komentar 
            <span class="text-sm font-bold bg-slate-200 px-2 py-0.5 rounded-md"><?= count($data['comments']); ?></span>
        </h3>

        <div class="space-y-4">
            <?php foreach($data['comments'] as $comment) : ?>
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h5 class="font-black text-slate-900 text-sm"><?= $comment['author_name']; ?></h5>
                        <p class="text-[10px] text-slate-400 font-bold uppercase"><?= date('d M, H:i', strtotime($comment['created_at'])); ?></p>
                    </div>
                    <button onclick="confirmDeleteComment('<?= BASEURL; ?>/comment/delete/<?= $comment['id']; ?>/<?= $data['forum']['id']; ?>')" 
                        class="p-2 text-slate-300 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Hapus Komentar">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
                <p class="text-slate-600 text-xs leading-relaxed"><?= htmlspecialchars($comment['comment']); ?></p>
                
                <div class="mt-4 pt-3 border-t border-slate-50 flex items-center gap-2 text-[10px] font-bold text-slate-400">
                    <i data-lucide="heart" class="w-3 h-3"></i>
                    <?= $comment['total_likes'] ?? 0; ?> Alumni menyukai ini
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($data['comments'])) : ?>
            <div class="py-10 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                <p class="text-slate-400 text-xs font-medium">Belum ada komentar.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function confirmDelete(url) {
    if(confirm('Hapus seluruh postingan ini? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = url;
    }
}

function confirmDeleteComment(url) {
    if(confirm('Hapus komentar ini?')) {
        window.location.href = url;
    }
}
</script>