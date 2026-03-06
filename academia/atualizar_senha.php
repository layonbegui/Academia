<?php
session_start();


if (!isset($_SESSION['aluno'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "academia_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nova_senha = mysqli_real_escape_string($conn, $_POST['nova_senha']);
    $id_aluno = $_SESSION['aluno']['id'];

    // Atualiza a senha na tabela 'alunos'
    $sql = "UPDATE alunos SET senha = '$nova_senha' WHERE id = '$id_aluno'";

    if ($conn->query($sql) === TRUE) {
        // Atualiza a senha na sessão atual também para evitar conflitos
        $_SESSION['aluno']['senha'] = $nova_senha;

        echo "<script>
                alert('Senha atualizada com sucesso!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
?>