<?php

include 'config.php'; 
session_start();

if (!isset($_SESSION['aluno'])) {
    header("Location: login.php");
    exit();
}

$id_aluno = $_SESSION['aluno']['id'];

$busca = $conn->query("SELECT * FROM alunos WHERE id = '$id_aluno'");
if (!$busca || $busca->num_rows == 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}
$dados = $busca->fetch_assoc();

$valor_exibicao = "0,00";
$p = mb_strtolower(trim($dados['plano']), 'UTF-8');

if (strpos($p, 'mensal') !== false) {
    $valor_exibicao = "119,00";
} else if (strpos($p, 'anual') !== false) {
    $valor_exibicao = "1.078,80";
} else if (strpos($p, 'familia') !== false || strpos($p, 'família') !== false) {
    $valor_exibicao = "199,00";
}

$query_treinos = $conn->query("SELECT * FROM treinos WHERE aluno_id = '$id_aluno' ORDER BY data_criacao DESC");
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard Atleta | IRON FIT</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #09090b; color: #f4f4f5; overflow-x: hidden; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.03;
            pointer-events: none;
            z-index: 9999;
        }

        .iron-card {
            background: linear-gradient(145deg, #111113 0%, #09090b 100%);
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .iron-card:hover { border-color: #f97316; }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #f97316; border-radius: 10px; }

        @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-core { animation: slideIn 0.8s ease-out forwards; }
    </style>
</head>
<body class="py-10 px-4 md:px-10 custom-scrollbar">

    <div class="max-w-[1600px] mx-auto animate-core">
        
        <header class="iron-card p-8 md:p-16 rounded-[4rem] mb-12 flex flex-col lg:flex-row justify-between items-center relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-orange-500/5 rounded-full blur-[100px]"></div>
            
            <div class="flex flex-col md:flex-row items-center gap-10 relative z-10">
                <div class="w-32 h-32 bg-orange-500 rounded-[2.5rem] rotate-3 flex items-center justify-center shadow-2xl shadow-orange-500/20">
                    <span class="font-brutal text-black text-6xl -rotate-3 italic"><?php echo strtoupper(substr($dados['nome'], 0, 1)); ?></span>
                </div>
                <div class="text-center md:text-left">
                    <div class="flex items-center gap-3 justify-center md:justify-start mb-2">
                        <span class="px-3 py-1 bg-orange-500/10 border border-orange-500/30 text-orange-500 text-[8px] font-black uppercase tracking-widest rounded-full italic">Status: Ativo</span>
                        <span class="text-zinc-600 text-[9px] font-bold uppercase tracking-widest">Protocolo v17.0</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-brutal uppercase italic tracking-tighter leading-none">
                        MY <span class="text-orange-500">POWER</span>
                    </h1>
                    <p class="text-zinc-500 text-sm font-medium mt-4 uppercase tracking-[0.3em] italic">
                        Atleta: <?php echo $dados['nome']; ?>
                    </p>
                </div>
            </div>

            <div class="mt-12 lg:mt-0 flex gap-6 relative z-10">
                <a href="logout.php" class="bg-zinc-900 border border-zinc-800 px-12 py-5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:border-red-600 transition-all italic">Encerrar Sessão</a>
            </div>
        </header>

        <div class="grid lg:grid-cols-12 gap-10">
            
            <div class="lg:col-span-8 space-y-10">
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="iron-card p-12 rounded-[3.5rem] group relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-20 transition-all">
                            <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-zinc-500 font-brutal uppercase text-xs tracking-widest mb-6 italic">Financeiro / Boleto</h3>
                        <div class="flex items-baseline gap-2 mb-10">
                            <span class="text-5xl font-brutal text-white italic">R$ <?php echo $valor_exibicao; ?></span>
                        </div>
                        <a href="gerar_boleto.php" target="_blank" class="block w-full bg-orange-500 text-black py-6 rounded-2xl font-brutal uppercase text-[10px] tracking-[0.2em] text-center hover:bg-white transition-all italic">Visualizar Fatura</a>
                    </div>

                    <div class="iron-card p-12 rounded-[3.5rem] flex items-center gap-10 group">
                        <div class="bg-white p-4 rounded-3xl group-hover:rotate-6 transition-all duration-500">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PIX_IRON_FIT_VALOR_<?php echo $valor_exibicao; ?>" class="w-20 h-20 grayscale group-hover:grayscale-0">
                        </div>
                        <div>
                            <h3 class="text-orange-500 font-brutal uppercase text-xl italic leading-none mb-3">Pix <br>Express</h3>
                            <p class="text-zinc-600 text-[10px] font-bold uppercase tracking-widest leading-relaxed italic">Ativação imediata <br>no ecossistema.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <h2 class="text-2xl font-brutal uppercase italic tracking-widest flex items-center gap-4">
                        <span class="w-12 h-[2px] bg-orange-500"></span> Fichas de Treino
                    </h2>
                    
                    <div class="grid md:grid-cols-2 gap-8">
                        <?php if($query_treinos->num_rows > 0): while($t = $query_treinos->fetch_assoc()): ?>
                        <div class="iron-card p-12 rounded-[3.5rem] relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-40 h-40 bg-orange-500/5 rounded-full -mr-20 -mt-20 group-hover:scale-150 transition-all duration-1000"></div>
                            
                            <div class="relative z-10">
                                <span class="text-orange-500 text-[9px] font-black uppercase tracking-[0.4em] mb-4 block italic">Workout Plan #<?php echo $t['id']; ?></span>
                                <h4 class="text-3xl font-brutal uppercase italic text-white mb-8 border-b border-zinc-800 pb-6"><?php echo $t['titulo_treino']; ?></h4>
                                
                                <div class="text-[13px] font-bold text-zinc-400 leading-loose uppercase whitespace-pre-line bg-zinc-950/50 p-6 rounded-2xl border border-white/5 italic">
                                    <?php echo $t['descricao_treino']; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; else: ?>
                        <div class="col-span-full iron-card p-20 rounded-[4rem] border-dashed text-center opacity-30">
                            <p class="text-xs font-black uppercase tracking-[0.5em] italic">Aguardando prescrição técnica da Launchcode Staff...</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="iron-card p-10 md:p-14 rounded-[4rem] sticky top-10 shadow-2xl">
                    <div class="flex items-center gap-4 mb-12">
                        <div class="w-2 h-10 bg-orange-500"></div>
                        <h3 class="text-white font-brutal uppercase text-xl italic tracking-tighter">Método de <br>Pagamento</h3>
                    </div>

                    <form action="atualizar_metodo_pagamento.php" method="POST" class="space-y-8">
                        <input type="hidden" name="metodo_pagamento" value="Cartão">
                        
                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Nome no Cartão</label>
                            <input type="text" name="nome_titular" placeholder="TITULAR DO CARTÃO" required 
                                class="w-full bg-zinc-950 p-7 rounded-2xl border border-zinc-800 text-[11px] font-black text-white outline-none focus:border-orange-500 transition uppercase italic tracking-widest">
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Número do Cartão</label>
                            <input type="text" name="numero_cartao" placeholder="0000 0000 0000 0000" required 
                                class="w-full bg-zinc-950 p-7 rounded-2xl border border-zinc-800 text-[11px] font-black text-white outline-none focus:border-orange-500 transition italic tracking-widest">
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Validade</label>
                                <input type="text" name="vencimento" placeholder="MM/AA" required 
                                    class="w-full bg-zinc-950 p-7 rounded-2xl border border-zinc-800 text-[11px] font-black text-white outline-none focus:border-orange-500 transition italic tracking-widest">
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">CVV</label>
                                <input type="password" name="cvv" placeholder="***" required 
                                    class="w-full bg-zinc-950 p-7 rounded-2xl border border-zinc-800 text-[11px] font-black text-white outline-none focus:border-orange-500 transition italic tracking-widest">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-white text-black py-8 rounded-2xl font-brutal uppercase text-xs tracking-[0.3em] hover:bg-orange-500 transition-all duration-500 italic shadow-xl">
                            Atualizar Ativo
                        </button>
                    </form>

                    <div class="mt-16 pt-10 border-t border-zinc-900 text-center opacity-30">
                        <p class="text-[8px] font-black uppercase tracking-[0.5em] leading-relaxed italic">
                            Secure Terminal Access<br>Encryption Level: Launchcode High
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <footer class="mt-32 py-16 text-center border-t border-zinc-900/50">
            <h2 class="text-4xl font-brutal uppercase tracking-tighter mb-6 italic opacity-20 italic">IRON<span class="text-orange-500">FIT</span></h2>
            <p class="text-[9px] text-zinc-800 font-black uppercase tracking-[1em] italic">Elite Infrastructure • cascade cascade</p>
        </footer>
    </div>

</body>
</html>