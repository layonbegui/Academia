<?php

include 'config.php'; 
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome   = mysqli_real_escape_string($conn, $_POST['nome']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $senha  = mysqli_real_escape_string($conn, $_POST['senha']); 
    $plano  = mysqli_real_escape_string($conn, $_POST['plano']); 
    $metodo = mysqli_real_escape_string($conn, $_POST['metodo']);

    $check_email = $conn->query("SELECT id FROM alunos WHERE email = '$email'");
    
    if ($check_email->num_rows > 0) {
        $erro = "FALHA CRÍTICA: ESTE E-MAIL JÁ POSSUI UMA MATRÍCULA ATIVA NO HUB.";
    } else {
        $sql = "INSERT INTO alunos (nome, email, senha, plano, metodo_pagamento) 
                VALUES ('$nome', '$email', '$senha', '$plano', '$metodo')";

        if ($conn->query($sql)) {
            echo "<script>alert('Matrícula de $nome efetivada com sucesso!'); window.location='index.php';</script>";
            exit();
        } else {
            $erro = "ERRO DE INFRAESTRUTURA: " . $conn->error;
        }
    }
}

$busca_planos = $conn->query("SELECT nome, valor FROM planos ORDER BY valor ASC");
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Matrícula | IRON FIT PERFORMANCE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        .glass-container {
            background: linear-gradient(145deg, #111113 0%, #09090b 100%);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .input-iron {
            background: #050505 !important;
            border: 1px solid #18181b;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-iron:focus {
            border-color: #f97316;
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.1);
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

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-core { animation: slideUp 0.8s ease-out forwards; }
    </style>
</head>
<body class="bg-zinc-950 text-white min-h-screen flex items-center justify-center p-4 md:p-10">

    <div class="max-w-4xl w-full glass-container p-8 md:p-20 rounded-[4rem] animate-core relative overflow-hidden shadow-2xl">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-orange-500/10 rounded-full blur-[100px]"></div>
        
        <header class="mb-16 relative z-10">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-orange-500 rounded-lg rotate-45 flex items-center justify-center">
                    <div class="-rotate-45 font-brutal text-black text-xs">IF</div>
                </div>
                <span class="text-[10px] font-black uppercase tracking-[0.6em] text-orange-500 italic">Protocolo de Admissão</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-brutal uppercase italic tracking-tighter leading-none">
                IRON <span class="text-orange-500">MATRÍCULA</span>
            </h1>
            <p class="text-zinc-600 text-xs font-bold uppercase mt-6 tracking-widest italic border-l-2 border-orange-500 pl-4">
                Iniciando sincronização de novo atleta no ecossistema Iron Fit.
            </p>
        </header>

        <?php if (isset($erro)): ?>
            <div class="bg-red-600/10 border border-red-600/20 text-red-500 p-6 rounded-2xl text-[10px] font-black uppercase mb-10 text-center italic tracking-widest">
                <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-8 relative z-10">
            
            <div class="space-y-3">
                <label class="text-[10px] font-black uppercase text-zinc-500 ml-2 tracking-[0.2em] italic">Nome Completo do Atleta</label>
                <input type="text" name="nome" placeholder="EX: LAYON BEGUI" required 
                    class="input-iron w-full p-8 rounded-2xl text-[11px] font-black text-white outline-none uppercase italic tracking-widest">
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase text-zinc-500 ml-2 tracking-[0.2em] italic">E-mail de Acesso</label>
                    <input type="email" name="email" placeholder="EMAIL@EXEMPLO.COM" required 
                        class="input-iron w-full p-8 rounded-2xl text-[11px] font-black text-white outline-none italic tracking-widest">
                </div>
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase text-zinc-500 ml-2 tracking-[0.2em] italic">Senha de Segurança</label>
                    <input type="password" name="senha" placeholder="********" required 
                        class="input-iron w-full p-8 rounded-2xl text-[11px] font-black text-white outline-none italic tracking-widest">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase text-zinc-500 ml-2 tracking-[0.2em] italic">Selecione o Plano (Tier)</label>
                    <div class="relative group">
                        <select name="plano" required 
                            class="input-iron w-full p-8 rounded-2xl text-[11px] font-black text-white outline-none appearance-none cursor-pointer uppercase italic tracking-widest">
                            <option value="">-- ESCOLHER PLANO --</option>
                            <?php if($busca_planos->num_rows > 0): while($p = $busca_planos->fetch_assoc()): ?>
                                <option value="<?php echo $p['nome']; ?>">
                                    <?php echo strtoupper($p['nome']); ?> (R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?>)
                                </option>
                            <?php endwhile; else: ?>
                                <option value="">ERRO: SEM PLANOS ATIVOS</option>
                            <?php endif; ?>
                        </select>
                        <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-orange-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase text-zinc-500 ml-2 tracking-[0.2em] italic">Método de Ativação</label>
                    <div class="relative">
                        <select name="metodo" required 
                            class="input-iron w-full p-8 rounded-2xl text-[11px] font-black text-white outline-none appearance-none cursor-pointer uppercase italic tracking-widest">
                            <option value="Pix">Pagamento via Pix (Imediato)</option>
                            <option value="Cartão">Cartão de Crédito</option>
                            <option value="Boleto">Boleto Bancário</option>
                        </select>
                        <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-orange-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-10">
                <button type="submit" class="group relative w-full overflow-hidden bg-orange-500 p-8 rounded-2xl transition-all hover:bg-white active:scale-[0.98]">
                    <div class="absolute inset-0 w-0 bg-white transition-all duration-500 ease-out group-hover:w-full"></div>
                    <span class="relative z-10 text-black font-brutal uppercase text-sm tracking-[0.3em] italic group-hover:text-black">Confirmar Admissão de Atleta</span>
                </button>
                <div class="flex justify-between items-center mt-10">
                    <a href="index.php" class="text-zinc-700 text-[10px] font-black uppercase tracking-widest hover:text-white transition italic">← Abortar Operação</a>
                    <span class="text-[8px] text-zinc-800 font-black uppercase tracking-[0.3em] italic">Launchcode Secure Link</span>
                </div>
            </div>
        </form>

        <footer class="mt-20 pt-10 border-t border-zinc-900 text-center">
            <p class="text-[9px] text-zinc-800 font-black uppercase tracking-[0.6em] italic">Iron Fit Professional Environment • v17.0</p>
        </footer>
    </div>

</body>
</html>