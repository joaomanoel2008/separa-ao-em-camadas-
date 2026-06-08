<?php
// Ajustando os caminhos para subir dois níveis (../../) até a raiz do projeto
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../clientes.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../../clientes.php");
    exit;
}
?>

<div class="card border-danger shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Atenção!</h5>
    </div>
    <div class="card-body text-center py-4">
        <i class="bi bi-trash3 text-danger fs-1 mb-3 d-block"></i>
        <p class="fs-5 text-dark fw-medium mb-1">Tem certeza que deseja deletar este cliente?</p>
        <p class="text-muted small">Esta ação é permanente e não poderá ser desfeita.</p>
        
        <form method="POST" class="d-flex justify-content-center gap-3 mt-4">
            <a href="../../clientes.php" class="btn btn-secondary px-4">Cancelar</a>
            <button type="submit" class="btn btn-danger px-4 fw-medium">Sim, Deletar</button>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>