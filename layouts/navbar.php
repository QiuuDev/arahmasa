<?php
// Cek halaman aktif untuk styling menu
function isNavActive($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return $current == $page ? 'text-cyan-400 border-b-2 border-cyan-400' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-pink-500 transition-all';
}
?>

<nav class="fixed top-0 left-0 w-full z-50 glass-card border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-20">
            
            <div class="flex-shrink-0 flex items-center">
                <a href="index.php" class="text-2xl font-mono font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-cyan-400 tracking-wider">
                    ARAH<span class="text-white">MASA</span>
                </a>
            </div>

            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-8 font-mono text-sm">
                    <a href="index.php" class="<?= isNavActive('index.php') ?> px-3 py-4">BERANDA</a>
                    <a href="diagnosa.php" class="<?= isNavActive('diagnosa.php') ?> px-3 py-4">TES MINAT</a>
                    <a href="riwayat.php" class="<?= isNavActive('riwayat.php') ?> px-3 py-4">RIWAYAT</a>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs text-slate-400">Selamat Datang,</p>
                    <p class="text-sm font-bold text-pink-400"><?= $_SESSION['nama'] ?? 'Guest' ?></p>
                </div>
                <a href="logout.php" class="px-4 py-2 rounded-full border border-pink-500 text-pink-500 hover:bg-pink-500 hover:text-white transition text-xs font-bold uppercase tracking-wider">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="h-20"></div>