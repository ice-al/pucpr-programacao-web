<?php
session_start();

$erro = '';

if (isset($_POST['submit'])) {
    include_once '../src/config/config.php';

    $email = $_POST['email'];
    $senha = $_POST['password'];

    // Verifica se o e-mail existe
    $query = "SELECT * FROM vendedores WHERE email = ?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Verifica a senha
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['cargo'] = $usuario['cargo'];

            header("Location: painel.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "E-mail não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <script src="../public/script/script.js"></script>
    <title>P&A Motors | Login</title>
</head>

<body class="flex items-center justify-center min-h-screen px-4 text-black bg-white">
    <!-- Login -->
    <div class="w-full max-w-md p-8 text-white bg-black shadow-lg rounded-2xl">
        <div class="flex justify-center pb-5"><img src="../public/img/logo/logo.png" width="100px" alt=""></div>
        <form method="POST" action="">
            <h1 class="mb-2 text-2xl font-bold text-center">Login</h1>

            <!-- Mensagem de erro -->
            <?php if ($erro): ?>
                <p class="mb-4 font-semibold text-center text-red-500"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <label for="email" class="block mb-1 text-sm font-medium">E-mail</label>
            <input type="email" id="email" name="email" placeholder="exemplo@exemplo.com"
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <label for="password" class="block mb-1 text-sm font-medium">Senha</label>
            <input type="password" id="password" name="password" placeholder="Senha"
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <!-- Link cadastro -->
            <div class="flex items-start mb-6 text-sm text-gray-300">
                <span>Deseja criar uma conta?
                    <a href="cadastro.php" class="font-semibold text-white underline hover:text-gray-300">Criar conta</a>.
                </span>
            </div>

            <!-- Botão login -->
            <button type="submit" name="submit"
                class="w-full py-2 font-semibold text-black transition duration-200 ease-in-out bg-white rounded-full shadow hover:bg-gray-400 ">
                Entrar
            </button>

        </form>
    </div>
</body>

</html>