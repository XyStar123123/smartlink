<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul'] ?? 'SmartLink'; ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-dark-surface { background-color: #0f172a; }
        .brand-gradient { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
        .hero-photo {
            background-image:
                linear-gradient(90deg, rgba(15, 23, 42, 0.92), rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.22)),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1800&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="min-h-screen bg-[#f8fafc] text-slate-900">
<nav class="fixed top-0 inset-x-0 z-50 bg-slate-950/92 text-white border-b border-white/10 backdrop-blur">
    <div class="max-w-7xl mx-auto px-6">
        <div class="h-20 flex items-center justify-between gap-6">
            <a href="<?= BASEURL; ?>" class="flex items-center gap-3">
                <div class="brand-gradient p-2.5 rounded-xl rotate-3 shadow-lg shadow-amber-500/20">
                    <i data-lucide="zap" class="text-white w-6 h-6 fill-white"></i>
                </div>
                <span class="text-2xl font-extrabold tracking-tighter">SMART<span class="text-amber-500">LINK</span></span>
            </a>

            <div class="hidden md:flex items-center gap-1 text-sm font-bold">
                <a href="#features" class="px-4 py-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition">Fitur</a>
                <a href="#pathways" class="px-4 py-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition">Akses</a>
                <a href="#community" class="px-4 py-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition">Komunitas</a>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                <a href="<?= ALUMNI_URL; ?>/auth" class="px-4 py-2.5 rounded-xl border border-white/15 text-sm font-bold hover:bg-white/10 transition">Masuk Alumni</a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-300 hover:text-white transition">
                <i data-lucide="menu" class="w-7 h-7"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-slate-950">
        <div class="px-6 py-5 space-y-3">
            <a href="#features" class="block py-3 font-bold text-slate-300">Fitur</a>
            <a href="#pathways" class="block py-3 font-bold text-slate-300">Akses</a>
            <a href="#community" class="block py-3 font-bold text-slate-300">Komunitas</a>
            <div class="grid grid-cols-2 gap-3 pt-3">
                <a href="<?= ALUMNI_URL; ?>/auth" class="text-center py-3 rounded-xl border border-white/15 text-sm font-bold">Masuk</a>
                <a href="<?= ALUMNI_URL; ?>/auth/register" class="text-center py-3 rounded-xl brand-gradient text-sm font-black">Daftar</a>
            </div>
        </div>
    </div>
</nav>

<main>
