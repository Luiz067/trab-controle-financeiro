<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestor Financeiro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topo">
    <div class="topo-conteudo">
        <div>
            <h1>Gestor Financeiro</h1>
            <p class="subtitulo">Controle suas receitas, despesas e saldo mensal</p>
        </div>

        <?php if (usuarioEstaLogado()) { ?>
            <div class="usuario-box">
                <span>Usuário logado</span>
                <strong><?php echo $_SESSION['usuario_nome']; ?></strong>
            </div>
        <?php } ?>
    </div>

    <?php if (usuarioEstaLogado()) { ?>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="historico.php">Histórico</a>
            <a href="logout.php">Sair</a>
        </nav>
    <?php } ?>
</header>

<main class="conteudo">