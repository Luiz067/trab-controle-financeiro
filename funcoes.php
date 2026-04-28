<?php

function usuarioEstaLogado()
{
    return isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true;
}

function protegerPagina()
{
    if (!usuarioEstaLogado()) {
        header('Location: login.php');
        exit;
    }
}

function validarLogin($usuario, $senha)
{
    $usuarioFixo = 'admin';
    $senhaHash = password_hash('123456', PASSWORD_DEFAULT);

    if ($usuario === $usuarioFixo && password_verify($senha, $senhaHash)) {
        return true;
    }

    return false;
}

function cadastrarTransacao($nome, $valor, $tipo)
{
    $nome = trim($nome);
    $valor = str_replace(',', '.', trim($valor));
    $tipo = strtolower(trim($tipo));

    if ($nome === '' || $valor === '' || !is_numeric($valor)) {
        return false;
    }

    $valor = (float) $valor;

    if ($valor <= 0) {
        return false;
    }

    switch ($tipo) {
        case 'receita':
            $tipoFormatado = 'Receita';
            break;
        case 'despesa':
            $tipoFormatado = 'Despesa';
            break;
        default:
            return false;
    }

    $_SESSION['transacoes'][] = [
        'nome' => ucwords(strtolower($nome)),
        'valor' => $valor,
        'tipo' => $tipo,
        'tipo_formatado' => $tipoFormatado,
        'data' => date('d/m/Y H:i:s')
    ];

    return true;
}

function calcularSaldo($transacoes)
{
    $saldo = 0;

    foreach ($transacoes as $transacao) {
        if ($transacao['tipo'] === 'receita') {
            $saldo += $transacao['valor'];
        } else {
            $saldo -= $transacao['valor'];
        }
    }

    return $saldo;
}

function calcularTotalReceitas($transacoes)
{
    $total = 0;

    foreach ($transacoes as $transacao) {
        if ($transacao['tipo'] === 'receita') {
            $total += $transacao['valor'];
        }
    }

    return $total;
}

function calcularTotalDespesas($transacoes)
{
    $total = 0;

    foreach ($transacoes as $transacao) {
        if ($transacao['tipo'] === 'despesa') {
            $total += $transacao['valor'];
        }
    }

    return $total;
}

function calcularPercentualDespesa($valor, $totalDespesas)
{
    if ($totalDespesas <= 0) {
        return 0;
    }

    return ($valor / $totalDespesas) * 100;
}

function formatarMoeda($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function formatarPercentual($valor)
{
    return number_format((float) $valor, 2, ',', '.') . '%';
}

function obterImpactoSaldo($transacao)
{
    switch ($transacao['tipo']) {
        case 'receita':
            return '+ ' . formatarMoeda($transacao['valor']);
        case 'despesa':
            return '- ' . formatarMoeda($transacao['valor']);
        default:
            return formatarMoeda(0);
    }
}

function filtrarTransacoes($transacoes, $filtro)
{
    $resultado = [];

    for ($i = 0; $i < count($transacoes); $i++) {
        if ($filtro === 'todos') {
            $resultado[] = $transacoes[$i];
        } else if ($transacoes[$i]['tipo'] === $filtro) {
            $resultado[] = $transacoes[$i];
        }
    }

    return $resultado;
}

function limparHistorico()
{
    $_SESSION['transacoes'] = [];
}