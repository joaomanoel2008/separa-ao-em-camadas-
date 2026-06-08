<?php
// Caminhos atualizados para subir dois níveis (../../) até a raiz do projeto
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../../index.php");
    exit;
}
?>

<div class="card border-danger shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Atenção!</h5>
    </div>
    <div class="card-body text-center py-4">
        <i class="bi bi-person-x text-danger fs-1 mb-3 d-block"></i>
        <p class="fs-5 text-dark fw-medium mb-1">Tem certeza que deseja deletar este contato?</p>
        <p class="text-muted small">Esta ação é permanente e removerá o contato da sua agenda.</p>
        
        <form method="POST" class="d-flex justify-content-center gap-3 mt-4">
            <a href="../../index.php" class="btn btn-secondary px-4">Cancelar</a>
            <button type="submit" class="btn btn-danger px-4 fw-medium shadow-sm">Sim, Deletar</button>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>