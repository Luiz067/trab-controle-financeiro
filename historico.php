<?php
require_once 'sessao.php';
require_once 'funcoes.php';

protegerPagina();

$filtro = isset($_GET['filtro']) ? strtolower(trim($_GET['filtro'])) : 'todos';

if ($filtro !== 'todos' && $filtro !== 'receita' && $filtro !== 'despesa') {
    $filtro = 'todos';
}

$transacoes = $_SESSION['transacoes'];
$transacoesFiltradas = filtrarTransacoes($transacoes, $filtro);
$totalDespesas = calcularTotalDespesas($transacoes);
$saldoAtual = calcularSaldo($transacoes);

require_once 'cabecalho.php';
?>

<h2>Histórico de Transações</h2>

<p>Saldo atual: <strong><?php echo formatarMoeda($saldoAtual); ?></strong></p>

<p>
    Filtrar:
    <a href="historico.php?filtro=todos">Todos</a> |
    <a href="historico.php?filtro=receita">Receitas</a> |
    <a href="historico.php?filtro=despesa">Despesas</a>
</p>

<form method="post" action="limpar.php">
    <button type="submit">Limpar Histórico / Zerar Mês</button>
</form>

<br>

<?php if (count($transacoesFiltradas) === 0) { ?>
    <p>Nenhuma transação encontrada.</p>
<?php } else { ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>Nº</th>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Valor</th>
            <th>Impacto no Saldo</th>
            <th>Relevância da Despesa</th>
            <th>Data</th>
        </tr>

        <?php
        $contador = 1;
        foreach ($transacoesFiltradas as $transacao) {
            $percentual = 0;

            if ($transacao['tipo'] === 'despesa') {
                $percentual = calcularPercentualDespesa($transacao['valor'], $totalDespesas);
            }
        ?>
            <tr>
                <td><?php echo $contador; ?></td>
                <td><?php echo $transacao['nome']; ?></td>
                <td><?php echo $transacao['tipo_formatado']; ?></td>
                <td><?php echo formatarMoeda($transacao['valor']); ?></td>
                <td><?php echo obterImpactoSaldo($transacao); ?></td>
                <td>
                    <?php
                    if ($transacao['tipo'] === 'despesa') {
                        echo formatarPercentual($percentual);
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td><?php echo $transacao['data']; ?></td>
            </tr>
        <?php
            $contador++;
        }
        ?>
    </table>
<?php } ?>

<?php
require_once 'rodape.php';
?>