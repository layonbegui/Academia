<?php
$host = "sql206.infinityfree.com"; 
$user = "if0_41034762";           
$pass = "osZzsKz5kUA";         
$db   = "if0_41034762_ironfit";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $whatsapp = $_POST['whatsapp'];
    $plano = $_POST['plano_interesse'];

    $sql = "INSERT INTO interessados (nome, whatsapp, plano) VALUES ('$nome', '$whatsapp', '$plano')";
    
    if ($conn->query($sql) === TRUE) {
        $numero_academia = "5544997056141"; 
        $mensagem = "Olá! Meu nome é $nome. Vi o site e quero saber mais sobre o plano: " . strtoupper($plano);
        
        header("Location: https://wa.me/$numero_academia?text=" . urlencode($mensagem));
        exit();
    } else {
        echo "Erro ao salvar: " . $conn->error;
    }
}

$conn->close();
?>