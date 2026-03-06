<?php
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Controle Master | Layon Begui</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #f4f4f5; overflow-y: auto; min-height: 100vh; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        .master-card {
            background: linear-gradient(145deg, #0f0f11 0%, #050505 100%);
            border: 1px solid rgba(249, 115, 22, 0.1);
        }

        .input-master {
            background: #000000 !important;
            border: 1px solid #111111;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-master:focus {
            border-color: #f97316;
            box-shadow: 0 0 40px rgba(249, 115, 22, 0.03);
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.04;
            pointer-events: none;
            z-index: 9999;
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center p-6 antialiased">

    <div class="max-w-sm w-full master-card p-10 pb-20 rounded-[4rem] shadow-[0_0_100px_rgba(0,0,0,1)] relative overflow-hidden my-6">
        
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-orange-500/5 rounded-full blur-[60px]"></div>
        
        <header class="text-center mb-12 relative z-10">
            <div class="inline-block w-14 h-14 bg-zinc-900 border border-orange-500/20 rounded-2xl rotate-45 flex items-center justify-center mb-8 shadow-2xl">
                <div class="-rotate-45 font-brutal text-orange-500 text-xl italic tracking-tighter">M</div>
            </div>
            <h1 class="text-2xl font-brutal uppercase italic tracking-[0.1em] leading-none">MASTER <br><span class="text-orange-500">CONTROLE</span></h1>
            <p class="text-zinc-800 text-[7px] font-black uppercase tracking-[0.8em] mt-5 italic">Terminal de Identidade Segura</p>
        </header>

        <form action="auth_master.php" method="POST" class="space-y-6 relative z-10">
            <div class="space-y-2">
                <label class="text-[7px] font-black uppercase text-zinc-700 ml-5 tracking-[0.5em] italic">Identidade Master</label>
                <input type="text" name="usuario" placeholder="USUARIO_MSTR" required 
                    class="input-master w-full p-5 rounded-[1.5rem] text-[9px] font-black text-white outline-none italic tracking-[0.4em] uppercase">
            </div>

            <div class="space-y-2">
                <label class="text-[7px] font-black uppercase text-zinc-700 ml-5 tracking-[0.5em] italic">Chave de Acesso</label>
                <input type="password" name="senha" placeholder="********" required 
                    class="input-master w-full p-5 rounded-[1.5rem] text-[9px] font-black text-white outline-none italic tracking-[0.5em]">
            </div>

            <button type="submit" class="group relative w-full overflow-hidden bg-zinc-900 border border-white/5 p-6 rounded-[1.5rem] transition-all hover:border-orange-500/50 mt-6 shadow-2xl">
                <div class="absolute inset-0 w-0 bg-orange-500 transition-all duration-700 ease-in-out group-hover:w-full"></div>
                <span class="relative z-10 text-zinc-500 font-brutal uppercase text-[9px] tracking-[0.5em] italic group-hover:text-black transition-colors">Executar Autenticação</span>
            </button>
        </form>

        <div class="mt-12 text-center pt-8 border-t border-zinc-900/50 relative z-10">
            <a href="index.php" class="text-zinc-900 text-[7px] font-black uppercase tracking-[0.8em] hover:text-zinc-500 transition italic">Sair do Terminal</a>
        </div>
    </div>

    <footer class="mb-6 text-center opacity-10 relative z-10">
        <p class="text-[7px] font-brutal uppercase tracking-[1.5em] italic">Ambiente Principal Launchcode Master</p>
    </footer>

</body>
</html>