<?php
// Ajustando caminhos para subir duas pastas (../../) até a raiz do projeto
require_once "../../config/config.php";
include "../../includes/cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../../produtos.php");
    exit;
}

// Carrega os dados atuais do produto
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    echo "<div class='alert alert-danger shadow-sm rounded-4'><i class='bi bi-exclamation-octagon-fill me-2'></i>Produto não encontrado.</div>";
    include "../../includes/rodape.php";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $preco = floatval($_POST['preco'] ?? 0);
    $estoque = intval($_POST['estoque'] ?? 0);
    $nome_imagem = $produto['imagem'] ?? null; // Mantém a imagem atual caso não envie outra

    if ($preco <= 0) {
        $erro = "O preço precisa ser maior que zero!";
    } elseif ($estoque < 0) {
        $erro = "O estoque não pode ser negativo!";
    } else {
        // Processamento do Upload da Foto de forma segura
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['imagem']['tmp_name'];
            $fileName = $_FILES['imagem']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Extensões permitidas
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                // Centraliza a pasta uploads na raiz principal do projeto
                $diretorio_uploads = "../../uploads";
                if (!is_dir($diretorio_uploads)) {
                    mkdir($diretorio_uploads, 0755, true);
                }
                
                // Gera um nome único para o arquivo para evitar duplicações
                $novo_nome_imagem = uniqid('prod_', true) . '.' . $fileExtension;
                $dest_path = $diretorio_uploads . '/' . $novo_nome_imagem;
                
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Se o upload deu certo, remove a foto antiga do servidor (se houver uma)
                    if (!empty($produto['imagem']) && file_exists($diretorio_uploads . '/' . $produto['imagem'])) {
                        unlink($diretorio_uploads . '/' . $produto['imagem']);
                    }
                    $nome_imagem = $novo_nome_imagem;
                }
            } else {
                $erro = "Formato de imagem inválido! Use JPG, JPEG, PNG, WEBP ou GIF.";
            }
        }

        // Se não houver erros de upload ou validação, executa a atualização
        if (!isset($erro)) {
            $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?");
            $stmt->execute([$nome, $descricao, $preco, $estoque, $nome_imagem, $id]);
            
            header("Location: ../../produtos.php");
            exit;
        }
    }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Produto</h5>
    </div>
    <div class="card-body">
        
        <?php if (isset($erro)): ?>
            <div class='alert alert-danger shadow-sm rounded-4'>
                <i class='bi bi-exclamation-triangle-fill me-2'></i><?= $erro ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Nome do Produto:</label>
                <input type="text" class="form-control" name="nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? $produto['nome']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Descrição:</label>
                <textarea class="form-control" name="descricao" rows="3"><?php echo htmlspecialchars($_POST['descricao'] ?? $produto['descricao']); ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium text-secondary">Preço (R$):</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" step="0.01" class="form-control" name="preco" value="<?php echo htmlspecialchars($_POST['preco'] ?? $produto['preco']); ?>" required>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium text-secondary">Quantidade em Estoque:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                        <input type="number" class="form-control" name="estoque" value="<?php echo htmlspecialchars($_POST['estoque'] ?? $produto['estoque']); ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-medium text-secondary">Foto do Produto:</label>
                <?php if (!empty($produto['imagem'])): ?>
                    <div class="d-flex align-items-center gap-3 mb-3 p-2 border rounded bg-light" style="max-width: max-content;">
                        <img src="../../uploads/<?php echo $produto['imagem']; ?>" width="65" height="65" style="object-fit: cover;" class="rounded shadow-sm">
                        <div>
                            <small class="text-dark fw-medium d-block">Imagem Atual</small>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Salva no servidor</small>
                        </div>
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" name="imagem" accept="image/*">
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="../../produtos.php" class="btn btn-secondary px-4">Cancelar</a>
                <button type="submit" class="btn btn-warning fw-medium px-4">Atualizar Produto</button>
            </div>
        </form>
    </div>
</div>

<?php include "../../includes/rodape.php"; ?>