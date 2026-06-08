<?php
// Subindo dois níveis (../../) para localizar os arquivos de configuração e layout
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../index.php");
    exit;
}

// Carrega os dados atuais do contato
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = ?");
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    echo "<div class='alert alert-danger shadow-sm rounded-4'><i class='bi bi-exclamation-octagon-fill me-2'></i>Contato não encontrado.</div>";
    include "../../includes/rodape.php";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';

    if (!empty($nome) && !empty($email)) {
        $stmt = $pdo->prepare("UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?");
        $stmt->execute([$nome, $email, $telefone, $id]);
        header("Location: ../../index.php");
        exit;
    } else {
        $erro = "Nome e E-mail são obrigatórios!";
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Contato</h5>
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
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? $contato['nome']); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">E-mail:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $contato['email']); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Telefone:</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" class="form-control" name="telefone" value="<?php echo htmlspecialchars($_POST['telephone'] ?? $contato['telefone']); ?>">
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="../../index.php" class="btn btn-secondary px-4">Cancelar</a>
                <button type="submit" class="btn btn-warning fw-medium px-4">Atualizar Dados</button>
            </div>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>