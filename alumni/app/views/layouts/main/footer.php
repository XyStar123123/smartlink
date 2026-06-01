</main>

<footer class="bg-white border-t border-slate-200 py-12 mt-auto">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10 text-center md:text-left">
            <div class="space-y-4">
                <div class="flex items-center justify-center md:justify-start gap-2 text-slate-900">
                    <div class="brand-gradient p-1.5 rounded-lg">
                        <i data-lucide="zap" class="text-white w-4 h-4 fill-white"></i>
                    </div>
                    <span class="text-xl font-black">SMARTLINK</span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed">Platform ekosistem alumni untuk berbagi peluang, diskusi teknis, dan mempererat koneksi antar angkatan.</p>
            </div>
            <div class="flex flex-col gap-3 text-sm font-semibold text-slate-400">
                <a href="<?= BASEURL; ?>/help/guidelines" class="hover:text-amber-600 transition">Panduan Komunitas</a>
                <a href="<?= BASEURL; ?>/help/privacy" class="hover:text-amber-600 transition">Kebijakan Privasi</a>
                <a href="<?= BASEURL; ?>/help" class="hover:text-amber-600 transition">Pusat Bantuan</a>
            </div>
            <div class="flex justify-center md:justify-end gap-4">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-amber-500 hover:text-white transition cursor-pointer">
                    <i data-lucide="instagram" class="w-5 h-5"></i>
                </div>
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-amber-500 hover:text-white transition cursor-pointer">
                    <i data-lucide="brand-linkedin" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="pt-8 border-t border-slate-100 text-center">
            <p class="text-xs font-bold text-slate-400 tracking-widest uppercase">&copy; 2026 SMARTLINK ECOSYSTEM. BUILD WITH PASSION.</p>
        </div>
    </div>
</footer>

<script>
    const menuBtn = document.getElementById('mobile-menu-btn');
    const sidebar = document.getElementById('mobile-sidebar');
    const body = document.body;
    let isOpen = false;

    function toggleMenu() {
        isOpen = !isOpen;
        
        if (isOpen) {
            sidebar.classList.remove('translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            body.style.overflow = 'hidden';
            // Ubah icon ke X (Lucide icon swap)
            menuBtn.innerHTML = '<i data-lucide="x" class="w-7 h-7"></i>';
        } else {
            sidebar.classList.add('translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            body.style.overflow = 'auto';
            // Ubah icon kembali ke menu
            menuBtn.innerHTML = '<i data-lucide="menu" class="w-7 h-7"></i>';
        }
        lucide.createIcons(); // Re-render icons
    }

    menuBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);

    // Inisialisasi awal Lucide Icons
    window.lucide.createIcons();
</script>
</body>
</html>