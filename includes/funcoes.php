<?php
// Busca todos os contatos do banco de dados
function obterContatos(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM contatos ORDER BY id DESC");
    return $stmt->fetchAll();
}

// Cria a tabela estilizada com Bootstrap 5 na página
// Adicionamos o parâmetro $caminhoBase para flexibilizar as URLs de ação
function exibirTabelaContatos(array $contatos, string $caminhoBase = ''): void {
    if (empty($contatos)) {
        echo "<div class='alert alert-info shadow-sm rounded'>Nenhum contato cadastrado no momento.</div>";
        return;
    }

    echo "<div class='table-responsive shadow-sm rounded bg-white'>
            <table class='table table-striped table-hover table-bordered align-middle mb-0'>
                <thead class='table-dark'>
                    <tr>
                        <th style='width: 80px;' class='text-center'>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th style='width: 180px;' class='text-center'>Ações</th>
                    </tr>
                </thead>
                <tbody>";

    foreach ($contatos as $c) {
        echo "<tr>";
        echo "<td class='text-center'><span class='badge bg-secondary px-2 py-1'>" . htmlspecialchars($c['id']) . "</span></td>";
        echo "<td class='fw-semibold text-dark'>" . htmlspecialchars($c['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($c['email']) . "</td>";
        echo "<td>" . htmlspecialchars($c['telefone']) . "</td>";
        echo "<td class='text-center'>
                <div class='d-inline-flex gap-2'>
                    <a href='" . $caminhoBase . "editar_contato.php?id=" . $c['id'] . "' class='btn btn-warning btn-sm px-3 shadow-sm fw-medium'>Editar</a>
                    <a href='" . $caminhoBase . "excluir_contato.php?id=" . $c['id'] . "' class='btn btn-danger btn-sm px-3 shadow-sm fw-medium'>Excluir</a>
                </div>
              </td>";
        echo "</tr>";
    }
    
    echo "</tbody></table></div>";
}
?>