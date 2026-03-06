<?php
session_start();
$conn = new mysqli("localhost", "root", "", "academia_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha']; 

    $sql = "UPDATE alunos SET senha = '$senha' WHERE email = '$email'";

    if ($conn->query($sql) === TRUE) {
        $result = $conn->query("SELECT * FROM alunos WHERE email = '$email'");
        $_SESSION['aluno'] = $result->fetch_assoc();
        
        header("Location: dashboard.php");
    } else {
        echo "Erro ao ativar conta.";
    }
}
?>