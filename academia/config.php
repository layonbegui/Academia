<?php

$host = "localhost";   
$user = "root";        
$pass = "";             
$db   = "academia_db";  

$conn = new mysqli($host, $user, $pass, $db);

$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados da academia: " . $conn->connect_error);
}

if (!defined('ACADEMIA_NOME')) define('ACADEMIA_NOME', 'IRON FIT');
if (!defined('MOEDA')) define('MOEDA', 'R$');

$pacotes = [
    'Mensal' => [
        'valor' => 119.00,
        'descricao' => 'Acesso total mensal',
        'parcelas' => 1
    ],
    'Família' => [
        'valor' => 199.00,
        'descricao' => 'Até 3 pessoas da mesma família',
        'parcelas' => 1
    ],
    'Trimestral' => [
        'valor' => 239.70,
        'descricao' => 'Plano de 3 meses',
        'parcelas' => 3
    ],
    'Anual' => [
        'valor' => 1078.80,
        'descricao' => 'Plano fidelidade 12 meses',
        'parcelas' => 12
    ],
];

?>