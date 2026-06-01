<div class="max-w-6xl mx-auto px-6 py-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Forum Alumni</h1>
            <p class="text-slate-500 mt-1">Ruang berbagi informasi dan diskusi teknis antar angkatan.</p>
        </div>
        <a href="<?= BASEURL; ?>/forum/create" class="flex items-center justify-center gap-2 px-6 py-3.5 bg-amber-500 text-white rounded-2xl font-bold hover:bg-amber-600 transition shadow-lg shadow-amber-200">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Buat Postingan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-24">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4 text-amber-500"></i>
                    Kategori
                </h3>
                <div class="flex flex-col gap-2">
                    <a href="<?= BASEURL; ?>/forum" 
                       class="px-4 py-2.5 rounded-xl text-sm font-bold transition <?= (!$data['current_category']) ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-500 hover:bg-slate-50'; ?>">
                       Semua Topik
                    </a>
                    <?php foreach($data['categories'] as $cat) : ?>
                        <a href="<?= BASEURL; ?>/forum?category=<?= $cat['id']; ?>" 
                           class="px-4 py-2.5 rounded-xl text-sm font-bold transition <?= ($data['current_category'] == $cat['id']) ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-500 hover:bg-slate-50 italic'; ?>">
                            # <?= $cat['name']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>

        <main class="lg:col-span-9 space-y-6">
            <?php if(!empty($data['keyword']) || !empty($data['current_category'])) : ?>
                <div class="flex items-center justify-between bg-amber-50 border border-amber-100 p-4 rounded-2xl">
                    <p class="text-amber-800 text-sm font-medium">
                        Menampilkan hasil untuk: <span class="font-bold">"<?= $data['keyword'] ?: 'Kategori Terpilih'; ?>"</span>
                    </p>
                    <a href="<?= BASEURL; ?>/forum" class="text-xs font-black text-amber-600 uppercase tracking-widest hover:underline">Reset</a>
                </div>
            <?php endif; ?>

            <?php if(empty($data['forums'])) : ?>
                <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-300">
                    <i data-lucide="message-square-off" class="w-12 h-12 text-slate-300 mx-auto mb-4"></i>
                    <p class="text-slate-500 font-medium">Tidak ditemukan diskusi dengan kriteria tersebut.</p>
                </div>
            <?php endif; ?>

            <?php foreach($data['forums'] as $forum) : ?>
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden hover:border-amber-400 transition-all duration-300 group shadow-sm">
                    <div class="p-6 md:p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                    <i data-lucide="user" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900"><?= $forum['author_name']; ?></h4>
                                    <div class="flex items-center gap-2 text-xs text-slate-400 font-medium uppercase tracking-wider">
                                        <span class="text-amber-600 font-bold"><?= $forum['category_name']; ?></span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span><?= date('d M Y', strtotime($forum['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <a href="<?= BASEURL; ?>/forum/detail/<?= $forum['id']; ?>" class="block">
                            <h2 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-amber-600 transition leading-tight">
                                <?= $forum['title']; ?>
                            </h2>
                            <p class="text-slate-600 leading-relaxed line-clamp-2 mb-6">
                                <?= Str::shorten($forum['content'], 100); ?>
                            </p>
                        </a>

                        <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                            <div class="flex gap-2">
                                <form action="<?= BASEURL; ?>/forum/like/<?= $forum['id']; ?>" method="POST">
                                    <button type="submit" 
                                            class="flex items-center gap-2 px-4 py-2 rounded-xl transition font-bold text-sm 
                                            <?= ($forum['user_already_liked']) ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-600'; ?> hover:bg-rose-50 hover:text-rose-600">
                                        
                                        <i data-lucide="heart" class="w-4 h-4 <?= ($forum['user_already_liked']) ? 'fill-rose-600' : ''; ?>"></i> 
                                        
                                        <span><?= $forum['total_likes']; ?></span>
                                    </button>
                                </form>
                                <button class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-50 text-slate-600 hover:bg-amber-50 hover:text-amber-600 transition font-bold text-sm">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i> 
                                    Lihat Diskusi
                                </button>
                            </div>
                            <div class="text-slate-300">
                                <i data-lucide="bookmark" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </main>
    </div>
</div>