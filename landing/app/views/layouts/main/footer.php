</main>

<footer class="bg-white border-t border-slate-200 py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-slate-900">
                    <div class="brand-gradient p-1.5 rounded-lg">
                        <i data-lucide="zap" class="text-white w-4 h-4 fill-white"></i>
                    </div>
                    <span class="text-xl font-black">SMARTLINK</span>
                </div>
                <p class="text-sm text-slate-500 max-w-md">Pintu depan SmartLink untuk alumni, forum, peta kerja, dan panel pengelola.</p>
            </div>

            <div class="flex flex-wrap gap-3 text-sm font-bold">
                <a href="<?= ALUMNI_URL; ?>/help/guidelines" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-amber-500 hover:text-white transition">Panduan</a>
                <a href="<?= ALUMNI_URL; ?>/help/privacy" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-amber-500 hover:text-white transition">Privasi</a>
                <a href="<?= ADMIN_URL; ?>/auth" class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800 transition">Admin</a>
            </div>
        </div>

        <div class="pt-8 mt-8 border-t border-slate-100">
            <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">&copy; 2026 SMARTLINK ECOSYSTEM.</p>
        </div>
    </div>
</footer>

<script>
    var mobileMenuBtn = document.getElementById('mobile-menu-btn');
    var mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });

    window.lucide.createIcons();
</script>
</body>
</html>
