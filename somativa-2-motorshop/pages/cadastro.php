<?php
$erro = '';
$sucesso = '';

if (isset($_POST['submit'])) {
    include_once '../src/config/config.php';

    $nome = trim($_POST['name']);
    $email = trim($_POST['email']);
    $senha = $_POST['password'];
    $confsenha = $_POST['confirm_password'];
    $termo = isset($_POST['checkbox']) ? 1 : 0;

    // Verificar se as senhas coincidem
    if ($senha !== $confsenha) {
        $erro = "As senhas não coincidem!";
    }
    // Verificar se os termos foram aceitos
    elseif (!$termo) {
        $erro = "Você precisa aceitar os termos para continuar.";
    } else {
        // Verificar se email já existe
        $query = "SELECT id FROM vendedores WHERE email = ?";
        $stmt = $connect->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            // Faz hash na senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir no banco
            $insert = "INSERT INTO vendedores (nome, email, senha, termo) VALUES (?, ?, ?, ?)";
            $stmtInsert = $connect->prepare($insert);
            $stmtInsert->bind_param('sssi', $nome, $email, $senhaHash, $termo);

            if ($stmtInsert->execute()) {
                $sucesso = "Usuário cadastrado com sucesso!";
            } else {
                $erro = "Erro ao criar cadastro: " . $stmtInsert->error;
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="../src/style.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <script src="../public/script/script.js"></script>
    <title>P&A Motors | Cadastro</title>
</head>

<body class="flex items-center justify-center min-h-screen px-4 text-black bg-white">

    <div class="w-full max-w-md p-8 text-white bg-black shadow-lg rounded-2xl">
        <div class="flex justify-center pb-5"><img src="../public/img/logo/logo.png" width="100px" alt=""></div>
        <form action="" method="POST">
            <h1 class="mb-2 text-2xl font-bold text-center">Criar conta</h1>

            <!-- Mensagens de erro ou sucesso -->
            <?php if ($erro): ?>
                <p class="mb-4 font-semibold text-center text-red-500"><?php echo htmlspecialchars($erro); ?></p>
            <?php elseif ($sucesso): ?>
                <p class="mb-4 font-semibold text-center text-green-500"><?php echo htmlspecialchars($sucesso); ?></p>
            <?php endif; ?>

            <label for="name" class="block mb-1 text-sm font-medium">Nome completo</label>
            <input type="text" id="name" name="name" placeholder="Seu nome completo" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <label for="email" class="block mb-1 text-sm font-medium">E-mail</label>
            <input type="email" id="email" name="email" placeholder="exemplo@exemplo.com" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <label for="password" class="block mb-1 text-sm font-medium">Crie uma senha</label>
            <input type="password" id="password" name="password" placeholder="Senha" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <label for="confirm-password" class="block mb-1 text-sm font-medium">Confirme sua senha</label>
            <input type="password" id="confirm-password" name="confirm_password" placeholder="Repetir senha" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">

            <div class="flex items-start mb-6 text-sm">
                <input type="checkbox" id="checkbox" name="checkbox" required
                    class="mt-1 mr-2 bg-gray-900 border-gray-600 rounded cursor-pointer focus:ring-white hover:">
                <label for="checkbox" class="text-gray-300">Eu aceito os <a href=""
                        class="font-semibold text-white underline">Termos e Condições</a>.</label>
            </div>

            <button type="submit" name="submit"
                class="w-full py-2 font-semibold text-black transition bg-white rounded-full hover:bg-gray-200">
                Criar conta
            </button>

            <div class="flex justify-center pt-4 mb-2 text-sm text-gray-300">
                <span>
                    <a href="login.php" class="font-semibold text-white underline hover:text-gray-300">Fazer login</a>
                </span>
            </div>
        </form>
    </div>
</body>

</html>