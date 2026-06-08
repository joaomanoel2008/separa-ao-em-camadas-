<?php
// Ajustando caminhos para subir duas pastas (../../) até a raiz do projeto
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $preco = floatval($_POST['preco'] ?? 0);
    $estoque = intval($_POST['estoque'] ?? 0);
    $nome_foto = null;

    if ($preco <= 0) {
        $erro = "O preço precisa ser maior que zero!";
    } elseif ($estoque < 0) {
        $erro = "O estoque não pode ser negativo!";
    } else {
        if (!empty($_FILES['imagem']['name'])) {
            $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nome_foto = uniqid() . "." . $extensao;
            
            // Garante que o caminho da pasta uploads aponte sempre para a raiz principal
            $diretorio_uploads = "../../uploads";
            if (!is_dir($diretorio_uploads)) {
                mkdir($diretorio_uploads, 0755, true);
            } 
            move_uploaded_file($_FILES['imagem']['tmp_name'], $diretorio_uploads . "/" . $nome_foto);
        }
        
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $descricao, $preco, $estoque, $nome_foto]);
        
        // Redireciona para a listagem de produtos localizada na raiz
        header("Location: ../../produtos.php");
        exit;
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-box-seam-fill me-2"></i>Novo Produto</h5>
    </div>
    <div class="card-body">
        
        <?php if (isset($erro)): ?>
            <div class='alert alert-danger shadow-sm rounded-4'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i><?= $erro ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Nome do Produto</label>
                <input type="text" class="form-control" name="nome" placeholder="Ex: Motor Elétrico" value="<?= isset($nome) ? htmlspecialchars($nome) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Descrição</label>
                <textarea class="form-control" name="descricao" rows="3" placeholder="Detalhes do product..."><?= isset($descricao) ? htmlspecialchars($descricao) : '' ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium text-secondary">Preço (R$)</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" class="form-control" name="preco" step="0.01" placeholder="0.00" value="<?= isset($preco) && $preco > 0 ? htmlspecialchars($preco) : '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium text-secondary">Estoque</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                        <input type="number" class="form-control" name="estoque" placeholder="0" value="<?= isset($estoque) && $estoque >= 0 ? htmlspecialchars($estoque) : '' ?>" required>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium text-secondary">Foto do Produto</label>
                <input type="file" class="form-control" name="imagem" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fs-5">
                <i class="bi bi-check2-circle me-2"></i>Salvar Produto
            </button>
            <a href="../../produtos.php" class="btn btn-light w-100 mt-2 text-muted">Cancelar</a>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>