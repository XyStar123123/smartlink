<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?> - SmartLink Docs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .brand-gradient { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 h-full">

<nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="<?= BASEURL; ?>" class="flex items-center gap-2">
            <div class="brand-gradient p-1.5 rounded-lg">
                <i data-lucide="zap" class="text-white w-4 h-4 fill-white"></i>
            </div>
            <span class="text-lg font-black tracking-tighter">SMARTLINK <span class="text-slate-400 font-medium">DOCS</span></span>
        </a>
        <a href="<?= BASEURL; ?>" class="text-sm font-bold text-slate-500 hover:text-amber-600 flex items-center gap-2">
            Kembali ke Beranda <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
    <aside class="lg:col-span-3 pt-10 pb-20 sticky top-16 h-[calc(100vh-64px)] overflow-y-auto border-r border-slate-100 hidden lg:block">
        <div class="space-y-8">
            <div>
                <h5 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4">Informasi Utama</h5>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= BASEURL; ?>/help/guidelines" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition <?= $data['judul'] == 'Panduan Komunitas' ? 'bg-amber-50 text-amber-600' : 'text-slate-600 hover:bg-slate-50' ?>">
                            <i data-lucide="book-open" class="w-4 h-4"></i> Panduan Komunitas
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>/help/privacy" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition <?= $data['judul'] == 'Kebijakan Privasi' ? 'bg-amber-50 text-amber-600' : 'text-slate-600 hover:bg-slate-50' ?>">
                            <i data-lucide="shield-check" class="w-4 h-4"></i> Kebijakan Privasi
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASEURL; ?>/help" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition <?= $data['judul'] == 'Pusat Bantuan' ? 'bg-amber-50 text-amber-600' : 'text-slate-600 hover:bg-slate-50' ?>">
                            <i data-lucide="help-circle" class="w-4 h-4"></i> Pusat Bantuan
                        </a>
                    </li>
                </ul>
            </div>

            <div class="p-6 bg-slate-900 rounded-[32px] text-white relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-xs font-bold text-amber-500 mb-2">Butuh bantuan lain?</p>
                    <p class="text-[11px] text-slate-400 leading-relaxed mb-4">Hubungi admin melalui email jika kendala belum teratasi.</p>
                    <a href="mailto:admin@smartlink.id" class="text-xs font-black border-b-2 border-amber-500 pb-1 hover:text-amber-500 transition">Hubungi Support</a>
                </div>
                <i data-lucide="message-square" class="absolute -bottom-2 -right-2 w-16 h-16 text-slate-800 rotate-12 group-hover:scale-110 transition"></i>
            </div>
        </div>
    </aside>

    <main class="lg:col-span-9 pt-10 pb-20">