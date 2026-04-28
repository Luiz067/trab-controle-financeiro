<?php
require_once 'sessao.php';
require_once 'funcoes.php';

if (usuarioEstaLogado()) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

    if (validarLogin($usuario, $senha)) {
        $_SESSION['usuario_logado'] = true;
        $_SESSION['usuario_nome'] = $usuario;

        header('Location: index.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}

require_once 'cabecalho.php';
?>

<h2>Login</h2>

<?php if ($erro !== '') { ?>
    <p><?php echo $erro; ?></p>
<?php } ?>

<form method="post" action="login.php">
    <p>
        <label>Usuário:</label><br>
        <input type="text" name="usuario" required>
    </p>

    <p>
        <label>Senha:</label><br>
        <input type="password" name="senha" required>
    </p>

    <p>
        <button type="submit">Entrar</button>
    </p>
</form>

<p>Usuário: admin</p>
<p>Senha: 123456</p>

<?php
require_once 'rodape.php';
?>