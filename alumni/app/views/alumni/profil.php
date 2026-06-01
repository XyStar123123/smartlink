<div class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-10">
    <aside class="lg:w-1/3 space-y-8">
        <div class="bg-white rounded-[40px] border border-slate-200 p-8 shadow-sm">
            <div class="w-32 h-32 rounded-[32px] bg-slate-900 flex items-center justify-center text-white mb-6 rotate-3 shadow-2xl shadow-slate-200 mx-auto">
                <span class="text-5xl font-black"><?= substr($data['alumni']['name'], 0, 1); ?></span>
            </div>
            <h1 class="text-2xl font-black text-center text-slate-900"><?= $data['alumni']['name']; ?></h1>
            <p class="text-amber-600 font-bold text-sm text-center mb-6"><?= $data['alumni']['job_role']; ?> at <?= $data['alumni']['job_company']; ?></p>
            
            <div class="space-y-3 mb-8">
                <div class="flex items-center gap-3 text-slate-500 text-sm">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                    <span><?= $data['alumni']['location']; ?></span>
                </div>
                <div class="flex items-center gap-3 text-slate-500 text-sm">
                    <i data-lucide="hash" class="w-4 h-4"></i>
                    <span>NI: <?= $data['alumni']['nomor_induk']; ?></span>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4 text-center">Technical Skills</p>
                <div class="flex flex-wrap justify-center gap-2">
                    <?php foreach($data['skills'] as $skill) : ?>
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold"><?= $skill['name']; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[32px] border border-slate-200 p-8">
            <h3 class="font-black text-slate-900 mb-6 flex items-center gap-2">
                <i data-lucide="link-2" class="w-5 h-5 text-amber-500"></i> Hubungi Alumni
            </h3>
            <div class="grid grid-cols-2 gap-3">
                <?php foreach($data['contacts'] as $contact) : ?>
                <a href="<?= $contact['link']; ?>" target="_blank" class="flex items-center gap-2 p-3 bg-slate-50 rounded-2xl hover:bg-amber-500 hover:text-white transition group">
                    <i data-lucide="<?= strtolower($contact['type']); ?>" class="w-4 h-4 text-slate-400 group-hover:text-white"></i>
                    <span class="text-xs font-bold"><?= $contact['type']; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>

    <main class="lg:w-2/3 space-y-8">
        <section class="bg-white rounded-[40px] border border-slate-200 p-10">
            <h2 class="text-xl font-black text-slate-900 mb-6">Tentang Alumni</h2>
            <p class="text-slate-500 leading-relaxed italic text-lg">
                "<?= $data['alumni']['description']; ?>"
            </p>
        </section>

        <section>
            <h2 class="text-xl font-black text-slate-900 mb-8 flex items-center gap-3">
                <i data-lucide="briefcase" class="w-6 h-6 text-amber-500"></i> Pengalaman Kerja
            </h2>
            <div class="space-y-6">
                <?php foreach($data['experiences'] as $exp) : ?>
                <div class="relative pl-8 border-l-2 border-slate-100">
                    <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-white border-4 border-amber-500"></div>
                    <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-bold text-amber-600 uppercase mb-1 block"><?= $exp['start_year']; ?> — <?= $exp['end_year'] ?? 'Sekarang'; ?></span>
                        <h4 class="font-black text-slate-900"><?= $exp['role']; ?></h4>
                        <p class="text-sm font-semibold text-slate-400 mb-3"><?= $exp['company']; ?></p>
                        <p class="text-sm text-slate-500"><?= $exp['description']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2 class="text-xl font-black text-slate-900 mb-8 flex items-center gap-3">
                <i data-lucide="graduation-cap" class="w-6 h-6 text-amber-500"></i> Pendidikan
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach($data['educations'] as $edu) : ?>
                <div class="bg-white p-6 rounded-[24px] border border-slate-200">
                    <h4 class="font-black text-slate-900"><?= $edu['degree']; ?></h4>
                    <p class="text-sm font-bold text-amber-600 mb-2"><?= $edu['instance']; ?></p>
                    <div class="flex justify-between items-center text-[10px] font-black uppercase text-slate-400">
                        <span>Lulus <?= $edu['graduate_year']; ?></span>
                        <span class="bg-slate-50 px-2 py-1 rounded">GPA: <?= $edu['graduate_score']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section>
            <h2 class="text-xl font-black text-slate-900 mb-8 flex items-center gap-3">
                <i data-lucide="award" class="w-6 h-6 text-amber-500"></i> Prestasi & Penghargaan
            </h2>
            
            <?php if(empty($data['prestations'])) : ?>
                <div class="text-center py-10 border-2 border-dashed border-slate-100 rounded-[32px]">
                    <p class="text-slate-400">Belum ada prestasi yang ditambahkan.</p>
                </div>
            <?php else : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($data['prestations'] as $pres) : ?>
                    <div class="bg-white p-6 rounded-[24px] border border-slate-200 flex gap-4 items-start">
                        
                        <?php if(!empty($pres['certificate_img'])) : ?>
                            <div class="w-20 h-20 flex-shrink-0 overflow-hidden rounded-2xl border border-slate-100">
                                <img src="<?= ASSETS_URL; ?>/img/prestations/<?= $pres['certificate_img']; ?>" 
                                    alt="Sertifikat" 
                                    class="w-full h-full object-cover">
                            </div>
                        <?php else : ?>
                            <div class="w-20 h-20 flex-shrink-0 bg-slate-50 rounded-2xl flex items-center justify-center border border-dashed border-slate-200">
                                <i data-lucide="image" class="w-6 h-6 text-slate-300"></i>
                            </div>
                        <?php endif; ?>

                        <div>
                            <h4 class="font-black text-slate-900 leading-tight mb-1"><?= $pres['name']; ?></h4>
                            <p class="text-amber-600 font-bold text-xs uppercase tracking-wide"><?= $pres['instance']; ?></p>
                            <p class="text-slate-400 text-[10px] mt-2 italic">Tahun: <?= $pres['start_year'] ?? '-'; ?></p>
                            <?php if(!empty($pres['description'])) : ?>
                                <p class="text-slate-500 text-xs mt-2"><?= $pres['description']; ?></p>
                            <?php endif; ?>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>