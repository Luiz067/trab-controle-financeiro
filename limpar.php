<?php
require_once 'sessao.php';
require_once 'funcoes.php';

protegerPagina();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    limparHistorico();
}

header('Location: index.php?limpo=1');
exit;