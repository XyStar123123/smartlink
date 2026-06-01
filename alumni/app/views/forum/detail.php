<div class="max-w-4xl mx-auto px-6 py-10">
    <a href="<?= BASEURL; ?>/forum" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition mb-8 font-bold text-sm group">
        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
        Kembali ke Forum
    </a>

    <article class="bg-white rounded-[40px] shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 md:p-12 border-b border-slate-50">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-white shadow-xl shadow-slate-200">
                    <i data-lucide="user" class="w-7 h-7"></i>
                </div>
                <div>
                    <h4 class="font-bold text-lg text-slate-900"><?= $data['forum']['author_name']; ?></h4>
                    <div class="flex items-center gap-2 text-xs text-slate-400 font-bold uppercase tracking-wider">
                        <span class="text-amber-600"><?= $data['forum']['category_name']; ?></span>
                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                        <span><?= date('d M Y • H:i', strtotime($data['forum']['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-black text-slate-900 leading-tight mb-6">
                <?= $data['forum']['title']; ?>
            </h1>
            
            <div class="prose prose-slate max-w-none">
                <p class="text-slate-600 leading-relaxed text-lg whitespace-pre-line">
                    <?= $data['forum']['content']; ?>
                </p>
            </div>
        </div>

        <div class="bg-slate-50/50 px-8 py-6 flex items-center justify-between">
            <div class="flex gap-4">
                <form action="<?= BASEURL; ?>/forum/like/<?= $data['forum']['id']; ?>" method="POST">
                    <button type="submit" 
                            class="flex items-center gap-2 px-6 py-3 rounded-2xl transition font-bold text-sm 
                            <?= ($data['forum']['user_already_liked']) ? 'bg-rose-500 text-white shadow-lg shadow-rose-200' : 'bg-white text-slate-600 border border-slate-200'; ?>">
                        <i data-lucide="heart" class="w-5 h-5 <?= ($data['forum']['user_already_liked']) ? 'fill-white' : ''; ?>"></i> 
                        <span><?= $data['forum']['total_likes']; ?> Suka</span>
                    </button>
                </form>

                <div class="flex items-center gap-2 px-6 py-3 bg-white text-slate-600 border border-slate-200 rounded-2xl font-bold text-sm">
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                    <span><?= $data['forum']['total_comments'] ?> Komentar</span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <?php if($data['forum']['alumni_id'] != $_SESSION['user_id']) : ?>
                <button
                    type="button"
                    onclick="openReportModal('forum', <?= $data['forum']['id']; ?>)"
                    title="Laporkan postingan ini"
                    class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition">
                    <i data-lucide="flag" class="w-5 h-5"></i>
                </button>
                <?php else: ?>
                <form action="<?= BASEURL; ?>/forum/delete/<?= $data['forum']['id']; ?>" method="POST"
                    onsubmit="return confirm('Hapus postingan ini? Tindakan tidak bisa dibatalkan.')">
                    <button type="submit"
                            class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-200 hover:bg-rose-50 transition">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </form>
                <?php endif; ?>

                <button onclick="shareForum('<?= $data['forum']['title']; ?>', '<?= BASEURL; ?>/forum/detail/<?= $data['forum']['id']; ?>')" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-slate-900 transition">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </article>

    <div class="mt-12 space-y-8">
        <h3 class="text-2xl font-black text-slate-900 flex items-center gap-3">
            Diskusi <span class="bg-slate-100 text-slate-500 text-sm px-3 py-1 rounded-full"><?= count($data['comments']); ?></span>
        </h3>

        <div class="bg-white rounded-[32px] p-6 border border-slate-200 shadow-sm">
            <form action="<?= BASEURL; ?>/forum/storeComment" method="POST" class="space-y-4">
                <input type="hidden" name="forum_id" value="<?= $data['forum']['id']; ?>">
                <textarea name="comment" required placeholder="Tulis pendapat atau pertanyaan kamu..." 
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-medium resize-none" rows="3"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-xl font-bold text-sm hover:bg-slate-800 transition shadow-lg">
                        Kirim Komentar
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <?php foreach($data['comments'] as $comment) : ?>
            <div class="flex gap-4 p-2 group">
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex-shrink-0 flex items-center justify-center text-slate-400 font-bold uppercase text-xs">
                    <?= substr($comment['author_name'], 0, 1); ?>
                </div>

                <div class="flex-1 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm" style="position:relative;">
                    
                    <?php if($comment['is_mine']) : ?>
                    <div style="position:absolute;top:16px;right:16px;z-index:50;">
                        <button 
                            type="button"
                            onclick="toggleCommentMenu(event, 'comment-menu-<?= $comment['id']; ?>')"
                            style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;border:none;background:transparent;cursor:pointer;color:#94a3b8;"
                            onmouseenter="this.style.color='#0f172a'"
                            onmouseleave="this.style.color='#94a3b8'"
                        >
                            <i data-lucide="more-vertical" style="width:16px;height:16px;pointer-events:none;"></i>
                        </button>

                        <div 
                            id="comment-menu-<?= $comment['id']; ?>"
                            style="display:none;position:absolute;top:32px;right:0;width:140px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.12);overflow:hidden;z-index:9999;"
                        >
                            <button 
                                type="button"
                                class="comment-edit-btn"
                                data-id="<?= $comment['id']; ?>"
                                data-text="<?= htmlspecialchars($comment['comment'], ENT_QUOTES, 'UTF-8'); ?>"
                                style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 16px;font-size:12px;font-weight:700;color:#475569;background:transparent;border:none;cursor:pointer;text-align:left;"
                                onmouseenter="this.style.background='#f8fafc'"
                                onmouseleave="this.style.background='transparent'"
                            >
                                <i data-lucide="pencil" style="width:12px;height:12px;flex-shrink:0;pointer-events:none;"></i> Edit
                            </button>
                            <form action="<?= BASEURL; ?>/forum/deleteComment/<?= $comment['id']; ?>" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                <button 
                                    type="submit"
                                    style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 16px;font-size:12px;font-weight:700;color:#e11d48;background:transparent;border:none;cursor:pointer;text-align:left;"
                                    onmouseenter="this.style.background='#fff1f2'"
                                    onmouseleave="this.style.background='transparent'"
                                >
                                    <i data-lucide="trash-2" style="width:12px;height:12px;flex-shrink:0;pointer-events:none;"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php else : ?>
                    <button
                        type="button"
                        onclick="openReportModal('comment', <?= $comment['id']; ?>)"
                        title="Laporkan komentar ini"
                        style="position:absolute;top:16px;right:16px;display:flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;border:none;background:transparent;cursor:pointer;color:#cbd5e1;"
                        onmouseenter="this.style.color='#f43f5e'"
                        onmouseleave="this.style.color='#cbd5e1'"
                    >
                        <i data-lucide="flag" style="width:14px;height:14px;pointer-events:none;"></i>
                    </button>
                    <?php endif; ?>

                    <div class="flex justify-between items-center mb-2 pr-8">
                        <div class="flex items-center gap-2">
                            <h5 class="font-bold text-slate-900 text-sm"><?= $comment['author_name']; ?></h5>
                            <?php if($comment['is_edited']) : ?>
                                <span class="text-[10px] text-slate-300 font-medium italic">(diedit)</span>
                            <?php endif; ?>
                        </div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                            <?= date('d M Y', strtotime($comment['created_at'])); ?>
                        </span>
                    </div>

                    <p class="text-slate-600 text-sm leading-relaxed">
                        <?= Str::linkify(htmlspecialchars($comment['comment'])); ?>
                    </p>

                    <div class="flex items-center gap-4 border-t border-slate-50 pt-3">
                        <form action="<?= BASEURL; ?>/forum/likeComment/<?= $comment['id']; ?>" method="POST">
                            <button type="submit" class="flex items-center gap-1.5 transition-colors font-bold text-xs 
                                <?= ($comment['user_already_liked']) ? 'text-rose-600' : 'text-slate-400 hover:text-slate-600'; ?>">
                                <i data-lucide="heart" class="w-3.5 h-3.5 <?= ($comment['user_already_liked']) ? 'fill-rose-600' : ''; ?>"></i>
                                <span><?= $comment['total_likes']; ?> Suka</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-6">
            <div class="bg-white rounded-[32px] shadow-2xl overflow-hidden border border-slate-200">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-black text-slate-900">Ubah Komentar</h3>
                        <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-900 transition">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
                    <form action="<?= BASEURL; ?>/forum/updateComment" method="POST" class="space-y-4">
                        <input type="hidden" name="comment_id" id="edit_comment_id">
                        <textarea name="comment" id="edit_comment_text" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all outline-none font-medium resize-none" rows="5"></textarea>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeEditModal()" class="flex-1 bg-slate-100 text-slate-600 font-bold py-3.5 rounded-xl hover:bg-slate-200 transition">
                                Batal
                            </button>
                            <button type="submit" class="flex-1 bg-slate-900 text-white font-bold py-3.5 rounded-xl hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeReportModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md px-6">
            <div class="bg-white rounded-[32px] shadow-2xl overflow-hidden border border-slate-200">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500">
                                <i data-lucide="flag" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-900">Laporkan Konten</h3>
                        </div>
                        <button type="button" onclick="closeReportModal()" class="text-slate-400 hover:text-slate-900 transition">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
                    <p class="text-slate-500 text-sm mb-6 ml-[52px]">Pilih alasan laporan kamu. Tim kami akan meninjau dalam 1x24 jam.</p>

                    <form action="<?= BASEURL; ?>/report/store" method="POST" class="space-y-4">
                        <input type="hidden" name="target_type" id="report_target_type">
                        <input type="hidden" name="target_id"   id="report_target_id">
                        <input type="hidden" name="redirect_to" value="<?= BASEURL; ?>/forum/detail/<?= $data['forum']['id']; ?>">

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Alasan Laporan</label>
                            <div class="grid grid-cols-2 gap-2">
                                <?php
                                $reasons = [
                                    'spam'           => ['icon' => 'zap',           'label' => 'Spam'],
                                    'phishing'       => ['icon' => 'fish',          'label' => 'Phishing'],
                                    'malware'        => ['icon' => 'bug',           'label' => 'Malware / File Berbahaya'],
                                    'harassment'     => ['icon' => 'user-x',        'label' => 'Pelecehan'],
                                    'misinformation' => ['icon' => 'alert-triangle','label' => 'Informasi Salah'],
                                    'other'          => ['icon' => 'more-horizontal','label' => 'Lainnya'],
                                ];
                                ?>
                                <?php foreach($reasons as $value => $r) : ?>
                                <label class="reason-option flex items-center gap-2 px-4 py-3 rounded-2xl border-2 border-slate-100 cursor-pointer hover:border-rose-300 hover:bg-rose-50 transition has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50">
                                    <input type="radio" name="reason" value="<?= $value; ?>" class="sr-only" required>
                                    <i data-lucide="<?= $r['icon']; ?>" class="w-4 h-4 text-slate-400 flex-shrink-0"></i>
                                    <span class="text-xs font-bold text-slate-700"><?= $r['label']; ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Keterangan Tambahan <span class="normal-case font-medium">(opsional)</span></label>
                            <textarea name="description" rows="3" placeholder="Jelaskan lebih detail jika diperlukan..."
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 text-sm focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 transition-all outline-none font-medium resize-none"></textarea>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" onclick="closeReportModal()" class="flex-1 bg-slate-100 text-slate-600 font-bold py-3.5 rounded-xl hover:bg-slate-200 transition">
                                Batal
                            </button>
                            <button type="submit" class="flex-1 bg-rose-500 text-white font-bold py-3.5 rounded-xl hover:bg-rose-600 transition shadow-lg shadow-rose-200 flex items-center justify-center gap-2">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ── Edit komentar ──────────────────────────────────────────
function toggleCommentMenu(event, menuId) {
    event.stopPropagation();
    document.querySelectorAll('[id^="comment-menu-"]').forEach(function(m) {
        if (m.id !== menuId) m.style.display = 'none';
    });
    var menu = document.getElementById(menuId);
    if (!menu) return;
    menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
}

document.addEventListener('click', function(e) {
    var editBtn = e.target.closest('.comment-edit-btn');
    if (editBtn) {
        e.stopPropagation();
        document.querySelectorAll('[id^="comment-menu-"]').forEach(function(m) { m.style.display = 'none'; });
        document.getElementById('edit_comment_id').value  = editBtn.getAttribute('data-id');
        document.getElementById('edit_comment_text').value = editBtn.getAttribute('data-text');
        document.getElementById('editModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
        return;
    }

    if (!e.target.closest('[id^="comment-menu-"]') && !e.target.closest('[onclick^="toggleCommentMenu"]')) {
        document.querySelectorAll('[id^="comment-menu-"]').forEach(function(m) { m.style.display = 'none'; });
    }
});

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// ── Report ──────────────────────────────────────────────────
function openReportModal(type, id) {
    document.getElementById('report_target_type').value = type;
    document.getElementById('report_target_id').value   = id;
    // Reset pilihan reason
    document.querySelectorAll('input[name="reason"]').forEach(function(r) { r.checked = false; });
    document.querySelector('textarea[name="description"]').value = '';
    document.getElementById('reportModal').classList.remove('hidden');
    if (typeof lucide !== 'undefined') lucide.createIcons();
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
}

// Highlight radio reason saat dipilih
document.addEventListener('change', function(e) {
    if (e.target.name === 'reason') {
        document.querySelectorAll('.reason-option').forEach(function(el) {
            el.classList.remove('border-rose-500', 'bg-rose-50');
            el.classList.add('border-slate-100');
        });
        e.target.closest('.reason-option').classList.add('border-rose-500', 'bg-rose-50');
        e.target.closest('.reason-option').classList.remove('border-slate-100');
    }
});

function shareForum(title, url) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Lihat diskusi ini di SmartLink: ' + title,
            url: url,
        }).then(() => {
            console.log('Berhasil berbagi');
        }).catch((error) => {
            console.log('Gagal berbagi', error);
        });
    } else {
        alert('Fitur share tidak didukung di browser ini. Link: ' + url);
    }
}
</script>