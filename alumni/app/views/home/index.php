<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <aside class="lg:col-span-3 space-y-6">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="h-24 bg-dark-surface relative">
                <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            </div>
            <div class="px-6 pb-6 text-center">
                <div class="relative -mt-12 mb-4 inline-block">
                    <div class="w-24 h-24 bg-white rounded-3xl p-1 shadow-xl rotate-3">
                        <div class="w-full h-full bg-slate-800 rounded-2xl flex items-center justify-center overflow-hidden">
                            <span class="text-3xl font-black text-amber-500 uppercase">
                                <?= substr($data['user']['name'], 0, 1); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-800"><?= $data['user']['name']; ?></h3>
                <p class="text-sm text-slate-500 mb-6 italic"><?= $data['user']['job_role']; ?> at <?= $data['user']['job_company']; ?></p>
                
                <div class="grid grid-cols-2 gap-4 py-4 border-t border-slate-50">
                    <div>
                        <p class="text-xl font-bold text-slate-800"><?= $data['user']['total_prestation']; ?></p>
                        <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Prestasi</p>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-slate-800"><?= $data['user']['total_posts']; ?></p>
                        <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Postingan</p>
                    </div>
                </div>
                
                <a href="<?= BASEURL; ?>/profile" class="w-full block mt-4 py-3 bg-slate-900 text-white rounded-2xl text-sm font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                    Edit Profil
                </a>
            </div>
        </div>
    </aside>

    <section class="lg:col-span-6 space-y-8">
        <a href="<?= BASEURL; ?>/forum/create" class="block group">
            <div class="bg-white rounded-3xl shadow-sm p-4 border border-slate-200 group-hover:border-amber-400 group-hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-white shadow-lg shadow-amber-200 group-hover:scale-110 transition-transform">
                            <i data-lucide="plus" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800">Buat Forum Diskusi</h4>
                            <p class="text-xs text-slate-500">Bagikan info lowongan atau topik diskusi baru</p>
                        </div>
                    </div>
                    <div class="mr-2 text-slate-300 group-hover:text-amber-500 transition-colors">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </div>
                </div>
            </div>
        </a>

        <?php foreach($data['forums'] as $forum) : ?>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden group hover:border-amber-200 transition-all duration-300">
            <div class="p-6">
                <div class="flex justify-start items-center mb-6">
                    <div class="flex gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-lg font-black text-slate-800 uppercase">
                                <?= substr($forum['author_name'], 0, 1); ?>
                            </span>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900"><?= $forum['author_name']; ?></h4>
                            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                                <span><?= $forum['category_name']; ?></span>
                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                <span><?= date('d M Y', strtotime($forum['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="<?= BASEURL; ?>/forum/detail/<?= $forum['id']; ?>" class="block group/link">
                    <h2 class="text-lg font-bold text-slate-800 mb-2 group-hover/link:text-amber-600 transition"><?= $forum['title']; ?></h2>
                    <p class="text-slate-600 leading-relaxed mb-6">
                        <?= Str::shorten($forum['content'], 100); ?>
                    </p>
                </a>

                <div class="flex items-center justify-between pt-5 border-t border-slate-50">
                    <div class="flex gap-4">
                        <button class="flex items-center gap-2 px-4 py-2 rounded-xl hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition font-bold text-sm">
                            <i data-lucide="heart" class="w-4 h-4"></i> 
                            0
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 rounded-xl hover:bg-slate-50 text-slate-500 hover:text-slate-900 transition font-bold text-sm">
                            <i data-lucide="message-circle" class="w-4 h-4"></i> 
                            0
                        </button>
                    </div>
                    <button onclick="shareForum('<?= $forum['title']; ?>', '<?= BASEURL; ?>/forum/detail/<?= $forum['id']; ?>')" 
                        class="text-slate-400 hover:text-slate-900 transition">
                        <i data-lucide="share-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </section>

    <aside class="lg:col-span-3 space-y-6">
        <div class="bg-dark-surface rounded-3xl p-6 text-white shadow-xl shadow-amber-900/10">
            <h3 class="font-bold mb-5 flex items-center gap-2 italic">
                <i data-lucide="briefcase" class="w-4 h-4 text-amber-500"></i> JOB HIGHLIGHTS
            </h3>
            <div class="space-y-5">
                <?php foreach($data['jobs'] as $job) : ?>
                <div class="group cursor-pointer">
                    <p class="text-amber-500 text-[10px] font-bold uppercase mb-1"><?= $job['company_name']; ?></p>
                    <h4 class="text-sm font-bold group-hover:text-amber-400 transition"><?= $job['name']; ?></h4>
                    <p class="text-xs text-slate-400 mt-1"><?= $job['location']; ?> (<?= $job['type']; ?>)</p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>
</div>

<script>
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