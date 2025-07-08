<?php
include_once '../src/config/config.php';

if (isset($_POST['submit'])) {
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $confsenha = $_POST['confirm_password'];
    $cargo = $_POST['cargo'];

    // Verificar se as senhas coincidem
    if ($senha !== $confsenha) {
        echo "<script>parent.mostrarToast('As senhas não coincidem!', 4000);</script>";
        exit;
    }

    // Faz hash na senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere no banco
    $query = "INSERT INTO vendedores (nome, email, senha, cargo) VALUES (?, ?, ?, ?)";
    $stmt = $connect->prepare($query);
    $stmt->bind_param("ssss", $nome, $email, $senhaHash, $cargo);

    if ($stmt->execute()) {
        echo "<script>parent.cadastroVendedorComSucesso();</script>";
        exit;
    } else {
        echo "<p class='text-red-600'>Erro ao cadastrar vendedor: " . htmlspecialchars($stmt->error) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="../src/style.css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <script src="../public/script/script.js"></script>
    <title>P&A Motors | Cadastro de Vendedor</title>
</head>

<body class="flex items-center justify-center min-h-screen px-4 text-white bg-black">

    <div class="w-full max-w-md p-8 text-white bg-black shadow-lg rounded-2xl">
        <div class="flex justify-center pb-5">
            <img src="../public/img/logo/logo.png" width="100px" alt="Logo P&A Motors" />
        </div>
        <form action="" method="POST">
            <h1 class="mb-6 text-2xl font-bold text-center">Cadastrar Vendedor</h1>

            <label for="name" class="block mb-1 text-sm font-medium">Nome completo</label>
            <input type="text" id="name" name="name" placeholder="Seu nome completo" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white" />

            <label for="email" class="block mb-1 text-sm font-medium">E-mail</label>
            <input type="email" id="email" name="email" placeholder="exemplo@exemplo.com" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white" />

            <label for="password" class="block mb-1 text-sm font-medium">Crie uma senha</label>
            <input type="password" id="password" name="password" placeholder="Senha" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white" />

            <label for="confirm-password" class="block mb-1 text-sm font-medium">Confirme sua senha</label>
            <input type="password" id="confirm-password" name="confirm_password" placeholder="Repetir senha" required
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white" />

            <label for="cargo" class="block mb-1 text-sm font-medium">Cargo</label>
            <select id="cargo" name="cargo"
                class="w-full px-4 py-2 mb-4 text-black placeholder-gray-400 bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-white">
                <option value="vendedor">Vendedor</option>
                <option value="admin">Administrador</option>
            </select>

            <div class="flex gap-4">
                <button type="submit" name="submit"
                    class="w-full py-2 font-semibold text-white transition-all bg-green-700 rounded-full hover:bg-green-900">
                    Cadastrar Vendedor
                </button>
                <button type="button" onclick="parent.fecharModalCadastroVendedor()"
                    class="w-full py-2 font-semibold text-white bg-red-700 rounded-full hover:bg-red-800">
                    Cancelar
                </button>
            </div>
        </form>
    </div>

</body>

</html>
