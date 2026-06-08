<?php
// Ajuste dos caminhos voltando duas pastas (../../) para alcançar a raiz
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $endereco = $_POST['endereco'] ?? '';

    if (strlen($cpf) !== 14) {
        $erro = "O CPF deve ter o formato 000.000.000-00 (14 caracteres).";
    } else {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, cpf, email, endereco) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $cpf, $email, $endereco]);
        
        // Ajuste no redirecionamento para voltar à listagem que estará na raiz ou no módulo
        header("Location: ../../clientes.php");
        exit;
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Novo Cliente</h5>
    </div>
    <div class="card-body">
        
        <?php if (isset($erro)): ?>
            <div class='alert alert-danger shadow-sm rounded-4'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i><?= $erro ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Nome</label>
                <input type="text" class="form-control" name="nome" placeholder="Nome Completo" value="<?= isset($nome) ? htmlspecialchars($nome) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">CPF</label>
                <input type="text" class="form-control" name="cpf" placeholder="000.000.000-00" value="<?= isset($cpf) ? htmlspecialchars($cpf) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email" placeholder="maria@email.com" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium text-secondary">Endereço</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" class="form-control" name="endereco" value="<?= isset($endereco) ? htmlspecialchars($endereco) : '' ?>" placeholder="Rua das Flores, 123">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fs-5">
                <i class="bi bi-check2-circle me-2"></i>Salvar Cliente
            </button>
            <a href="../../clientes.php" class="btn btn-light w-100 mt-2 text-muted">Cancelar</a>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>