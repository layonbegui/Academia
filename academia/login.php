<?php

include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);


    $query_personal = $conn->query("SELECT * FROM personais WHERE email = '$email' AND senha = '$senha'");
    
    if ($query_personal && $query_personal->num_rows > 0) {
        $_SESSION['personal'] = $query_personal->fetch_assoc();
        header("Location: admin.php");
        exit();
    }

    $query_aluno = $conn->query("SELECT * FROM alunos WHERE email = '$email' AND senha = '$senha'");
    
    if ($query_aluno && $query_aluno->num_rows > 0) {
        $_SESSION['aluno'] = $query_aluno->fetch_assoc();
        header("Location: dashboard.php");
        exit();
    }

    $erro = "ACESSO NEGADO: CREDENCIAIS INVÁLIDAS.";
}
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login | IRON FIT PERFORMANCE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #09090b; color: #f4f4f5; overflow-x: hidden; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        .auth-card {
            background: linear-gradient(145deg, #111113 0%, #09090b 100%);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .input-tech {
            background: #050505 !important;
            border: 1px solid #18181b;
            transition: all 0.4s ease;
        }

        .input-tech:focus {
            border-color: #f97316;
            box-shadow: 0 0 30px rgba(249, 115, 22, 0.05);
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.02;
            pointer-events: none;
            z-index: 9999;
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-6 antialiased">

    <div class="max-w-md w-full auth-card p-12 pb-24 rounded-[4rem] shadow-2xl relative overflow-hidden">
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500/5 rounded-full blur-[60px]"></div>
        
        <header class="text-center mb-12 relative z-10">
            <div class="inline-block w-14 h-14 bg-orange-500 rounded-2xl rotate-45 flex items-center justify-center mb-8 shadow-2xl shadow-orange-500/20">
                <div class="-rotate-45 font-brutal text-black text-xl italic">IF</div>
            </div>
            <h1 class="text-4xl font-brutal uppercase italic tracking-tighter">IRON <span class="text-orange-500">ACCESS</span></h1>
            <p class="text-zinc-600 text-[9px] font-black uppercase tracking-[0.5em] mt-4 italic">Security Terminal v18.2</p>
        </header>

        <?php if (isset($erro)): ?>
            <div class="bg-red-600/10 border border-red-600/20 text-red-500 p-5 rounded-2xl text-[9px] font-black uppercase mb-8 text-center italic tracking-widest relative z-10">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6 relative z-10">
            <div class="space-y-2">
                <label class="text-[9px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Identificação de E-mail</label>
                <input type="email" name="email" placeholder="USUARIO@EMAIL.COM" required 
                    class="input-tech w-full p-6 rounded-2xl text-[11px] font-black text-white outline-none italic tracking-widest uppercase">
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center ml-4 mr-4">
                    <label class="text-[9px] font-black uppercase text-zinc-600 tracking-widest italic">Senha</label>
                    <a href="https://wa.me/5544999999999?text=Olá, esqueci minha senha da Iron Fit. Meu e-mail é: " 
                       target="_blank" class="text-[8px] text-orange-500/50 hover:text-orange-500 font-black uppercase tracking-widest transition italic">Esqueci a Senha?</a>
                </div>
                <input type="password" name="senha" placeholder="********" required 
                    class="input-tech w-full p-6 rounded-2xl text-[11px] font-black text-white outline-none italic tracking-widest">
            </div>

            <button type="submit" class="group relative w-full overflow-hidden bg-orange-500 p-7 rounded-2xl transition-all hover:bg-white active:scale-[0.98] shadow-2xl shadow-orange-500/20 mt-4">
                <div class="absolute inset-0 w-0 bg-white transition-all duration-500 ease-out group-hover:w-full"></div>
                <span class="relative z-10 text-black font-brutal uppercase text-xs tracking-[0.3em] italic">Autenticar Entrada</span>
            </button>
        </form>

        <div class="mt-16 text-center pt-8 border-t border-zinc-900 relative z-10">
            <a href="index.php" class="text-zinc-800 text-[8px] font-black uppercase tracking-[0.5em] hover:text-white transition italic">← Retornar à Base</a>
        </div>
    </div>

    <footer class="mt-12 text-center opacity-10 relative z-[100]">
        <p class="text-[8px] font-brutal uppercase tracking-[1em] italic">Launchcode Performance Systems</p>
    </footer>

</body>
</html>