<?php
// Caminhos ajustados para subir dois níveis e alcançar as pastas corretas
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../clientes.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    echo "<div class='alert alert-danger shadow-sm rounded-4'><i class='bi bi-exclamation-octagon-fill me-2'></i>Cliente não encontrado.</div>";
    include "../../includes/rodape.php";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $endereco = $_POST['endereco'] ?? '';

    if (strlen($cpf) !== 14) {
        $erro = "O CPF deve ter o formato 000.000.000-00 (14 caracteres).";
    } else {
        $stmt = $pdo->prepare("UPDATE clientes SET nome = ?, cpf = ?, email = ?, endereco = ? WHERE id = ?");
        $stmt->execute([$nome, $cpf, $email, $endereco, $id]);
        header("Location: ../../clientes.php");
        exit;
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Cliente</h5>
    </div>
    <div class="card-body">
        
        <?php if (isset($erro)): ?>
            <div class='alert alert-danger shadow-sm rounded-4'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i><?= $erro ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Nome:</label>
                <input type="text" class="form-control" name="nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? $cliente['nome']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">CPF:</label>
                <input type="text" class="form-control" name="cpf" placeholder="000.000.000-00" value="<?php echo htmlspecialchars($_POST['cpf'] ?? $cliente['cpf']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">E-mail:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $cliente['email']); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Endereço:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" class="form-control" name="endereco" value="<?php echo htmlspecialchars($_POST['endereco'] ?? $cliente['endereco']); ?>">
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="../../clientes.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning fw-medium">Atualizar Dados</button>
            </div>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>