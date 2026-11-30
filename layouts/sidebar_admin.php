<aside class="fixed top-0 left-0 h-full w-64 bg-slate-900/80 backdrop-blur-xl border-r border-white/10 z-50 flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.3)]">
    <div class="h-20 flex items-center justify-center border-b border-white/10 bg-black/20">
        <h1 class="text-2xl font-mono font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-pink-500 tracking-wider">
            ARAHMASA
            <span class="text-[10px] block text-slate-500 font-sans tracking-normal text-center mt-1">ADMIN CONSOLE</span>
        </h1>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <?php 
        function isActive($page) {
            $current = basename($_SERVER['PHP_SELF']);
            // Style: Border kiri menyala + Background gradient halus
            return $current == $page 
                ? 'bg-gradient-to-r from-cyan-500/20 to-transparent border-l-4 border-cyan-400 text-cyan-300' 
                : 'text-slate-400 hover:text-white hover:bg-white/5 border-l-4 border-transparent';
        }
        ?>

        <p class="px-4 text-[10px] font-bold text-slate-600 uppercase tracking-widest mb-2 font-mono">Main Menu</p>
        
        <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium transition-all duration-300 <?= isActive('index.php') ?>">
            <span class="mr-3 text-lg">📊</span> Dashboard
        </a>

        <p class="px-4 text-[10px] font-bold text-slate-600 uppercase tracking-widest mt-6 mb-2 font-mono">Knowledge Base</p>
        
        <a href="minat.php" class="flex items-center px-4 py-3 text-sm font-medium transition-all duration-300 <?= isActive('minat.php') ?>">
            <span class="mr-3 text-lg">🎯</span> Data Minat
        </a>
        <a href="gejala.php" class="flex items-center px-4 py-3 text-sm font-medium transition-all duration-300 <?= isActive('gejala.php') ?>">
            <span class="mr-3 text-lg">🧩</span> Data Gejala
        </a>
        <a href="rules.php" class="flex items-center px-4 py-3 text-sm font-medium transition-all duration-300 <?= isActive('rules.php') ?>">
            <span class="mr-3 text-lg">⚖️</span> Rules & Bobot
        </a>

        <p class="px-4 text-[10px] font-bold text-slate-600 uppercase tracking-widest mt-6 mb-2 font-mono">System</p>

        <a href="../logout.php" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:bg-red-500/10 border-l-4 border-transparent hover:border-red-500 transition-all">
            <span class="mr-3 text-lg">🚪</span> Logout
        </a>
    </nav>

    <div class="p-4 border-t border-white/10 bg-black/20">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-cyan-500 p-[1px]">
                <div class="w-full h-full rounded-full bg-slate-900 flex items-center justify-center font-bold text-white text-xs">
                    ADM
                </div>
            </div>
            <div>
                <p class="text-sm font-bold text-white"><?= substr($_SESSION['nama'], 0, 15) ?></p>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <p class="text-[10px] text-slate-400 font-mono">ONLINE</p>
                </div>
            </div>
        </div>
    </div>
</aside>