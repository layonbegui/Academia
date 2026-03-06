<?php

include 'config.php'; 
session_start();


if (!isset($_SESSION['master_logado']) || $_SESSION['master_logado'] !== true) {
    header("Location: login_master.php");
    exit();
}

if (isset($_GET['del_plano'])) {
    $id_p = mysqli_real_escape_string($conn, $_GET['del_plano']);
    $sql_del_plano = "DELETE FROM planos WHERE id = '$id_p'";
    if ($conn->query($sql_del_plano)) {
        header("Location: master.php?status=plano_removido");
        exit();
    }
}

if (isset($_GET['excluir_personal'])) {
    $id_ps = mysqli_real_escape_string($conn, $_GET['excluir_personal']);
    $sql_del_staff = "DELETE FROM personais WHERE id = '$id_ps'";
    if ($conn->query($sql_del_staff)) {
        header("Location: master.php?status=staff_removido");
        exit();
    }
}

if (isset($_GET['excluir_aluno'])) {
    $id_al = mysqli_real_escape_string($conn, $_GET['excluir_aluno']);
    $conn->query("DELETE FROM treinos WHERE aluno_id = '$id_al'");
    $sql_del_aluno = "DELETE FROM alunos WHERE id = '$id_al'";
    if ($conn->query($sql_del_aluno)) {
        header("Location: master.php?status=aluno_removido");
        exit();
    }
}


if (isset($_POST['add_plano'])) {
    $nome_p = mysqli_real_escape_string($conn, $_POST['nome_plano']);
    $valor_p = mysqli_real_escape_string($conn, $_POST['valor_plano']);
    $parc_p = mysqli_real_escape_string($conn, $_POST['parcelas']);
    
    $sql_ins_plano = "INSERT INTO planos (nome, valor, parcelas) VALUES ('$nome_p', '$valor_p', '$parc_p')";
    $conn->query($sql_ins_plano);
    header("Location: master.php?sucesso=plano_criado");
    exit();
}

if (isset($_POST['add_staff_internal'])) {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);
    
    $sql = "INSERT INTO personais (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
    if ($conn->query($sql)) {
        header("Location: master.php?sucesso=staff_criado");
        exit();
    }
}

$valor_total_contratos = 0;      
$recebimento_mensal_real = 0;    
$bruto_mensais = 0;              
$bruto_anuais = 0;               

$query_fin = $conn->query("SELECT plano FROM alunos");
if ($query_fin) {
    while($f = $query_fin->fetch_assoc()){
        $nome_plano_aluno = trim($f['plano']);
        $busca_v = $conn->query("SELECT valor, parcelas FROM planos WHERE nome = '$nome_plano_aluno'");
        if($v_d = $busca_v->fetch_assoc()){
            $valor_plano = $v_d['valor'];
            $parcelas = ($v_d['parcelas'] > 0) ? $v_d['parcelas'] : 1;
            
            $valor_total_contratos += $valor_plano;
            $recebimento_mensal_real += ($valor_plano / $parcelas);
            
            if(stripos($nome_plano_aluno, 'Anual') !== false) { 
                $bruto_anuais += $valor_plano; 
            } else { 
                $bruto_mensais += $valor_plano; 
            }
        }
    }
}

// BUSCAS PARA AS LISTAGENS DO PAINEL
$planos_db = $conn->query("SELECT * FROM planos ORDER BY valor ASC");
$personais = $conn->query("SELECT * FROM personais ORDER BY nome ASC");
$lista_alunos = $conn->query("SELECT * FROM alunos ORDER BY nome ASC");
$total_alunos = ($lista_alunos) ? $lista_alunos->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Master Control | Iron Fit by Launchcode</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-brutal { font-family: 'Archivo Black', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #09090b; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #f97316; border-radius: 20px; }
        .glass-card { background: rgba(24, 24, 27, 0.6); backdrop-filter: blur(20px); border: 1px solid rgba(63, 63, 70, 0.4); }
        .stat-card:hover { transform: translateY(-5px); border-color: #f97316; }
        .transition-master { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .img-overlay { filter: brightness(0.6) grayscale(0.2); transition: 0.5s; }
        .img-overlay:hover { filter: brightness(0.9) grayscale(0); }
    </style>
</head>
<body class="bg-zinc-950 text-white font-sans py-12 px-8 custom-scrollbar italic">

    <div class="max-w-7xl mx-auto">
        
        <header class="flex flex-col lg:flex-row justify-between items-center mb-16 bg-zinc-900 p-14 rounded-[4.5rem] border border-zinc-800 shadow-2xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-orange-500/5 translate-x-full group-hover:translate-x-0 transition duration-1000"></div>
            <div class="relative z-10">
                <h1 class="text-6xl font-black italic text-orange-500 uppercase tracking-tighter italic font-brutal">IRON<span class="text-white text-4xl"> MASTER</span></h1>
                <p class="text-zinc-600 text-[11px] font-black uppercase tracking-[0.7em] mt-4 italic">Controle de Ecossistema v8.5 | Launchcode Systems</p>
            </div>
            <div class="flex gap-6 mt-10 lg:mt-0 relative z-10">
                <a href="matricula.php" class="bg-orange-500 text-black px-12 py-6 rounded-[2rem] text-[11px] font-black uppercase hover:bg-white transition shadow-2xl italic">Nova Matrícula</a>
                <a href="logout.php" class="bg-red-600/10 text-red-500 px-12 py-6 rounded-[2rem] text-[11px] font-black uppercase border border-red-600/20 hover:bg-red-600 hover:text-white transition italic">Encerrar</a>
            </div>
        </header>

        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
            <div class="glass-card p-12 rounded-[4rem] stat-card transition-master shadow-2xl overflow-hidden relative group">
                <div class="relative z-10">
                    <p class="text-zinc-500 text-[10px] font-black uppercase mb-4 tracking-widest italic">Patrimônio Total</p>
                    <h2 class="text-3xl font-black italic text-white tracking-tighter italic">R$ <?php echo number_format($valor_total_contratos, 2, ',', '.'); ?></h2>
                    <div class="w-10 h-1 bg-orange-500 mt-6 rounded-full italic transition-all group-hover:w-20"></div>
                </div>
            </div>
            
            <div class="glass-card p-12 rounded-[4rem] stat-card transition-master border-green-500/20 shadow-2xl">
                <p class="text-green-500 text-[10px] font-black uppercase mb-4 tracking-widest italic">Caixa Mensal (Real)</p>
                <h2 class="text-3xl font-black italic text-green-500 tracking-tighter italic">R$ <?php echo number_format($recebimento_mensal_real, 2, ',', '.'); ?></h2>
                <p class="text-[8px] text-zinc-700 mt-4 uppercase font-bold italic">Mensalidades + Fração Anual</p>
            </div>

            <div class="glass-card p-12 rounded-[4rem] stat-card transition-master shadow-2xl">
                <p class="text-zinc-500 text-[10px] font-black uppercase mb-4 tracking-widest italic">Total em Mensais</p>
                <h2 class="text-3xl font-black italic text-white tracking-tighter italic">R$ <?php echo number_format($bruto_mensais, 2, ',', '.'); ?></h2>
                <div class="w-10 h-1 bg-zinc-800 mt-6 rounded-full italic"></div>
            </div>

            <div class="glass-card p-12 rounded-[4rem] stat-card transition-master shadow-2xl">
                <p class="text-zinc-500 text-[10px] font-black uppercase mb-4 tracking-widest italic">Total em Anuais</p>
                <h2 class="text-3xl font-black italic text-white tracking-tighter italic">R$ <?php echo number_format($bruto_anuais, 2, ',', '.'); ?></h2>
                <div class="w-10 h-1 bg-zinc-800 mt-6 rounded-full italic"></div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-12">
            
            <div class="space-y-10">
                <div class="bg-zinc-900 p-12 rounded-[4.5rem] border border-zinc-800 shadow-2xl italic relative overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-20 transition duration-1000">
                    <h3 class="text-xs font-black uppercase text-orange-500 mb-10 tracking-[0.4em] italic relative z-10">Configurar Plano</h3>
                    <form method="POST" class="space-y-6 italic relative z-10">
                        <input type="text" name="nome_plano" placeholder="NOME DO PLANO" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black uppercase italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                        <div class="grid grid-cols-2 gap-4 italic">
                            <input type="number" step="0.01" name="valor_plano" placeholder="VALOR TOTAL" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                            <input type="number" name="parcelas" placeholder="PARCELAS" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                        </div>
                        <button type="submit" name="add_plano" class="w-full bg-orange-500 py-6 rounded-[2rem] text-black font-black uppercase text-[12px] hover:bg-white transition-master shadow-2xl italic">Salvar Plano</button>
                    </form>
                </div>

                <div class="bg-zinc-900 p-10 rounded-[4.5rem] border border-zinc-800 italic shadow-2xl">
                    <h3 class="text-[10px] font-black uppercase text-zinc-600 mb-8 tracking-widest italic">Tabela de Preços Ativa</h3>
                    <div class="space-y-4 max-h-[300px] overflow-y-auto pr-3 custom-scrollbar italic">
                        <?php if($planos_db) { while($p = $planos_db->fetch_assoc()): ?>
                        <div class="flex justify-between items-center bg-zinc-950 p-6 rounded-[2rem] border border-zinc-800 group hover:border-orange-500/40 transition-master italic">
                            <div>
                                <p class="text-[12px] font-black uppercase italic text-white"><?php echo $p['nome']; ?></p>
                                <p class="text-[9px] text-zinc-600 font-bold italic">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?> (<?php echo $p['parcelas']; ?>x)</p>
                            </div>
                            <a href="?del_plano=<?php echo $p['id']; ?>" onclick="return confirm('Excluir este plano?')" class="bg-red-600/10 text-red-500 w-10 h-10 flex items-center justify-center rounded-full hover:bg-red-600 hover:text-white transition-master font-black text-xs italic">X</a>
                        </div>
                        <?php endwhile; } ?>
                    </div>
                </div>
            </div>

            <div class="bg-zinc-900 p-12 rounded-[5rem] border border-zinc-800 shadow-2xl h-fit italic relative overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?q=80&w=1769&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-20 transition duration-1000">
                <h3 class="text-xs font-black uppercase text-orange-500 mb-10 tracking-[0.4em] italic relative z-10">Credenciar Staff</h3>
                <form method="POST" action="" class="space-y-6 mb-12 italic relative z-10">
                    <input type="hidden" name="add_staff_internal" value="1">
                    <input type="text" name="nome" placeholder="NOME COMPLETO" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black uppercase italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                    <input type="email" name="email" placeholder="E-MAIL DE ACESSO" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                    <input type="password" name="senha" placeholder="SENHA PROVISÓRIA" required class="w-full bg-zinc-950/80 p-6 rounded-[2rem] border border-zinc-800 text-[11px] font-black italic text-white shadow-inner focus:border-orange-500 outline-none transition">
                    <button type="submit" class="w-full bg-zinc-800 py-6 rounded-[2rem] text-white font-black uppercase text-[11px] hover:bg-orange-500 hover:text-black transition-master italic">Registrar Personal</button>
                </form>
                <div class="space-y-4 italic relative z-10">
                    <?php if($personais) { while($ps = $personais->fetch_assoc()): ?>
                    <div class="flex justify-between items-center bg-zinc-950 p-6 rounded-[2.5rem] border border-zinc-800 group hover:border-orange-500/40 transition">
                        <p class="text-[11px] font-black uppercase italic text-white"><?php echo $ps['nome']; ?></p>
                        <a href="?excluir_personal=<?php echo $ps['id']; ?>" onclick="return confirm('Remover este personal?')" class="bg-red-600/10 text-red-500 w-10 h-10 flex items-center justify-center rounded-full hover:bg-red-600 hover:text-white transition font-black text-xs">X</a>
                    </div>
                    <?php endwhile; } ?>
                </div>
            </div>

            <div class="bg-zinc-900 p-12 rounded-[5rem] border border-zinc-800 shadow-2xl h-fit italic relative overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=1740&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:opacity-20 transition duration-1000">
                <h3 class="text-xs font-black uppercase text-zinc-500 mb-10 tracking-[0.4em] italic relative z-10 font-brutal">Atletas Ativos (<?php echo $total_alunos; ?>)</h3>
                <div class="space-y-5 max-h-[750px] overflow-y-auto pr-3 custom-scrollbar italic relative z-10">
                    <?php if($lista_alunos) { while($a = $lista_alunos->fetch_assoc()): ?>
                    <div class="bg-zinc-950/90 p-7 rounded-[3rem] border border-zinc-800 group hover:border-orange-500/30 transition-master italic">
                        <div class="flex justify-between items-start italic">
                            <div>
                                <p class="font-black text-[13px] uppercase italic text-white"><?php echo $a['nome']; ?></p>
                                <p class="text-[9px] text-zinc-700 mt-2 font-bold uppercase italic">Plano: <?php echo $a['plano']; ?></p>
                            </div>
                            <a href="?excluir_aluno=<?php echo $a['id']; ?>" onclick="return confirm('Excluir este aluno permanentemente?')" class="bg-red-600/10 text-red-500 w-10 h-10 flex items-center justify-center rounded-full hover:bg-red-600 hover:text-white transition font-black text-xs">X</a>
                        </div>
                    </div>
                    <?php endwhile; } ?>
                </div>
            </div>

        </div>
        
        <footer class="mt-24 pt-12 border-t border-zinc-900 text-center italic">
            <p class="text-[10px] text-zinc-800 font-black uppercase tracking-[1em] italic">Launchcode Infrastructure Engine v8.5 | © 2026</p>
        </footer>
    </div>

</body>
</html>