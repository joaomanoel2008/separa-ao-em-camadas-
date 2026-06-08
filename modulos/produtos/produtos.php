<?php
// Buscando as configurações dentro do novo mapeamento de pastas
require_once "config/config.php";
include "includes/cabecalho.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Produtos</h3>
    <a href="modulos/produtos/cadastro.php" class="btn btn-success shadow-sm">
        <i class="bi bi-box-seam-fill me-1"></i> + Novo Produto
    </a>
</div>

<?php
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll();

if (empty($produtos)) {
    echo "<div class='alert alert-info shadow-sm rounded'>Nenhum produto cadastrado.</div>";
} else {
    echo "<div class='table-responsive shadow-sm rounded bg-white'>
            <table class='table table-striped table-hover table-bordered align-middle mb-0'>
                <thead class='table-dark'>
                    <tr>
                        <th style='width: 90px;' class='text-center'>Imagem</th>
                        <th>Produto</th>
                        <th>Descrição</th>
                        <th style='width: 130px;'>Preço</th>
                        <th style='width: 140px;' class='text-center'>Estoque</th>
                        <th style='width: 180px;' class='text-center'>Ações</th>
                    </tr>
                </thead>
                <tbody>";
                
    foreach ($produtos as $p) {
        // Se houver foto, busca na pasta uploads da raiz. Se não, gera um bloco visual cinza com ícone
        if (!empty($p['imagem']) && file_exists('uploads/' . $p['imagem'])) {
            $fotoHtml = "<img src='uploads/" . $p['imagem'] . "' width='50' height='50' style='object-fit: cover;' class='rounded shadow-sm'>";
        } else {
            $fotoHtml = "<div class='bg-light text-muted rounded d-flex align-items-center justify-content-center mx-auto shadow-sm' style='width: 50px; height: 50px;'><i class='bi bi-image fs-4'></i></div>";
        }

        echo "<tr>";
        echo "<td class='text-center'>" . $fotoHtml . "</td>";
        echo "<td class='fw-semibold text-dark'>" . htmlspecialchars($p['nome'] ?? '') . "</td>";
        echo "<td class='text-muted small'>" . htmlspecialchars($p['descricao'] ?? '') . "</td>";
        echo "<td class='fw-bold text-success'>R$ " . number_format($p['preco'] ?? 0, 2, ',', '.') . "</td>";
        echo "<td class='text-center'><span class='badge bg-info text-dark px-2 py-1'>" . htmlspecialchars($p['estoque'] ?? 0) . " un.</span></td>";
        
        // Links das ações remapeados para a pasta modulos/produtos/
        echo "<td class='text-center'>
                <div class='d-inline-flex gap-2'>
                    <a href='modulos/produtos/editar.php?id=" . $p['id'] . "' class='btn btn-warning btn-sm px-3 shadow-sm fw-medium'>Editar</a>
                    <a href='modulos/produtos/excluir.php?id=" . $p['id'] . "' class='btn btn-danger btn-sm px-3 shadow-sm fw-medium'>Excluir</a>
                </div>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}

include "includes/rodape.php";
?>