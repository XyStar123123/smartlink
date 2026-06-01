<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Laporan</h1>
        <p class="text-slate-500 font-medium">Total laporan masuk: <span class="text-slate-900 font-bold"><?= array_sum($data['counts']); ?> Laporan</span></p>
    </div>
</div>

<div class="flex items-center gap-2 mb-8 flex-wrap">
    <a href="<?= BASEURL; ?>/report"
        class="px-5 py-2.5 rounded-2xl text-sm font-bold transition-all
        <?= $data['filter'] === null ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/10' : 'bg-white border border-slate-200 text-slate-500 hover:text-slate-900'; ?>">
        Semua
        <span class="ml-1.5 text-xs font-black opacity-60"><?= array_sum($data['counts']); ?></span>
    </a>
    <a href="<?= BASEURL; ?>/report?status=pending"
        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold transition-all
        <?= $data['filter'] === 'pending' ? 'bg-amber-500 text-white shadow-lg shadow-amber-500/20' : 'bg-white border border-slate-200 text-slate-500 hover:text-slate-900'; ?>">
        <span class="w-2 h-2 rounded-full bg-amber-400 <?= $data['filter'] === 'pending' ? 'bg-white' : ''; ?>"></span>
        Pending
        <span class="text-xs font-black opacity-70"><?= $data['counts']['pending']; ?></span>
    </a>
    <a href="<?= BASEURL; ?>/report?status=resolved"
        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold transition-all
        <?= $data['filter'] === 'resolved' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'bg-white border border-slate-200 text-slate-500 hover:text-slate-900'; ?>">
        <span class="w-2 h-2 rounded-full bg-emerald-400 <?= $data['filter'] === 'resolved' ? 'bg-white' : ''; ?>"></span>
        Resolved
        <span class="text-xs font-black opacity-70"><?= $data['counts']['resolved']; ?></span>
    </a>
    <a href="<?= BASEURL; ?>/report?status=dismissed"
        class="flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-bold transition-all
        <?= $data['filter'] === 'dismissed' ? 'bg-slate-600 text-white shadow-lg shadow-slate-600/20' : 'bg-white border border-slate-200 text-slate-500 hover:text-slate-900'; ?>">
        <span class="w-2 h-2 rounded-full bg-slate-400 <?= $data['filter'] === 'dismissed' ? 'bg-white' : ''; ?>"></span>
        Dismissed
        <span class="text-xs font-black opacity-70"><?= $data['counts']['dismissed']; ?></span>
    </a>
</div>

<div class="bg-white rounded-[32px] border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Konten Dilaporkan</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Alasan</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Pelapor</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Waktu</th>
                    <th class="px-6 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Status</th>
                    <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach($data['reports'] as $report) : ?>
                <tr class="hover:bg-slate-50/50 transition-colors group">

                    <td class="px-8 py-5">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center
                                <?= $report['target_type'] === 'forum' ? 'bg-amber-50 text-amber-500' : 'bg-slate-100 text-slate-500'; ?>">
                                <i data-lucide="<?= $report['target_type'] === 'forum' ? 'file-text' : 'message-circle'; ?>" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-[9px] font-black uppercase tracking-wider text-slate-500 mb-1">
                                    <?= $report['target_type'] === 'forum' ? 'Post Forum' : 'Komentar'; ?>
                                </span>
                                <p class="text-sm font-bold text-slate-900 leading-snug truncate max-w-[220px]">
                                    <?= htmlspecialchars(mb_strimwidth($report['target_content'] ?? '-', 0, 60, '...')); ?>
                                </p>
                                <p class="text-xs text-slate-400 font-medium mt-0.5">
                                    oleh <span class="text-slate-600 font-bold"><?= htmlspecialchars($report['target_owner_name'] ?? '-'); ?></span>
                                </p>
                                <?php if ($report['forum_id']) : ?>
                                <a href="<?= BASEURL; ?>/forum/detail/<?= $report['forum_id']; ?>" target="_blank"
                                    class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-500 hover:text-amber-700 mt-1">
                                    <i data-lucide="external-link" class="w-3 h-3"></i> Lihat Konten
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <?php
                        $reasonColors = [
                            'spam'          => 'bg-orange-50 text-orange-600',
                            'phishing'      => 'bg-red-50 text-red-600',
                            'malware'       => 'bg-rose-50 text-rose-700',
                            'harassment'    => 'bg-purple-50 text-purple-600',
                            'misinformation'=> 'bg-blue-50 text-blue-600',
                            'other'         => 'bg-slate-100 text-slate-500',
                        ];
                        $color = $reasonColors[$report['reason']] ?? 'bg-slate-100 text-slate-500';
                        ?>
                        <span class="inline-block px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider <?= $color; ?>">
                            <?= ucfirst($report['reason']); ?>
                        </span>
                        <?php if ($report['description']) : ?>
                        <p class="text-xs text-slate-400 font-medium mt-1.5 max-w-[160px] leading-relaxed">
                            <?= htmlspecialchars(mb_strimwidth($report['description'], 0, 60, '...')); ?>
                        </p>
                        <?php endif; ?>
                    </td>

                    <td class="px-6 py-5">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 font-black uppercase text-xs flex-shrink-0">
                                <?= substr($report['reporter_name'], 0, 1); ?>
                            </div>
                            <span class="text-sm font-bold text-slate-700"><?= htmlspecialchars($report['reporter_name']); ?></span>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <p class="text-sm font-bold text-slate-700"><?= date('d M Y', strtotime($report['created_at'])); ?></p>
                        <p class="text-xs text-slate-400 font-medium"><?= date('H:i', strtotime($report['created_at'])); ?></p>
                    </td>

                    <td class="px-6 py-5">
                        <?php
                        $statusMap = [
                            'pending'   => 'bg-amber-50 text-amber-600',
                            'resolved'  => 'bg-emerald-50 text-emerald-600',
                            'dismissed' => 'bg-slate-100 text-slate-500',
                        ];
                        $sc = $statusMap[$report['status']] ?? 'bg-slate-100 text-slate-500';
                        ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider <?= $sc; ?>">
                            <span class="w-1.5 h-1.5 rounded-full 
                                <?= $report['status'] === 'pending' ? 'bg-amber-400' : ($report['status'] === 'resolved' ? 'bg-emerald-400' : 'bg-slate-400'); ?>">
                            </span>
                            <?= ucfirst($report['status']); ?>
                        </span>
                    </td>

                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center gap-2">
                            <?php if ($report['status'] === 'pending') : ?>
                            <a href="<?= BASEURL; ?>/report/resolve/<?= $report['id']; ?>"
                                title="Tandai Resolved"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-emerald-500 hover:border-emerald-200 hover:bg-emerald-50 transition-all shadow-sm">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                            </a>
                            <a href="<?= BASEURL; ?>/report/dismiss/<?= $report['id']; ?>"
                                title="Dismiss"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-slate-600 hover:border-slate-300 hover:bg-slate-50 transition-all shadow-sm">
                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                            </a>
                            <?php endif; ?>
                            <button onclick="confirmDelete('<?= BASEURL; ?>/report/delete/<?= $report['id']; ?>')"
                                title="Hapus Laporan"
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

    <?php if (empty($data['reports'])) : ?>
    <div class="p-20 text-center">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="shield-check" class="w-10 h-10 text-slate-200"></i>
        </div>
        <h3 class="text-lg font-black text-slate-900">Tidak Ada Laporan</h3>
        <p class="text-slate-400 text-sm mt-1">
            <?= $data['filter'] ? 'Tidak ada laporan dengan status "' . $data['filter'] . '".' : 'Belum ada laporan yang masuk.'; ?>
        </p>
    </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(url) {
    if (confirm('Hapus laporan ini secara permanen?')) {
        window.location.href = url;
    }
}
</script>