<?php
session_start();
require_once '../../config/db.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmaSenha = $_POST['confirma_senha'] ?? '';

    if ($usuario === '' || $email === '' || $senha === '' || $confirmaSenha === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif ($senha !== $confirmaSenha) {
        $erro = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        // Checa se já existe usuário/e-mail
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? OR nome = ?");
        $stmt->execute([$email, $usuario]);
        if ($stmt->fetch()) {
            $erro = 'E-mail ou usuário já cadastrados!';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$usuario, $email, $hash]);
            $sucesso = 'Cadastro realizado com sucesso! Faça login para continuar.';
            // Redireciona para login (opcional)
            header('Location: ../../index.php');
            exit;
        }
    }
}
?>

<?php include '../../templates/header.php'; ?>
<?php include '../../templates/navbar.php'; ?>

<div class="container" style="max-width: 420px;">
    <h2 class="mb-4">Cadastro</h2>
    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>
    <?php if ($sucesso): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuário:</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha:</label>
            <input type="password" class="form-control" id="senha" name="senha" minlength="6" required>
        </div>
        <div class="mb-3">
            <label for="confirma_senha" class="form-label">Confirmar Senha:</label>
            <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        <div class="text-center mt-3">
            <a href="../../index.php">Já tem conta? Entrar</a>
        </div>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
