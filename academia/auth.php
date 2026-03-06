<?php

include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);

    $check_personal = $conn->query("SELECT * FROM personais WHERE email = '$email' AND senha = '$senha'");
    
    if ($check_personal->num_rows > 0) {
        $dados_p = $check_personal->fetch_assoc();
        $_SESSION['personal'] = [
            'id' => $dados_p['id'],
            'nome' => $dados_p['nome'],
            'especialidade' => $dados_p['especialidade']
        ];
        header("Location: admin.php"); 
        exit();
    }

    $check_aluno = $conn->query("SELECT * FROM alunos WHERE email = '$email' AND senha = '$senha'");
    
    if ($check_aluno->num_rows > 0) {
        $dados_a = $check_aluno->fetch_assoc();
        $_SESSION['aluno'] = [
            'id' => $dados_a['id'],
            'nome' => $dados_a['nome'],
            'plano' => $dados_a['plano']
        ];
        header("Location: dashboard.php"); 
        exit();
    }


    echo "<script>alert('E-mail ou Senha incorretos!'); window.location='login.php';</script>";
}
?>