<?php
require_once 'sessao.php';
require_once 'funcoes.php';

protegerPagina();

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';
    $valor = isset($_POST['valor']) ? $_POST['valor'] : '';
    $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';

    if (cadastrarTransacao($nome, $valor, $tipo)) {
        $mensagem = 'Transação cadastrada com sucesso.';
    } else {
        $mensagem = 'Preencha os dados corretamente.';
    }
}

if (isset($_GET['limpo']) && $_GET['limpo'] === '1') {
    $mensagem = 'Histórico limpo com sucesso.';
}

$transacoes = $_SESSION['transacoes'];
$saldo = calcularSaldo($transacoes);
$totalReceitas = calcularTotalReceitas($transacoes);
$totalDespesas = calcularTotalDespesas($transacoes);

require_once 'cabecalho.php';
?>

<h2>Dashboard Financeiro</h2>

<?php if ($mensagem !== '') { ?>
    <p><?php echo $mensagem; ?></p>
<?php } ?>

<h3>Resumo</h3>

<p>Saldo total: <strong><?php echo formatarMoeda($saldo); ?></strong></p>
<p>Total de receitas: <?php echo formatarMoeda($totalReceitas); ?></p>
<p>Total de despesas: <?php echo formatarMoeda($totalDespesas); ?></p>
<p>Total de transações: <?php echo count($transacoes); ?></p>

<h3>Nova Transação</h3>

<form method="post" action="index.php">
    <p>
        <label>Nome:</label><br>
        <input type="text" name="nome" required>
    </p>

    <p>
        <label>Valor:</label><br>
        <input type="text" name="valor" required>
    </p>

    <p>
        <label>Tipo:</label><br>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="receita">Receita</option>
            <option value="despesa">Despesa</option>
        </select>
    </p>

    <p>
        <button type="submit">Cadastrar</button>
    </p>
</form>

<h3>Gestão de Dados</h3>

<form method="post" action="limpar.php">
    <button type="submit">Limpar Histórico / Zerar Mês</button>
</form>

<h3>Últimas Transações</h3>

<?php if (count($transacoes) === 0) { ?>
    <p>Nenhuma transação cadastrada.</p>
<?php } else { ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Valor</th>
            <th>Impacto</th>
            <th>Data</th>
        </tr>

        <?php foreach (array_reverse($transacoes) as $transacao) { ?>
            <tr>
                <td><?php echo $transacao['nome']; ?></td>
                <td><?php echo $transacao['tipo_formatado']; ?></td>
                <td><?php echo formatarMoeda($transacao['valor']); ?></td>
                <td><?php echo obterImpactoSaldo($transacao); ?></td>
                <td><?php echo $transacao['data']; ?></td>
            </tr>
        <?php } ?>
    </table>
<?php } ?>

<?php
require_once 'rodape.php';
?>