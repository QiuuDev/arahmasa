<?php
require_once 'config/database.php';
require_once 'functions/auth.php';
redirectIfLoggedIn();

// Logika Register Tetap Sama
$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    
    if($check->get_result()->num_rows > 0){
        $error = "Username sudah dipakai!";
    } else {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'siswa';
        $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $username, $pass_hash, $role);
        if ($stmt->execute()) { $success = "Akun berhasil dibuat!"; } 
        else { $error = "Gagal membuat akun."; }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<?php include 'layouts/head.php'; ?>
<body class="flex items-center justify-center min-h-screen bg-slate-900 selection:bg-cyan-500 selection:text-white overflow-hidden">

    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1515630278258-407f66498911?q=80&w=2069&auto=format&fit=crop" 
             class="w-full h-full object-cover opacity-30 mix-blend-overlay" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/90 to-slate-900/60"></div>
    </div>

    <div class="fixed bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[120px] animate-pulse-slow"></div>

    <div class="w-full max-w-lg relative z-10 px-6">
        <div class="glass-card p-8 rounded-2xl border border-white/10 shadow-[0_0_50px_rgba(0,0,0,0.5)] backdrop-blur-xl relative">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-pink-500 to-transparent opacity-70"></div>

            <div class="text-center mb-8">
                <h1 class="text-3xl font-mono font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-pink-500 tracking-wider">
                    Registrasi Akun
                </h1>
                <p class="text-slate-400 text-xs mt-2 font-mono uppercase tracking-[0.2em]">Bergabung dengan ArahMasa</p>
            </div>

            <?php if($error): ?>
                <div class="mb-4 p-3 bg-red-500/10 border border-red-500/50 text-red-200 text-xs rounded text-center">⚠️ <?= $error ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="mb-4 p-6 bg-emerald-500/10 border border-emerald-500/50 text-emerald-200 rounded-lg text-center">
                    <div class="text-3xl mb-2">✅</div>
                    <p class="font-bold">Registrasi Sukses!</p>
                    <a href="login.php" class="inline-block mt-4 px-6 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-bold transition shadow-lg text-sm">LOGIN SEKARANG</a>
                </div>
            <?php else: ?>

            <form method="POST" class="space-y-4">
                <div class="group">
                    <label class="block text-pink-300 text-[10px] font-mono uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <input type="text" name="nama" class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-lg focus:ring-pink-500 focus:border-pink-500 block w-full p-3 pl-10 transition-all shadow-inner" placeholder="Masukkan Nama Lengkap" required>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>
                </div>
                <div class="group">
                    <label class="block text-pink-300 text-[10px] font-mono uppercase tracking-wider mb-2">Username Pengguna</label>
                    <div class="relative">
                        <input type="text" name="username" class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-lg focus:ring-pink-500 focus:border-pink-500 block w-full p-3 pl-10 transition-all shadow-inner" placeholder="Masukkan Username" required>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>
                </div>
                <div class="group">
                    <label class="block text-pink-300 text-[10px] font-mono uppercase tracking-wider mb-2">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-lg focus:ring-pink-500 focus:border-pink-500 block w-full p-3 pl-10 transition-all shadow-inner" placeholder="••••••••" required>
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" /></svg>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full py-3.5 mt-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white font-bold font-mono text-sm rounded-lg shadow-[0_0_20px_rgba(236,72,153,0.4)] transition-all transform hover:scale-[1.02]">
                    DAFTARKAN DATA &rarr;
                </button>
            </form>

            <div class="mt-8 text-center border-t border-white/5 pt-6">
                <p class="text-slate-500 text-xs">Sudah punya akun?</p>
                <a href="login.php" class="inline-block mt-2 text-pink-400 hover:text-pink-300 text-sm font-bold transition hover:underline decoration-pink-500/50 underline-offset-4">
                    Login Disini
                </a>
            </div>

            <?php endif; ?>
        </div>
        <p class="text-center text-slate-600 text-[10px] font-mono mt-6">SECURE CONNECTION // ENCRYPTED</p>
    </div>

</body>
</html>