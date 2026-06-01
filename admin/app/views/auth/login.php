<div class="w-full max-w-md">
    <div class="bg-slate-800/50 border border-white/10 p-10 rounded-[40px] shadow-2xl backdrop-blur-md">
        <div class="text-center mb-10">
            <div class="w-16 h-16 bg-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-amber-500/20">
                <i data-lucide="shield-check" class="w-8 h-8 text-slate-900"></i>
            </div>
            <h1 class="text-3xl font-black text-white tracking-tighter">Welcome Back</h1>
            <p class="text-slate-400 font-medium mt-2">Admin Control Center</p>
        </div>

        <form action="<?= BASEURL; ?>/auth/process" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2 ml-1">Email Address</label>
                <div class="relative">
                    <input type="email" name="email" required
                        class="w-full bg-slate-900 border border-white/5 rounded-2xl px-6 py-4 text-white placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all"
                        placeholder="name@example.com">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" required
                        class="w-full bg-slate-900 border border-white/5 rounded-2xl px-6 py-4 text-white placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-amber-500 hover:bg-amber-400 text-slate-900 font-black py-4 rounded-2xl shadow-xl shadow-amber-500/10 transition-all active:scale-[0.98] flex items-center justify-center gap-2 mt-4">
                Sign In
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </button>
        </form>
    </div>
</div>