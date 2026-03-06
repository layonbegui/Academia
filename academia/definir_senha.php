<?php
session_start();
$email_aluno = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Criar Senha | IRON FIT</title>
</head>
<body class="bg-zinc-950 text-white font-sans flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full p-8 bg-zinc-900 rounded-3xl border border-zinc-800 shadow-2xl">
        <h2 class="text-2xl font-black uppercase italic text-orange-500 mb-2">Quase lá!</h2>
        <p class="text-zinc-500 text-xs font-bold uppercase mb-8">Crie sua senha de acesso para a Área do Aluno.</p>
        
        <form action="finalizar_cadastro.php" method="POST" class="space-y-4">
            <input type="hidden" name="email" value="<?php echo $email_aluno; ?>">
            
            <div>
                <label class="text-[10px] font-black uppercase text-zinc-500 ml-2">Login (Seu E-mail)</label>
                <input type="text" value="<?php echo $email_aluno; ?>" disabled class="w-full bg-zinc-800 p-4 rounded-xl border border-zinc-700 text-zinc-500 text-xs font-bold">
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-zinc-500 ml-2">Crie uma Senha</label>
                <input type="password" name="senha" required placeholder="••••••••" class="w-full bg-zinc-800 p-4 rounded-xl border border-zinc-700 outline-none focus:border-orange-500 transition text-xs font-bold">
            </div>

            <button type="submit" class="w-full bg-orange-500 py-4 rounded-xl font-black uppercase text-sm shadow-lg hover:bg-orange-600 transition">Ativar Minha Conta</button>
        </form>
    </div>
</body>
</html>