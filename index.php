<?php 
// Puxando as configurações e as funções utilitárias da nova estrutura de pastas
require_once "config/config.php";
include "includes/cabecalho.php";
require_once "includes/funcoes.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Contatos</h3>
    <a href="modulos/contatos/cadastro.php" class="btn btn-success shadow-sm">
        <i class="bi bi-person-plus-fill me-1"></i> + Novo Contato
    </a>
</div>

<?php
// Busca os dados através da função herdada
$contatos = obterContatos($pdo);

// Chamamos a função passando o segundo parâmetro opcional (o caminho base) 
// para que os botões "Editar" e "Excluir" apontem para dentro de modulos/contatos/
exibirTabelaContatos($contatos, 'modulos/contatos/');

include "includes/rodape.php"; 
?>