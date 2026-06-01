<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul'] ?? 'Smartlink'; ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dark-surface { background-color: #0f172a; }
        .brand-gradient { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
    </style>
</head>
<body class="flex flex-col h-full bg-[#f8fafc] text-slate-900">
<?php Flasher::flash(); ?>
<nav class="bg-dark-surface text-white sticky top-0 z-50 shadow-lg shadow-slate-900/10">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex justify-between items-center h-20">

            <!-- Brand -->
            <div class="flex items-center gap-3 relative z-[60]">
                <div class="brand-gradient p-2.5 rounded-xl rotate-3">
                    <i data-lucide="zap" class="text-white w-6 h-6 fill-white"></i>
                </div>
                <span class="text-2xl font-extrabold tracking-tighter">SMART<span class="text-amber-500">LINK</span></span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1">
                <?php $menus = [
                    'Beranda' => '',
                    'Forum' => '/forum',
                    'Peta Kerja' => '/job',
                    'Direktori' => '/alumni'
                ];
                foreach($menus as $label => $path) : ?>
                    <a href="<?= BASEURL . $path; ?>"
                       class="px-4 py-2 rounded-lg transition <?= Nav::fontStyle($data['judul'], $label); ?> <?= Nav::isActive($data['judul'], $label); ?>">
                        <?= $label; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-4">

                <!-- Desktop: Avatar + Dropdown -->
                <div class="hidden md:block relative" id="avatar-wrapper">
                    <button onclick="toggleAvatarMenu()" class="group focus:outline-none">
                        <div class="w-10 h-10 rounded-full border-2 border-amber-500 p-0.5 transition-transform group-hover:scale-105">
                            <div class="w-full h-full bg-slate-700 rounded-full flex items-center justify-center">
                                <span class="text-xs font-black text-amber-500 uppercase">
                                    <?= substr(trim($data['user']['name'] ?? 'U'), 0, 1); ?>
                                </span>
                            </div>
                        </div>
                    </button>

                    <!-- Dropdown -->
                    <div id="avatar-menu"
                         style="display:none;"
                         class="absolute right-0 mt-3 w-52 bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-700">
                            <p class="text-xs text-slate-400 font-medium">Masuk sebagai</p>
                            <p class="text-sm font-black text-white truncate"><?= htmlspecialchars($data['user']['name'] ?? ''); ?></p>
                        </div>
                        <a href="<?= BASEURL; ?>/profile"
                           class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-300 hover:bg-slate-700 hover:text-white transition">
                            <i data-lucide="user" class="w-4 h-4" style="pointer-events:none;"></i>
                            Profil Saya
                        </a>
                        <a href="<?= BASEURL; ?>/auth/logout"
                           class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition">
                            <i data-lucide="log-out" class="w-4 h-4" style="pointer-events:none;"></i>
                            Keluar
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-300 hover:text-white transition-colors relative z-[60]">
                    <i data-lucide="menu" id="menu-icon" class="w-7 h-7"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="mobile-overlay" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-[55] opacity-0 pointer-events-none transition-opacity duration-300 md:hidden"></div>

    <!-- MOBILE SIDEBAR PANEL -->
    <div id="mobile-sidebar" class="fixed top-0 right-0 bottom-0 w-[280px] bg-dark-surface z-[56] translate-x-full transition-transform duration-300 ease-in-out md:hidden border-l border-slate-800 shadow-2xl">
        <div class="flex flex-col h-full p-8 pt-24 gap-4">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2">Main Navigation</p>

            <a href="<?= BASEURL; ?>" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-800/50 text-white font-bold">
                <i data-lucide="home" class="w-5 h-5 text-amber-500"></i> Beranda
            </a>
            <a href="<?= BASEURL; ?>/forum" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-colors">
                <i data-lucide="message-square" class="w-5 h-5 text-slate-400"></i> Forum
            </a>
            <a href="<?= BASEURL; ?>/job" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-colors">
                <i data-lucide="map" class="w-5 h-5 text-slate-400"></i> Peta Kerja
            </a>
            <a href="<?= BASEURL; ?>/alumni" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-800 transition-colors">
                <i data-lucide="users" class="w-5 h-5 text-slate-400"></i> Direktori
            </a>

            <div class="mt-auto pt-6 border-t border-slate-800 space-y-2">
                <a href="<?= BASEURL; ?>/profile" class="flex items-center gap-4 p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-500">
                    <div class="w-8 h-8 rounded-full bg-amber-500 text-slate-900 flex items-center justify-center font-black text-xs flex-shrink-0">
                        <?= substr(trim($data['user']['name'] ?? 'U'), 0, 1); ?>
                    </div>
                    <span class="font-bold"><?= htmlspecialchars($data['user']['name'] ?? 'Profil Saya'); ?></span>
                </a>
                <a href="<?= BASEURL; ?>/auth/logout"
                   class="flex items-center gap-4 p-4 rounded-2xl hover:bg-rose-500/10 transition text-rose-400 font-bold">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow max-w-6xl w-full mx-auto px-6 py-10">

<script>
// Avatar dropdown
function toggleAvatarMenu() {
    var menu = document.getElementById('avatar-menu');
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', function(e) {
    var wrapper = document.getElementById('avatar-wrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        document.getElementById('avatar-menu').style.display = 'none';
    }
});

// Mobile sidebar (kode asli kamu)
var btn   = document.getElementById('mobile-menu-btn');
var panel = document.getElementById('mobile-sidebar');
var overlay = document.getElementById('mobile-overlay');

btn.addEventListener('click', function() {
    var isOpen = !panel.classList.contains('translate-x-full');
    if (isOpen) {
        panel.classList.add('translate-x-full');
        overlay.classList.remove('opacity-100', 'pointer-events-auto');
        overlay.classList.add('opacity-0', 'pointer-events-none');
    } else {
        panel.classList.remove('translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        overlay.classList.add('opacity-100', 'pointer-events-auto');
    }
});
overlay.addEventListener('click', function() {
    panel.classList.add('translate-x-full');
    overlay.classList.remove('opacity-100', 'pointer-events-auto');
    overlay.classList.add('opacity-0', 'pointer-events-none');
});
</script>