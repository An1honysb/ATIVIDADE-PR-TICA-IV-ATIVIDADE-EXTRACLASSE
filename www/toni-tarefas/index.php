<?php
session_start();
require_once 'config/db.php';

// Mensagem de sucesso após cadastro
$sucesso = '';
if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'ok') {
    $sucesso = 'Cadastro realizado com sucesso! Faça login.';
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/navbar.php'; ?>

<div class="container" style="max-width: 420px;">
    <h2 class="mb-4">Login</h2>
    <?php if ($sucesso): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
    <?php endif; ?>
    <div id="mensagem-erro"></div>
    <form id="form-login" method="post" autocomplete="off">
        <div class="mb-3">
            <label for="email" class="form-label">E-mail:</label>
            <input type="email" class="form-control" id="email" name="email" required autofocus>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha:</label>
            <input type="password" class="form-control" id="senha" name="senha" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary w-100">Entrar</button>
        <div class="text-center mt-3">
            <a href="src/auth/register.php">Criar uma conta</a>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#form-login').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: 'src/auth/login.php',
        type: 'POST',
        data: {
            email: $('#email').val(),
            senha: $('#senha').val()
        },
        dataType: 'json',
        success: function(resposta) {
            if (resposta.sucesso) {
                window.location.href = 'public/index.php';
            } else {
                $('#mensagem-erro').html('<div class="alert alert-danger">'+resposta.mensagem+'</div>');
            }
        },
        error: function() {
            $('#mensagem-erro').html('<div class="alert alert-danger">Erro na conexão com o servidor.</div>');
        }
    });
});
</script>

<?php include 'templates/footer.php'; ?>
