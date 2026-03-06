<?php
$conn = new mysqli("localhost", "root", "", "academia_db");

if ($conn->connect_error) {
    die("Falha na conexão local: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome      = mysqli_real_escape_string($conn, $_POST['nome']);
    $cpf       = mysqli_real_escape_string($conn, $_POST['cpf']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $senha     = mysqli_real_escape_string($conn, $_POST['senha']);
    $endereco  = mysqli_real_escape_string($conn, $_POST['endereco']);
    $plano     = mysqli_real_escape_string($conn, $_POST['plano']);
    $pagamento = mysqli_real_escape_string($conn, $_POST['pagamento']);

    $sql = "INSERT INTO alunos (nome, cpf, email, senha, endereco, plano, metodo_pagamento) 
            VALUES ('$nome', '$cpf', '$email', '$senha', '$endereco', '$plano', '$pagamento')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Matrícula realizada com sucesso pela Launchcode! Agora você já pode acessar seu treino.');
                window.location.href='login.php';
              </script>";
        exit();
    } else {
        echo "Erro ao processar matrícula no banco local: " . $conn->error;
    }
}

$conn->close();
?>