<?php
// Buscando as configurações dentro da nova pasta config
require_once "config/config.php";
include "includes/cabecalho.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Clientes</h3>
    <a href="modulos/clientes/cadastro.php" class="btn btn-success shadow-sm">
        <i class="bi bi-person-plus-fill me-1"></i> + Novo Cliente
    </a>
</div>

<?php
$stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
$clientes = $stmt->fetchAll();

if (empty($clientes)) {
    echo "<div class='alert alert-info shadow-sm rounded'>Nenhum cliente cadastrado.</div>";
} else {
    echo "<div class='table-responsive shadow-sm rounded bg-white'>
            <table class='table table-striped table-hover table-bordered align-middle mb-0'>
                <thead class='table-dark'>
                    <tr>
                        <th style='width: 80px;' class='text-center'>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-mail</th>
                        <th>Endereço</th>
                        <th style='width: 180px;' class='text-center'>Ações</th>
                    </tr>
                </thead>
                <tbody>";
                
    foreach ($clientes as $c) {
        echo "<tr>";
        echo "<td class='text-center'><span class='badge bg-secondary'>" . htmlspecialchars($c['id']) . "</span></td>";
        echo "<td class='fw-semibold text-dark'>" . htmlspecialchars($c['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($c['cpf']) . "</td>";
        echo "<td>" . htmlspecialchars($c['email']) . "</td>";
        echo "<td>" . htmlspecialchars($c['endereco']) . "</td>";
        
        // Links das ações atualizados para a nova pasta de módulos
        echo "<td class='text-center'>
                <div class='d-inline-flex gap-2'>
                    <a href='modulos/clientes/editar.php?id=" . $c['id'] . "' class='btn btn-warning btn-sm px-3 shadow-sm fw-medium'>Editar</a>
                    <a href='modulos/clientes/excluir.php?id=" . $c['id'] . "' class='btn btn-danger btn-sm px-3 shadow-sm fw-medium'>Excluir</a>
                </div>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}

include "includes/rodape.php";
?>