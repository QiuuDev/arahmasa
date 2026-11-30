<?php
require_once 'config/database.php';
require_once 'functions/auth.php';
checkLogin(); 
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'layouts/head.php'; ?>

<style>
    @keyframes scan {
        0% { top: 0%; opacity: 0; }
        15% { opacity: 1; }
        85% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }
    .scanner-line {
        position: absolute;
        width: 100%;
        height: 3px;
        background: #00ffaa;
        box-shadow: 0 0 15px #00ffaa, 0 0 30px #00ffaa;
        animation: scan 3s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        z-index: 20;
    }
    /* Membuat gambar sedikit kebiruan agar menyatu dengan background */
    .cyber-filter {
        filter: contrast(1.1) brightness(0.9) sepia(0.2) hue-rotate(180deg);
        transition: filter 0.5s ease;
    }
    .glass-card:hover .cyber-filter {
        filter: contrast(1) brightness(1) sepia(0) hue-rotate(0deg); /* Normal saat di-hover */
    }
</style>

<body class="bg-slate-900 text-white overflow-x-hidden flex flex-col min-h-screen selection:bg-pink-500 selection:text-white">

    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1515630278258-407f66498911?q=80&w=2069&auto=format&fit=crop" 
             class="w-full h-full object-cover opacity-20 mix-blend-overlay" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/95 to-slate-900/80"></div>
    </div>

    <div class="fixed top-20 right-0 w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[120px] opacity-40 animate-pulse-slow z-0 pointer-events-none"></div>
    <div class="fixed bottom-0 -left-20 w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[100px] opacity-30 z-0 pointer-events-none"></div>

    <?php include 'layouts/navbar.php'; ?>

    <main class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between flex-grow pt-32 md:pt-10 pb-24">
        
        <div class="w-full md:w-1/2 space-y-8 z-20">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-pink-500/30 bg-pink-500/10 backdrop-blur-md shadow-[0_0_15px_rgba(236,72,153,0.3)]">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-pink-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-pink-500"></span>
                </span>
                <h2 class="text-pink-300 font-mono tracking-[0.2em] text-xs font-bold">SYSTEM READY</h2>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-bold font-mono leading-tight tracking-tight">
                TEMUKAN <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-white to-pink-500 filter drop-shadow-[0_0_20px_rgba(236,72,153,0.4)]">
                    MASA DEPAN
                </span>
                <br> KAMU.
            </h1>
            
            <div class="border-l-4 border-cyan-500 pl-6 py-2 bg-gradient-to-r from-cyan-500/10 to-transparent rounded-r-xl max-w-lg backdrop-blur-sm">
                <p class="text-slate-300 text-lg leading-relaxed font-light">
                    Menggunakan algoritma <b class="text-white font-bold">Certainty Factor</b> untuk menganalisis potensi minat dan bakatmu secara presisi.
                </p>
            </div>

            <div class="flex flex-wrap gap-5 pt-4">
                <a href="diagnosa.php" class="relative group px-8 py-4 bg-pink-600 hover:bg-pink-700 text-white font-bold font-mono rounded-lg transition-all shadow-[0_0_20px_rgba(236,72,153,0.5)] hover:shadow-[0_0_40px_rgba(236,72,153,0.7)] hover:-translate-y-1 overflow-hidden">
                    <span class="relative z-10 flex items-center gap-2">
                        MULAI DIAGNOSA 
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:translate-x-1 transition-transform">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </span>
                    <div class="absolute inset-0 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/20 to-transparent z-0"></div>
                </a>
                
                <a href="riwayat.php" class="px-8 py-4 border border-cyan-500/30 text-cyan-400 hover:text-white hover:bg-cyan-500/10 hover:border-cyan-400 font-bold font-mono rounded-lg transition-all backdrop-blur-sm">
                    RIWAYAT TES
                </a>
            </div>
        </div>

        <div class="w-full md:w-1/2 flex justify-center items-end mt-12 md:mt-0 relative h-[500px]">
            
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[450px] h-[450px] border-[1px] border-cyan-500/20 rounded-full animate-[spin_20s_linear_infinite]"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[380px] h-[380px] border-[1px] border-pink-500/20 rounded-full animate-[spin_15s_linear_infinite_reverse]"></div>
            
            <div class="relative z-10 p-2 bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 shadow-2xl transform transition duration-500 hover:scale-[1.02] group">
                
                <div class="relative rounded-xl overflow-hidden w-[350px] h-[450px]">
                    
                    <div class="scanner-line"></div>
                    
                    <img src="img/foto.jpg" 
                         class="w-full h-full object-cover cyber-filter"
                         alt="Future Talent Analysis">
                    
                    <div class="absolute inset-0 bg-[linear-gradient(rgba(16,185,129,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(16,185,129,0.1)_1px,transparent_1px)] bg-[size:40px_40px] opacity-20 pointer-events-none"></div>

                    <div class="absolute bottom-0 left-0 w-full h-40 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>

                    <div class="absolute bottom-6 left-6 right-6 glass-card p-4 rounded-xl border-l-4 border-pink-500 bg-black/60 backdrop-blur-md flex items-center gap-3">
                        <div class="relative">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center font-bold text-white shadow-lg">
                                AI
                            </div>
                            <span class="absolute -top-1 -right-1 flex h-3 w-3">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                        </div>
                        <div>
                            <p class="text-[10px] text-cyan-300 font-mono tracking-wider uppercase">ANALYSIS ENGINE</p>
                            <p class="text-sm font-bold text-white">Certainty Factor</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>

</body>
</html>