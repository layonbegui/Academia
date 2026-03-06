<?php
session_start();
if (!isset($_SESSION['aluno'])) { exit(); }

$conn = new mysqli("localhost", "root", "", "academia_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_aluno = $_SESSION['aluno']['id'];
    $metodo = $_POST['metodo_pagamento'];

    if ($metodo === 'Cartão') {
        $titular = mysqli_real_escape_string($conn, $_POST['nome_titular']);
        $numero  = $_POST['numero_cartao'];
        $venc    = $_POST['vencimento'];
        $cvv     = $_POST['cvv'];
        $final   = substr($numero, -4); 

        $sql = "UPDATE alunos SET 
                metodo_pagamento = '$metodo', 
                cartao_titular = '$titular', 
                cartao_final = '$final', 
                cartao_vencimento = '$venc', 
                cartao_cvv = '$cvv' 
                WHERE id = '$id_aluno'";
    } else {
        $sql = "UPDATE alunos SET 
                metodo_pagamento = '$metodo', 
                cartao_titular = NULL, 
                cartao_final = NULL, 
                cartao_vencimento = NULL, 
                cartao_cvv = NULL 
                WHERE id = '$id_aluno'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Método de pagamento atualizado para $metodo!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
?>