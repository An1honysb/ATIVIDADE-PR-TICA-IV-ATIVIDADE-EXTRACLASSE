<?php
session_start();
require_once '../../config/db.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = $_SESSION['usuario_id'];

// Busca e filtro
$statusFiltro = isset($_GET['status']) ? $_GET['status'] : '';
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// Monta a query
$sql = "SELECT id, titulo, descricao, concluida, data_criacao
        FROM tarefas
        WHERE usuario_id = :usuario_id ";

$params = ['usuario_id' => $id];

if ($statusFiltro !== '') {
    $sql .= " AND concluida = :status ";
    $params['status'] = $statusFiltro;
}

if ($busca !== '') {
    $sql .= " AND descricao LIKE :busca ";
    $params['busca'] = "%" . $busca . "%";
}

$sql .= " ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll();
?>

<?php include '../../templates/header.php'; ?>
<?php include '../../templates/navbar.php'; ?>

<div class="container">
    <h2>Minhas Tarefas</h2>
    <!-- Formulário de busca/filtro -->
    <form class="row mb-4" method="get">
        <div class="col-md-4">
            <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>" class="form-control" placeholder="Buscar por descrição">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Todas</option>
                <option value="0" <?php if($statusFiltro === '0') echo 'selected'; ?>>Pendentes</option>
                <option value="1" <?php if($statusFiltro === '1') echo 'selected'; ?>>Concluídas</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary" type="submit">Filtrar</button>
        </div>
        <div class="col-md-3 text-end">
            <a href="adicionar.php" class="btn btn-success">+ Nova Tarefa</a>
        </div>
    </form>

    <!-- Lista de tarefas -->
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descrição</th>
                <th>Status</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($tarefas as $tarefa): ?>
            <tr>
                <td><?php echo htmlspecialchars($tarefa['titulo']); ?></td>
                <td><?php echo htmlspecialchars($tarefa['descricao']); ?></td>
                <td>
                    <?php echo $tarefa['concluida'] ? 'Concluída' : 'Pendente'; ?>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($tarefa['data_criacao'])); ?></td>
                <td>
                    <?php if (!$tarefa['concluida']): ?>
                        <a href="concluir.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-sm btn-success" title="Marcar como concluída">✔</a>
                    <?php endif; ?>
                    <a href="editar.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-sm btn-warning" title="Editar">✏️</a>
                    <a href="remover.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-sm btn-danger" title="Remover" onclick="return confirm('Tem certeza?');">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../templates/footer.php'; ?>
