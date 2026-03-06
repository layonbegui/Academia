<?php
session_start();
if (!isset($_SESSION['aluno'])) { header("Location: login.php"); exit(); }
$aluno = $_SESSION['aluno'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><script src="https://cdn.tailwindcss.com"></script>
    <title>Meu Treino | IRON FIT</title>
</head>
<body class="bg-zinc-950 text-white p-6 font-sans">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-black italic text-orange-500 mb-10 uppercase">MINHA <span class="text-white">FICHA</span></h1>

        <div class="grid md:grid-cols-3 gap-6">
            <?php for($i=1; $i<=3; $i++): 
                $coluna = "treino_$i";
                $exercicios = array_filter(explode('|', $aluno[$coluna]));
            ?>
            <div class="bg-zinc-900 p-6 rounded-3xl border border-zinc-800">
                <h3 class="text-orange-500 font-black italic uppercase text-lg mb-6 border-b border-zinc-800 pb-2">Treino <?php echo $i; ?></h3>
                <ul class="space-y-4">
                    <?php if(count($exercicios) > 0): foreach($exercicios as $ex): ?>
                        <li class="flex items-center gap-3 text-xs font-bold uppercase italic">
                            <input type="checkbox" class="w-4 h-4 accent-orange-500">
                            <?php echo trim($ex); ?>
                        </li>
                    <?php endforeach; else: ?>
                        <li class="text-zinc-600 text-[10px] uppercase font-bold italic tracking-widest">Nenhum exercício.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>