<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$id = $_SESSION['usuario_id'];
$stmtPendentes = $pdo->prepare("SELECT COUNT(*) AS total_pendentes FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmtPendentes->execute([$id]);
$pendentes = $stmtPendentes->fetchColumn();

$stmtConcluidas = $pdo->prepare("SELECT COUNT(*) AS total_concluidas FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmtConcluidas->execute([$id]);
$concluidas = $stmtConcluidas->fetchColumn();

// Busca as tarefas pendentes para exibir abaixo do gráfico
$stmtTarefas = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmtTarefas->execute([$id]);
$tarefas = $stmtTarefas->fetchAll();
?>

<?php include '../templates/header.php'; ?>
<?php include '../templates/navbar.php'; ?>

<div class="container">
    <div class="resumo-de-tarefas">
        <h2>Bem-vindo ao Toni Tarefas</h2>
        <canvas id="grafico-tarefas"></canvas>
    </div>

    <h3 class="mt-4">Tarefas Pendentes</h3>
    <?php if (empty($tarefas)): ?>
        <p>Você não tem tarefas pendentes.</p>
    <?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descrição</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($tarefas as $tarefa): ?>
            <tr>
                <td><?php echo htmlspecialchars($tarefa['titulo']); ?></td>
                <td><?php echo htmlspecialchars($tarefa['descricao']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($tarefa['data_criacao'])); ?></td>
                <td>
                    <a href="../src/tarefas/concluir.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-success btn-sm" title="Concluir">✔</a>
                    <a href="../src/tarefas/editar.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-warning btn-sm" title="Editar">✏️</a>
                    <a href="../src/tarefas/remover.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-danger btn-sm" title="Remover" onclick="return confirm('Tem certeza?')">🗑️</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif; ?>
    <a href="../src/tarefas/adicionar.php" class="btn btn-primary">+ Nova Tarefa</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('grafico-tarefas').getContext('2d');
var chart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pendentes', 'Concluídas'],
        datasets: [{
            data: [<?php echo $pendentes; ?>, <?php echo $concluidas; ?>],
            backgroundColor: ['#f39c12', '#2ecc71']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true // Opcional: permite o canvas “esticar” conforme pai/div
    }
});
</script>


<?php include '../templates/footer.php'; ?>
