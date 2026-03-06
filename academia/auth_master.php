<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    
    if ($usuario === "layon" && $senha === "lorde231") {
        $_SESSION['master_logado'] = true;
        header("Location: master.php");
        exit(); 
    } else {
        echo "<script>alert('Acesso negado, Lorde!'); window.location='login_master.php';</script>";
        exit();
    }
}
?>