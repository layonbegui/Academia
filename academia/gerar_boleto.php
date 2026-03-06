<?php

session_start();

if (!isset($_SESSION['aluno'])) { 
    exit("Acesso Negado."); 
}

$id_aluno = $_SESSION['aluno']['id'];
$conn = new mysqli("localhost", "root", "", "academia_db");

$busca = $conn->query("SELECT * FROM alunos WHERE id = '$id_aluno'");
$dados = $busca->fetch_assoc();

$plano_nome = $dados['plano'];
$valor = "0,00";

// LÓGICA DE PREÇOS INTEGRAL - LAUNCHCODE
if (stripos($plano_nome, "Mensal") !== false) {
    $valor = "119,00"; 
} else if (stripos($plano_nome, "Anual") !== false) {
    $valor = "1.078,80"; 
} else if (stripos($plano_nome, "Família") !== false) {
    $valor = "199,00"; // - Valor Plano Família
} else if (stripos($plano_nome, "Trimestral") !== false) {
    $valor = "239,70";
}

$vencimento = date('d/m/Y', strtotime('+5 days'));
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Boleto | IRON FIT</title>
</head>
<body class="bg-zinc-100 p-6 md:p-10 font-sans">

    <div class="max-w-4xl mx-auto bg-white p-10 shadow-2xl border-t-[15px] border-orange-500 rounded-b-[3rem]">
        
        <div class="flex flex-col md:flex-row justify-between items-start mb-12 border-b-2 border-zinc-100 pb-10">
            <div>
                <h1 class="text-5xl font-black italic tracking-tighter text-black uppercase">IRON<span class="text-orange-500">FIT</span></h1>
                <p class="text-[10px] font-black uppercase text-zinc-400 mt-3 tracking-[0.3em] italic leading-none">Powered by Launchcode Agency</p>
            </div>
            <div class="text-right mt-6 md:mt-0">
                <p class="text-[9px] font-black uppercase text-zinc-400 mb-2 tracking-widest">Linha Digitável</p>
                <p class="text-sm font-mono font-bold text-zinc-800 bg-zinc-50 p-3 rounded-lg border border-zinc-100">
                    00190.00009 02314.500007 00000.000001 1 95430000<?php echo str_replace([',','.'], '', $valor); ?>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12 bg-zinc-50 p-8 rounded-[2rem] border border-zinc-100 italic">
            <div class="md:col-span-2">
                <label class="text-[10px] font-black uppercase text-zinc-400 block mb-2 tracking-widest">Atleta / Pagador</label>
                <p class="font-black text-2xl uppercase text-zinc-900 leading-none"><?php echo $dados['nome']; ?></p>
                <p class="text-xs text-zinc-500 font-bold mt-2 uppercase">Plano: <?php echo $plano_nome; ?></p>
            </div>
            <div>
                <label class="text-[10px] font-black uppercase text-zinc-400 block mb-2 tracking-widest">Vencimento</label>
                <p class="font-black text-2xl text-zinc-900"><?php echo $vencimento; ?></p>
            </div>
            <div class="text-right">
                <label class="text-[10px] font-black uppercase text-orange-500 block mb-2 tracking-widest">Total a Pagar</label>
                <p class="font-black text-4xl text-orange-600 tracking-tighter">R$ <?php echo $valor; ?></p>
            </div>
        </div>

        <div class="border-t-2 border-zinc-900 pt-10 flex flex-col items-center opacity-80 italic">
            <div class="w-full flex justify-center items-end h-20 gap-[2px]">
                <?php for($i=0; $i<90; $i++){ echo "<div class='bg-black' style='width:".rand(1, 4)."px; height: 60px;'></div>"; } ?>
            </div>
            <p class="font-mono text-[10px] mt-4 font-black text-zinc-400 tracking-[0.5em]">00195430000<?php echo str_replace([',','.'], '', $valor); ?>00000</p>
        </div>

        <div class="mt-12 flex justify-between items-center no-print italic">
            <p class="text-[9px] text-zinc-400 font-black uppercase tracking-[0.3em]">Launchcode Security Engine v3.1</p>
            <div class="flex gap-4">
                <button onclick="window.close()" class="bg-zinc-100 text-zinc-400 px-6 py-3 rounded-xl font-black uppercase text-[10px] hover:bg-zinc-200 transition">Voltar</button>
                <button onclick="window.print()" class="bg-black text-white px-8 py-3 rounded-xl font-black uppercase text-[10px] hover:bg-orange-600 transition shadow-xl shadow-orange-600/20">Imprimir PDF</button>
            </div>
        </div>
    </div>

    <style>@media print { .no-print { display: none; } body { background: white; padding: 0; } }</style>
</body>
</html>