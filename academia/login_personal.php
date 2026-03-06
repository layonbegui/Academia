<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Staff Login | IRON FIT PERFORMANCE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #09090b; color: #f4f4f5; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        .glass-terminal {
            background: linear-gradient(145deg, #111113 0%, #09090b 100%);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .input-auth {
            background: #050505 !important;
            border: 1px solid #18181b;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-auth:focus {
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

        @keyframes pulse-border {
            0% { border-color: rgba(249, 115, 22, 0.1); }
            50% { border-color: rgba(249, 115, 22, 0.4); }
            100% { border-color: rgba(249, 115, 22, 0.1); }
        }

        .animate-border { animation: pulse-border 3s infinite; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6 antialiased">

    <div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-md animate-border glass-terminal p-10 md:p-14 rounded-[3.5rem] shadow-2xl relative overflow-hidden">
        
        <header class="text-center mb-12 relative z-10">
            <div class="flex justify-center mb-8">
                <div class="w-16 h-16 bg-orange-500 rounded-2xl rotate-45 flex items-center justify-center shadow-2xl shadow-orange-500/20">
                    <div class="-rotate-45 font-brutal text-black text-xl italic">IF</div>
                </div>
            </div>
            
            <h2 class="text-4xl font-brutal uppercase italic tracking-tighter leading-none mb-4">
                STAFF <span class="text-orange-500 text-3xl">LOGIN</span>
            </h2>
            <div class="flex items-center justify-center gap-2">
                <span class="h-[1px] w-8 bg-zinc-800"></span>
                <p class="text-zinc-600 text-[9px] font-black uppercase tracking-[0.4em] italic">Authorized Personnel Only</p>
                <span class="h-[1px] w-8 bg-zinc-800"></span>
            </div>
        </header>

        <form action="auth_staff.php" method="POST" class="space-y-6 relative z-10">
            <div class="space-y-2">
                <label class="text-[9px] font-black uppercase text-zinc-500 ml-4 tracking-widest italic">E-mail Corporativo</label>
                <input type="email" name="email" placeholder="STAFF@IRONFIT.COM" required 
                    class="input-auth w-full p-6 rounded-2xl text-[10px] font-black text-white outline-none uppercase italic tracking-widest">
            </div>

            <div class="space-y-2">
                <label class="text-[9px] font-black uppercase text-zinc-500 ml-4 tracking-widest italic">Chave de Acesso</label>
                <input type="password" name="senha" placeholder="********" required 
                    class="input-auth w-full p-6 rounded-2xl text-[10px] font-black text-white outline-none italic tracking-[0.2em]">
            </div>

            <div class="pt-6">
                <button type="submit" class="group relative w-full overflow-hidden bg-orange-500 p-6 rounded-2xl transition-all hover:scale-[1.02] active:scale-[0.98] shadow-2xl shadow-orange-500/20">
                    <div class="absolute inset-0 w-0 bg-white transition-all duration-500 ease-out group-hover:w-full"></div>
                    <span class="relative z-10 text-black font-brutal uppercase text-xs tracking-[0.3em] italic">Iniciar Sessão Staff</span>
                </button>
            </div>
        </form>

        <div class="mt-12 text-center relative z-10">
            <a href="index.php" class="text-zinc-700 text-[8px] font-black uppercase tracking-[0.3em] hover:text-white transition-all italic">
                ← Voltar para a Interface Pública
            </a>
        </div>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 opacity-10 flex gap-4 pointer-events-none">
            <div class="w-1 h-1 bg-white rounded-full animate-bounce"></div>
            <div class="w-1 h-1 bg-white rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
            <div class="w-1 h-1 bg-white rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
        </div>
    </div>


</body>
</html>