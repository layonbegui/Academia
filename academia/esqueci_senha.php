<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Recuperar Acesso | IRON FIT</title>
</head>
<body class="bg-zinc-950 text-white font-sans flex items-center justify-center min-h-screen p-6">

    <div class="max-w-md w-full bg-zinc-900 p-10 rounded-[2.5rem] border border-zinc-800 shadow-2xl text-center">
        <h1 class="text-3xl font-black italic text-orange-500 mb-2 uppercase">Recuperar</h1>
        <p class="text-zinc-500 text-[10px] font-black uppercase tracking-[0.3em] mb-8">Digite seu e-mail de atleta</p>

        <form action="processa_recuperacao.php" method="POST" class="space-y-6">
            <input type="email" name="email" required placeholder="E-MAIL CADASTRADO" 
                   class="w-full bg-zinc-950 border border-zinc-800 p-5 rounded-2xl text-xs font-bold text-white outline-none focus:border-orange-500 transition uppercase">
            
            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-black uppercase py-5 rounded-2xl text-[10px] transition shadow-lg shadow-orange-500/20">
                Enviar Instruções
            </button>
        </form>

        <div class="mt-8">
            <a href="login.php" class="text-zinc-600 hover:text-white text-[9px] font-black uppercase tracking-widest transition">← Voltar para o Login</a>
        </div>
    </div>

</body>
</html>