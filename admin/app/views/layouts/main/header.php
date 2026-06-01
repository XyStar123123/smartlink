<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | GradLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

<div class="flex min-h-screen">
    <aside class="w-72 bg-slate-900 text-white flex flex-col sticky top-0 h-screen shadow-2xl z-50">
        <div class="p-8 flex-none">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <i data-lucide="layout-dashboard" class="w-6 h-6 text-slate-900"></i>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase">GradLink <span class="text-amber-500">Admin</span></span>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-6 space-y-2 custom-sidebar-scroll">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-4 mt-2 px-4">Main Menu</p>

            <a href="<?= BASEURL; ?>/alumni" 
            class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Alumni'); ?>">
                <i data-lucide="users" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Alumni'); ?>">Kelola Alumni</span>
            </a>
            
            <a href="<?= BASEURL; ?>/report" 
            class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Laporan'); ?>">
                <i data-lucide="message-square-warning" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Laporan'); ?>">Laporan</span>
            </a>

            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-4 mt-6 px-4">Karier & Skill</p>

            <a href="<?= BASEURL; ?>/job" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Peta Kerja'); ?>">
                <i data-lucide="briefcase" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Peta Kerja'); ?>">Lowongan Kerja</span>
            </a>

            <a href="<?= BASEURL; ?>/jobskill" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Skill Perusahaan'); ?>">
                <i data-lucide="building-2" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Skill Perusahaan'); ?>">Skill Lowongan</span>
            </a>

            <a href="<?= BASEURL; ?>/skill" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Master Skill'); ?>">
                <i data-lucide="zap" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Master Skill'); ?>">Daftar Skill</span>
            </a>

            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-4 mt-6 px-4">Akademik</p>

            <a href="<?= BASEURL; ?>/major" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Jurusan'); ?>">
                <i data-lucide="graduation-cap" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Jurusan'); ?>">Jurusan</span>
            </a>

            <a href="<?= BASEURL; ?>/education" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Riwayat Pendidikan'); ?>">
                <i data-lucide="book-open" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Riwayat Pendidikan'); ?>">Edukasi Alumni</span>
            </a>

            <a href="<?= BASEURL; ?>/experience" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Pengalaman Kerja'); ?>">
                <i data-lucide="history" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Pengalaman Kerja'); ?>">Pengalaman</span>
            </a>

            <a href="<?= BASEURL; ?>/prestation" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Prestasi'); ?>">
                <i data-lucide="trophy" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Prestasi'); ?>">Prestasi</span>
            </a>

            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-4 mt-6 px-4">Interaksi Forum</p>

            <a href="<?= BASEURL; ?>/forumcategory" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Kategori Forum'); ?>">
                <i data-lucide="tag" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Kategori Forum'); ?>">Kategori Forum</span>
            </a>

            <a href="<?= BASEURL; ?>/forum" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Forum Diskusi'); ?>">
                <i data-lucide="message-square" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Forum Diskusi'); ?>">Diskusi</span>
            </a>

            <a href="<?= BASEURL; ?>/comment" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all <?= Nav::isActive($data['title'], 'Manajemen Komentar'); ?>">
                <i data-lucide="message-circle" class="w-5 h-5"></i> 
                <span class="<?= Nav::fontStyle($data['title'], 'Manajemen Komentar'); ?>">Komentar</span>
            </a>
            
            <div class="h-8"></div>
        </nav>

        <div class="p-8 border-t border-white/5 flex-none">
            <a href="<?= BASEURL; ?>/auth/logout" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-rose-400 hover:bg-rose-500/10 font-bold transition-all">
                <i data-lucide="log-out" class="w-5 h-5"></i> Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 p-10">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-2xl font-black tracking-tight text-slate-900"><?= $data['title']; ?></h2>
                <p class="text-slate-400 text-sm font-medium">Panel Manajemen Ekosistem Alumni</p>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-black text-slate-900"><?= $_SESSION['admin_username'] ?? 'Admin'; ?></p>
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest text-right">Super Administrator</p>
                </div>
                <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center shadow-sm">
                    <i data-lucide="user" class="w-6 h-6 text-slate-400"></i>
                </div>
            </div>
        </header>

        <?php Flasher::flash(); ?>