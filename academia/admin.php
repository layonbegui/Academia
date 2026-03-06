<?php
/**
 * SISTEMA IRON FIT - PAINEL DO PROFISSIONAL (admin.php V17.0 COMMAND CENTER)
 * Desenvolvido por: Launchcode Software Agency
 * Estética: Monitoramento Industrial e Gestão de Alta Performance
 */

include 'config.php'; 
session_start();

// 1. SEGURANÇA E VALIDAÇÃO STAFF
if (!isset($_SESSION['personal']) || !is_array($_SESSION['personal'])) {
    header("Location: login_personal.php");
    exit();
}

$personal_id   = $_SESSION['personal']['id'];
$personal_nome = $_SESSION['personal']['nome'];
$personal_esp  = $_SESSION['personal']['especialidade'] ?? 'Instrutor de Alta Performance';

// 2. BUSCA DE DADOS (Atletas e Métricas)
$lista_alunos = $conn->query("SELECT * FROM alunos ORDER BY nome ASC");
$total_alunos = $lista_alunos ? $lista_alunos->num_rows : 0;

$total_treinos_query = $conn->query("SELECT id FROM treinos");
$total_treinos = $total_treinos_query ? $total_treinos_query->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Staff Control | IRON FIT PERFORMANCE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #09090b; color: #f4f4f5; overflow-x: hidden; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

        /* Textura de Grão Launchcode */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.02;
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

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-core { animation: slideUp 0.8s ease-out forwards; }
    </style>
</head>
<body class="py-10 px-4 md:px-10 custom-scrollbar antialiased">

    <div class="max-w-[1600px] mx-auto animate-core">
        
        <header class="iron-card p-10 md:p-16 rounded-[4rem] mb-12 flex flex-col lg:flex-row justify-between items-center relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -top-20 w-96 h-96 bg-orange-500/5 rounded-full blur-[120px]"></div>
            
            <div class="flex flex-col md:flex-row items-center gap-10 relative z-10">
                <div class="w-32 h-32 bg-orange-500 rounded-[2.5rem] rotate-6 flex items-center justify-center shadow-2xl shadow-orange-500/30 group">
                    <span class="font-brutal text-black text-6xl -rotate-6 italic"><?php echo strtoupper(substr($personal_nome, 0, 1)); ?></span>
                </div>
                <div class="text-center md:text-left">
                    <div class="flex items-center gap-3 justify-center md:justify-start mb-3">
                        <span class="px-4 py-1 bg-orange-500 text-black text-[9px] font-black uppercase tracking-widest rounded-sm italic">Staff Core</span>
                        <span class="text-zinc-600 text-[10px] font-bold uppercase tracking-[0.3em]">Command Terminal v17.0</span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-brutal uppercase italic tracking-tighter leading-none">
                        STAFF <span class="text-orange-500">CENTER</span>
                    </h1>
                    <p class="text-zinc-500 text-sm font-medium mt-5 uppercase tracking-[0.4em] italic border-l-2 border-orange-500 pl-4">
                        Operador: <?php echo $personal_nome; ?> | <?php echo $personal_esp; ?>
                    </p>
                </div>
            </div>

            <div class="mt-12 lg:mt-0 relative z-10">
                <a href="logout.php" class="inline-block bg-zinc-900 border border-zinc-800 px-14 py-6 rounded-2xl text-[11px] font-black uppercase tracking-[0.3em] hover:bg-red-600 hover:border-red-600 transition-all italic shadow-xl">Desconectar Sistema</a>
            </div>
        </header>

        <div class="grid md:grid-cols-3 gap-10 mb-12">
            <div class="iron-card p-12 rounded-[3.5rem] group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-10 opacity-5 group-hover:opacity-20 transition-all">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-zinc-600 font-brutal uppercase text-xs tracking-widest mb-4 italic">Atletas Ativos</h3>
                <h2 class="text-7xl font-brutal text-white italic tracking-tighter"><?php echo $total_alunos; ?></h2>
                <div class="mt-8 h-1.5 w-full bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full bg-orange-500 w-full opacity-60"></div>
                </div>
            </div>

            <div class="iron-card p-12 rounded-[3.5rem] group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-10 opacity-5 group-hover:opacity-20 transition-all">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <h3 class="text-zinc-600 font-brutal uppercase text-xs tracking-widest mb-4 italic">Fichas Prescritas</h3>
                <h2 class="text-7xl font-brutal text-orange-500 italic tracking-tighter"><?php echo $total_treinos; ?></h2>
                <p class="text-[9px] text-zinc-700 font-bold uppercase mt-6 tracking-widest italic">Protocolos ativos no ecossistema</p>
            </div>

            <div class="iron-card p-12 rounded-[3.5rem] group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-10 opacity-5 group-hover:opacity-20 transition-all">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-zinc-600 font-brutal uppercase text-xs tracking-widest mb-4 italic">Performance Geral</h3>
                <h2 class="text-7xl font-brutal text-white italic tracking-tighter">MAX</h2>
                <p class="text-[9px] text-blue-500/50 font-bold uppercase mt-6 tracking-widest italic">Sincronização Cloud Ativa</p>
            </div>
        </div>

        <div class="iron-card p-12 md:p-20 rounded-[4rem] shadow-2xl relative">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-10 border-b border-zinc-800 pb-16">
                <div>
                    <h3 class="text-4xl md:text-5xl font-brutal uppercase italic leading-none mb-4">Base de <br><span class="text-orange-500">Operações</span></h3>
                    <p class="text-zinc-600 text-xs font-bold uppercase tracking-widest italic">Gerencie a evolução técnica de cada atleta individualmente</p>
                </div>
                <div class="w-full md:w-96 relative">
                    <input type="text" id="searchAtleta" placeholder="LOCALIZAR ATLETA..." 
                        class="w-full bg-zinc-950 p-6 rounded-2xl border border-zinc-800 text-[11px] font-black text-white outline-none focus:border-orange-500 transition uppercase italic tracking-widest shadow-inner">
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php if ($lista_alunos): while($a = $lista_alunos->fetch_assoc()): ?>
                <div class="iron-card p-10 rounded-[3rem] border border-zinc-800 hover:border-orange-500 transition-all duration-700 group flex flex-col justify-between h-[450px]">
                    <div class="relative z-10">
                        <div class="flex items-center gap-5 mb-8">
                            <div class="w-4 h-4 bg-orange-500 rounded-full animate-pulse shadow-lg shadow-orange-500/50"></div>
                            <h4 class="text-2xl font-brutal uppercase italic text-white tracking-tighter group-hover:text-orange-500 transition-all">
                                <?php echo $a['nome']; ?>
                            </h4>
                        </div>
                        
                        <div class="space-y-4 pt-8 border-t border-zinc-800/50">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] text-zinc-600 font-black uppercase tracking-widest italic">Plano Atual</span>
                                <span class="text-[10px] text-zinc-300 font-black uppercase italic bg-zinc-800 px-3 py-1 rounded-md tracking-widest"><?php echo $a['plano']; ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] text-zinc-600 font-black uppercase tracking-widest italic">Objetivo</span>
                                <span class="text-[10px] text-zinc-500 font-black uppercase italic tracking-widest">Hipertrofia / Performance</span>
                            </div>
                            <div class="flex justify-between items-center pt-2">
                                <span class="text-[10px] text-zinc-600 font-black uppercase tracking-widest italic">Acesso</span>
                                <span class="text-[9px] text-green-500/80 font-black uppercase tracking-widest">Liberado</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto pt-10">
                        <a href="gerenciar_treinos.php?aluno_id=<?php echo $a['id']; ?>" 
                           class="group relative block w-full overflow-hidden bg-white py-6 rounded-2xl transition-all hover:bg-orange-500">
                           <div class="absolute inset-0 w-0 bg-orange-500 transition-all duration-500 ease-out group-hover:w-full"></div>
                           <span class="relative z-10 text-black font-brutal uppercase text-[11px] tracking-[0.3em] flex justify-center items-center gap-3 italic">
                               Prescrever Treino <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                           </span>
                        </a>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>
        </div>

        <footer class="mt-32 py-16 text-center border-t border-zinc-900/50">
            <div class="flex justify-center items-center gap-10 mb-10 opacity-20">
                <div class="h-[1px] w-20 bg-zinc-800"></div>
                <h2 class="text-4xl font-brutal uppercase tracking-tighter italic">IRON<span class="text-orange-500">FIT</span></h2>
                <div class="h-[1px] w-20 bg-zinc-800"></div>
            </div>
            <p class="text-[10px] text-zinc-800 font-black uppercase tracking-[1em] italic">Launchcode Performance Management Terminal</p>
        </footer>
    </div>

</body>
</html>