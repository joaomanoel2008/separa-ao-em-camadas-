<?php
// Caminhos ajustados para subir duas pastas (../../) e alcançar a raiz do projeto
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';

    if (!empty($nome) && !empty($email)) {
        $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $telefone]);
        
        // Redireciona de volta para a index principal que está na raiz
        header("Location: ../../index.php");
        exit;
    } else {
        $erro = "Nome e E-mail são obrigatórios!";
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Novo Contato</h5>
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
                    <input type="text" class="form-control" name="nome" placeholder="Nome do Contato" value="<?= isset($nome) ? htmlspecialchars($nome) : '' ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">E-mail:</label> 
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" placeholder="exemplo@email.com" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Telefone:</label> 
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" class="form-control" name="telefone" placeholder="(00) 00000-0000" value="<?= isset($telefone) ? htmlspecialchars($telefone) : '' ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-2 fs-5 mt-2">
                <i class="bi bi-check2-circle me-2"></i>Salvar Contato
            </button>
            <a href="../../index.php" class="btn btn-light w-100 mt-2 text-muted">Cancelar</a>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>