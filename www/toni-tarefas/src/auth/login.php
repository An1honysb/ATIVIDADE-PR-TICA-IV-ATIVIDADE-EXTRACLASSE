<?php
require_once '../../config/db.php';
session_start();

header('Content-Type: application/json');
$resposta = ['sucesso' => false, 'mensagem' => 'Login ou senha inválidos.'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $resposta = ['sucesso' => true, 'mensagem' => 'Login realizado com sucesso!'];
    }
}

echo json_encode($resposta);
