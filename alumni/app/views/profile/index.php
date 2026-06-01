<div class="max-w-6xl mx-auto px-6 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-[40px] border border-slate-200 p-8 text-center shadow-sm relative overflow-hidden">
                <button onclick="openModal('modalAlumni')" class="absolute top-6 right-6 p-2 bg-slate-50 text-slate-400 hover:text-amber-600 rounded-xl transition">
                    <i data-lucide="settings-2" class="w-5 h-5"></i>
                </button>

                <div class="relative w-32 h-32 mx-auto mb-6">
                    <div class="w-full h-full rounded-[32px] bg-slate-100 flex items-center justify-center border-4 border-white shadow-xl overflow-hidden">
                        <i data-lucide="user" class="w-12 h-12 text-slate-300"></i>
                    </div>
                </div>
                
                <h2 class="text-2xl font-black text-slate-900"><?= $data['alumni']['name']; ?></h2>
                <p class="text-amber-600 font-bold text-sm mt-1 uppercase tracking-wider">Angkatan <?= $data['alumni']['graduated_year']; ?></p>
                
                <div class="mt-8 pt-8 border-t border-slate-50 space-y-3 text-left">
                    <div class="flex items-center justify-between group mb-2">
                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Kontak & Sosial</span>
                        <button onclick="openModal('modalContact')" class="p-1 text-amber-500 hover:bg-amber-50 rounded transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                    
                    <?php if(empty($data['contacts'])) : ?>
                        <p class="text-xs text-slate-400 italic text-center py-2">Belum ada kontak ditambahkan</p>
                    <?php endif; ?>

                    <?php foreach($data['contacts'] as $contact) : ?>
                        <div class="flex items-center justify-between group/item">
                            <a href="<?= $contact['link']; ?>" target="_blank" class="flex items-center gap-3 text-slate-600 hover:text-amber-600 transition">
                                <i data-lucide="<?= strtolower($contact['icon']); ?>" class="w-4 h-4"></i>
                                <span class="text-sm font-medium"><?= $contact['name']; ?></span>
                            </a>
                            <form action="<?= BASEURL; ?>/profile/deleteContact/<?= $contact['id']; ?>" method="POST" onsubmit="return confirm('Hapus kontak ini?')">
                                <button type="submit" class="lg:opacity-0 lg:group-hover/item:opacity-100 p-2 text-slate-400 hover:text-red-500 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white rounded-[40px] border border-slate-200 p-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-slate-900 flex items-center gap-2">
                        <i data-lucide="zap" class="w-5 h-5 text-amber-500"></i> Keahlian
                    </h3>
                    <button onclick="openModal('modalSkill')" class="text-amber-600 font-bold text-xs hover:underline">+ Edit</button>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach($data['skills'] as $skill) : ?>
                        <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100 italic group/skill">
                            # <?= $skill['name']; ?>
                            <form action="<?= BASEURL; ?>/profile/deleteSkill/<?= $skill['skill_id']; ?>" method="POST" class="inline" onsubmit="return confirm('Hapus keahlian ini?')">
                                <button type="submit" class="text-slate-300 hover:text-red-500 lg:hidden lg:group-hover/skill:block transition leading-none">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>

        <main class="lg:col-span-8 space-y-8">
            
            <div class="bg-white rounded-[40px] border border-slate-200 p-8 md:p-10 shadow-sm relative group">
                <button onclick="openModal('modalAlumni')" class="absolute top-8 right-8 p-2 text-slate-300 hover:text-amber-500 opacity-0 group-hover:opacity-100 transition">
                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                </button>
                <h3 class="text-xl font-black text-slate-900 mb-4">Tentang Saya</h3>
                <p class="text-slate-600 leading-relaxed">
                    <?= !empty($data['alumni']['description']) ? nl2br($data['alumni']['description']) : '<span class="italic text-slate-400">Belum ada deskripsi profil.</span>'; ?>
                </p>
            </div>

            <div class="bg-white rounded-[40px] border border-slate-200 p-8 md:p-10 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                        <i data-lucide="graduation-cap" class="w-6 h-6 text-amber-500"></i> Riwayat Pendidikan
                    </h3>
                    <button onclick="openModal('modalEducations')" class="p-3 bg-slate-900 text-white rounded-2xl hover:bg-amber-500 transition shadow-lg">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <div class="space-y-6">
                    <?php if(empty($data['educations'])) : ?>
                        <div class="text-center py-10 border-2 border-dashed border-slate-100 rounded-[32px]">
                            <p class="text-slate-400">Belum ada riwayat pendidikan.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach($data['educations'] as $edu) : ?>
                        <div class="group relative flex justify-between items-start p-4 hover:bg-slate-50 rounded-3xl transition border-b border-slate-50 last:border-0">
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center flex-shrink-0 text-amber-600">
                                    <i data-lucide="school" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-lg"><?= $edu['instance']; ?></h4>
                                    <p class="text-slate-600 font-medium text-sm"><?= $edu['degree']; ?></p>
                                    <p class="text-slate-400 text-xs mt-1">Lulus Tahun: <span class="font-bold text-slate-500"><?= $edu['graduate_year']; ?></span> • Nilai: <?= $edu['graduate_score'] ?: '-'; ?></p>
                                </div>
                            </div>
                            
                            <form action="<?= BASEURL; ?>/profile/deleteEducation/<?= $edu['id']; ?>" method="POST" onsubmit="return confirm('Hapus pendidikan ini?')">
                                <button type="submit" class="p-2.5 bg-red-50 text-red-500 rounded-xl lg:opacity-0 lg:group-hover:opacity-100 transition shadow-sm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white rounded-[40px] border border-slate-200 p-8 md:p-10 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                        <i data-lucide="briefcase" class="w-6 h-6 text-amber-500"></i> Pengalaman Kerja
                    </h3>
                    <button onclick="openModal('modalExperience')" class="p-3 bg-slate-900 text-white rounded-2xl hover:bg-amber-500 transition shadow-lg">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <div class="space-y-8">
                    <?php if(empty($data['experiences'])) : ?>
                        <div class="text-center py-10 border-2 border-dashed border-slate-100 rounded-[32px]">
                            <p class="text-slate-400">Belum ada pengalaman kerja.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach($data['experiences'] as $exp) : ?>
                        <div class="group relative flex justify-between items-start p-4 hover:bg-slate-50 rounded-3xl transition border-b border-slate-50 last:border-0">
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg"><?= $exp['role']; ?></h4>
                                <p class="text-amber-600 font-bold text-sm"><?= $exp['company']; ?></p>
                                <p class="text-slate-400 text-xs mt-1 italic"><?= $exp['start_year']; ?> — <?= $exp['end_year'] ?: 'Sekarang'; ?></p>
                            </div>
                            
                            <form action="<?= BASEURL; ?>/profile/deleteExperience/<?= $exp['id']; ?>" method="POST" onsubmit="return confirm('Hapus pengalaman ini?')">
                                <button type="submit" class="p-2.5 bg-red-50 text-red-500 rounded-xl lg:opacity-0 lg:group-hover:opacity-100 transition shadow-sm border border-red-100">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white rounded-[40px] border border-slate-200 p-8 md:p-10 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                        <i data-lucide="award" class="w-6 h-6 text-amber-500"></i> Prestasi & Penghargaan
                    </h3>
                    <button onclick="openModal('modalPrestation')" class="p-3 bg-slate-900 text-white rounded-2xl hover:bg-amber-500 transition shadow-lg">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php if(empty($data['prestations'])) : ?>
                        <div class="md:col-span-2 text-center py-10 border-2 border-dashed border-slate-100 rounded-[32px]">
                            <p class="text-slate-400">Belum ada prestasi yang ditambahkan.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach($data['prestations'] as $pres) : ?>
                    <div class="group relative flex flex-col md:flex-row justify-between items-start p-5 bg-white border border-slate-100 rounded-[32px] hover:border-amber-200 transition shadow-sm">
                        <div class="flex gap-4 w-full">
                            <?php if(!empty($pres['certificate_img'])) : ?>
                                <div class="relative w-20 h-20 md:w-24 md:h-24 flex-shrink-0 overflow-hidden rounded-2xl border border-slate-100 group/img">
                                    <img src="<?= ASSETS_URL; ?>/img/prestations/<?= $pres['certificate_img']; ?>" 
                                        alt="Sertifikat" 
                                        class="w-full h-full object-cover transition transform group-hover/img:scale-110">
                                    <button onclick="previewImage('<?= ASSETS_URL; ?>/img/prestations/<?= $pres['certificate_img']; ?>')" 
                                            class="absolute inset-0 bg-black/40 opacity-0 group-hover/img:opacity-100 flex items-center justify-center transition">
                                        <i data-lucide="eye" class="w-5 h-5 text-white"></i>
                                    </button>
                                </div>
                            <?php else : ?>
                                <div class="w-20 h-20 md:w-24 md:h-24 flex-shrink-0 bg-slate-50 rounded-2xl flex items-center justify-center border border-dashed border-slate-200">
                                    <i data-lucide="image" class="w-6 h-6 text-slate-300"></i>
                                </div>
                            <?php endif; ?>

                            <div class="flex-grow">
                                <h4 class="font-bold text-slate-900 leading-tight mb-1"><?= $pres['name']; ?></h4>
                                <p class="text-amber-600 font-bold text-xs uppercase tracking-wide"><?= $pres['instance']; ?></p>
                                <p class="text-slate-400 text-[10px] mt-2 italic">Tahun: <?= $pres['start_year'] ?? '-'; ?></p>
                            </div>
                        </div>
                        
                        <div class="absolute top-4 right-4 md:relative md:top-0 md:right-0">
                            <form action="<?= BASEURL; ?>/profile/deletePrestation/<?= $pres['id']; ?>" method="POST" onsubmit="return confirm('Hapus prestasi ini?')">
                                <button type="submit" class="p-2.5 bg-red-50 text-red-500 rounded-xl lg:opacity-0 lg:group-hover:opacity-100 transition shadow-sm border border-red-100">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'modals.php'; ?>

<script>
    function openModal(id) {
        if(id){
            console.log(id)
            console.log(document.getElementById(id))
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }else{
            console.error("Modal ID not found");
        }
    }
    function closeModal(id) { 
        if(id){
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = 'auto';
        }else{
            console.error("Modal ID not found");
        }
    }
    // Inisialisasi Lucide
    lucide.createIcons();
</script>