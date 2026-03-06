<?php


include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);

   
    $query = "SELECT * FROM personais WHERE email = '$email' AND senha = '$senha'";
    $resultado = $conn->query($query);

    if ($resultado && $resultado->num_rows > 0) {
        $dados = $resultado->fetch_assoc();

        $_SESSION['personal'] = [
            'id'             => $dados['id'],
            'nome'           => $dados['nome'],
            'email'          => $dados['email'],
            'especialidade'  => $dados['especialidade'] ?? 'Instrutor de Elite'
        ];

        header("Location: admin.php");
        exit();
    } else {
        echo "<script>alert('ACESSO NEGADO: Credenciais Inválidas.'); window.location='login_personal.php';</script>";
        exit();
    }
} else {
    header("Location: login_personal.php");
    exit();
}