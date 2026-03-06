<?php

include 'config.php'; 
session_start();

if (!isset($_SESSION['master_logado']) && !isset($_SESSION['personal'])) {
    header("Location: login.php");
    exit();
}

$aluno_id = isset($_GET['aluno_id']) ? mysqli_real_escape_string($conn, $_GET['aluno_id']) : null;

if (!$aluno_id) {
    die("Erro Crítico Launchcode: ID do Atleta não identificado no Hub.");
}

$aluno_query = $conn->query("SELECT * FROM alunos WHERE id = '$aluno_id'");
$aluno_dados = $aluno_query->fetch_assoc();

if (isset($_POST['salvar_treino'])) {
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $exercicios = mysqli_real_escape_string($conn, $_POST['exercicios']);

    if(!empty($titulo) && !empty($exercicios)) {
        $sql = "INSERT INTO treinos (aluno_id, titulo_treino, descricao_treino) VALUES ('$aluno_id', '$titulo', '$exercicios')";
        if ($conn->query($sql)) {
            echo "<script>alert('Performance: Protocolo sincronizado com sucesso!'); window.location='gerenciar_treinos.php?aluno_id=$aluno_id';</script>";
            exit();
        }
    }
}

if (isset($_GET['excluir_treino'])) {
    $treino_id = mysqli_real_escape_string($conn, $_GET['excluir_treino']);
    $conn->query("DELETE FROM treinos WHERE id = '$treino_id' AND aluno_id = '$aluno_id'");
    header("Location: gerenciar_treinos.php?aluno_id=$aluno_id&msg=Removido");
    exit();
}

$treinos_existentes = $conn->query("SELECT * FROM treinos WHERE aluno_id = '$aluno_id' ORDER BY data_criacao DESC");
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Prescrição Técnica | IRON FIT</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@300;400;700;900&display=swap');
        
        body { font-family: 'Inter', sans-serif; background-color: #09090b; color: #f4f4f5; overflow-x: hidden; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }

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

        .input-tech {
            background: #050505 !important;
            border: 1px solid #18181b;
            transition: all 0.4s ease;
        }
        .input-tech:focus {
            border-color: #f97316;
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.1);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #f97316; border-radius: 10px; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-core { animation: slideUp 0.8s ease-out forwards; }
    </style>
</head>
<body class="py-10 px-4 md:px-12 custom-scrollbar antialiased">

    <div class="max-w-[1400px] mx-auto animate-core">
        
        <header class="iron-card p-10 md:p-16 rounded-[4rem] mb-12 flex flex-col md:flex-row justify-between items-center relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-orange-500/5 rounded-full blur-[100px]"></div>
            
            <div class="relative z-10 text-center md:text-left">
                <div class="flex items-center gap-3 justify-center md:justify-start mb-4">
                    <span class="px-3 py-1 bg-orange-500/10 border border-orange-500/30 text-orange-500 text-[8px] font-black uppercase tracking-widest rounded-full italic">Terminal de Prescrição</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-brutal uppercase italic tracking-tighter leading-none mb-4">
                    CENTRAL <span class="text-orange-500 text-3xl md:text-5xl">PROTOCOLO</span>
                </h1>
                <p class="text-zinc-500 text-sm font-medium uppercase tracking-[0.4em] italic">
                    Atleta: <span class="text-white"><?php echo $aluno_dados['nome']; ?></span>
                </p>
            </div>

            <div class="mt-10 md:mt-0 relative z-10 flex gap-6">
                <a href="admin.php" class="bg-zinc-900 border border-zinc-800 px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-white hover:text-black transition-all italic">Voltar ao Painel</a>
            </div>
        </header>

        <div class="grid lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-5">
                <div class="iron-card p-10 md:p-14 rounded-[4rem] shadow-2xl sticky top-10 border-l-4 border-l-orange-500">
                    <div class="flex items-center gap-4 mb-12">
                        <h3 class="text-white font-brutal uppercase text-2xl italic tracking-tighter">Montar Nova <br><span class="text-orange-500">Ficha Técnica</span></h3>
                    </div>

                    <form method="POST" class="space-y-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Título do Protocolo</label>
                            <input type="text" name="titulo" placeholder="EX: TREINO A - HIPERTROFIA" required 
                                class="input-tech w-full p-7 rounded-2xl text-[11px] font-black text-white outline-none uppercase italic tracking-widest shadow-inner">
                        </div>

                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase text-zinc-600 ml-4 tracking-widest italic">Descrição dos Exercícios</label>
                            <textarea name="exercicios" rows="12" placeholder="SUPINO RETO - 4X12 (DESC. 60S)&#10;CRUCIFIXO RETO - 3X15&#10;SUPINO INCLINADO C/ HALTER - 4X10" required 
                                class="input-tech w-full p-7 rounded-2xl text-[11px] font-black text-white outline-none uppercase italic leading-relaxed custom-scrollbar shadow-inner"></textarea>
                        </div>

                        <button type="submit" name="salvar_treino" class="group relative w-full overflow-hidden bg-orange-500 p-8 rounded-2xl transition-all hover:bg-white active:scale-[0.98] shadow-2xl shadow-orange-500/20">
                            <div class="absolute inset-0 w-0 bg-white transition-all duration-500 ease-out group-hover:w-full"></div>
                            <span class="relative z-10 text-black font-brutal uppercase text-xs tracking-[0.3em] italic">Sincronizar Protocolo</span>
                        </button>
                    </form>

                    <div class="mt-12 pt-10 border-t border-zinc-900 text-center opacity-30">
                        <p class="text-[8px] font-black uppercase tracking-[0.5em] italic">Iron Fit Training Systems v18.0</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-10">
                <div class="flex items-center gap-6 mb-4">
                    <h3 class="text-xs font-black uppercase text-zinc-500 tracking-[0.6em] italic">Histórico de Performance</h3>
                    <div class="flex-grow h-[1px] bg-zinc-800"></div>
                </div>
                
                <div class="grid grid-cols-1 gap-10">
                    <?php if($treinos_existentes->num_rows > 0): while($t = $treinos_existentes->fetch_assoc()): ?>
                    <div class="iron-card p-10 md:p-14 rounded-[4rem] group relative overflow-hidden flex flex-col md:flex-row justify-between gap-10">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-orange-500/5 rounded-full -mr-24 -mt-24 group-hover:scale-125 transition-all duration-1000"></div>
                        
                        <div class="relative z-10 flex-grow">
                            <div class="flex items-center gap-4 mb-8">
                                <span class="text-orange-500 text-[10px] font-black uppercase tracking-widest italic bg-orange-500/5 px-4 py-1 rounded-full border border-orange-500/20">
                                    <?php echo date('d.m.Y', strtotime($t['data_criacao'])); ?>
                                </span>
                                <span class="text-zinc-700 text-[9px] font-black uppercase tracking-widest">Cod: #00<?php echo $t['id']; ?></span>
                            </div>
                            
                            <h4 class="text-3xl md:text-4xl font-brutal uppercase italic text-white mb-8 leading-none tracking-tighter group-hover:text-orange-500 transition-all"><?php echo $t['titulo_treino']; ?></h4>
                            
                            <div class="text-[12px] font-bold text-zinc-400 leading-loose uppercase whitespace-pre-line bg-zinc-950/40 p-8 rounded-[2rem] border border-white/5 italic">
                                <?php echo $t['descricao_treino']; ?>
                            </div>
                        </div>

                        <div class="relative z-10 flex flex-col justify-between items-center md:items-end">
                            <a href="?aluno_id=<?php echo $aluno_id; ?>&excluir_treino=<?php echo $t['id']; ?>" 
                               onclick="return confirm('ATENÇÃO: Este protocolo será removido permanentemente. Confirmar?')" 
                               class="w-14 h-14 bg-zinc-900 border border-zinc-800 rounded-full flex items-center justify-center text-zinc-600 hover:text-red-500 hover:border-red-500 transition-all duration-500 group-hover:rotate-90">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </a>
                            <div class="mt-10 md:mt-0 opacity-10 group-hover:opacity-40 transition-all">
                                <h5 class="font-brutal text-2xl text-zinc-500 italic rotate-90">IRON</h5>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; else: ?>
                    <div class="iron-card p-32 rounded-[5rem] border-dashed border-zinc-800 text-center opacity-30">
                        <p class="text-[11px] font-black uppercase tracking-[0.8em] italic leading-relaxed">
                            Nenhum protocolo ativo<br>Inicie a montagem lateral
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <footer class="mt-40 py-20 text-center border-t border-zinc-900/50">
            <h2 class="text-5xl font-brutal uppercase tracking-tighter mb-8 italic opacity-20">IRON<span class="text-orange-500">FIT</span></h2>
            <p class="text-[10px] text-zinc-800 font-black uppercase tracking-[1em] italic">Prescription Engine • Launchcode Software Agency</p>
        </footer>
    </div>

</body>
</html>