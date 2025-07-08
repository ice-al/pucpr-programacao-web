<?php
include_once '../src/config/config.php';

function esc($str)
{
    global $connect;
    return htmlspecialchars(mysqli_real_escape_string($connect, $str));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';

    if ($tipo === 'editar_veiculo') {
        $id = intval($_POST['id']);
        $marca = esc($_POST['marca']);
        $modelo = esc($_POST['modelo']);
        $ano = intval($_POST['ano']);
        $combustivel = esc($_POST['combustivel']);
        $valor = floatval($_POST['valor']);
        $estado = esc($_POST['estado']);
        $cidade = esc($_POST['cidade']);
        $km = intval($_POST['km']);
        $motor = esc($_POST['motor']);
        $descricao = esc($_POST['descricao']);
        $categoria = esc($_POST['categoria']);

        $sql = "UPDATE veiculos SET 
            marca='$marca', modelo='$modelo', ano=$ano, combustivel='$combustivel', valor=$valor,
            estado='$estado', cidade='$cidade', km=$km, motor='$motor', descricao='$descricao', categoria='$categoria'
            WHERE id=$id";
        mysqli_query($connect, $sql);
    } elseif ($tipo === 'deletar_veiculo') {
        $id = intval($_POST['id']);
        mysqli_query($connect, "DELETE FROM veiculos WHERE id=$id");
    } elseif ($tipo === 'adicionar_veiculo') {
        $marca = esc($_POST['marca']);
        $modelo = esc($_POST['modelo']);
        $ano = intval($_POST['ano']);
        $combustivel = esc($_POST['combustivel']);
        $valor = floatval($_POST['valor']);
        $estado = esc($_POST['estado']);
        $cidade = esc($_POST['cidade']);
        $km = intval($_POST['km']);
        $motor = esc($_POST['motor']);
        $descricao = esc($_POST['descricao']);
        $categoria = esc($_POST['categoria']);

        $sql = "INSERT INTO veiculos (marca, modelo, ano, combustivel, valor, estado, cidade, km, motor, descricao, categoria)
            VALUES ('$marca', '$modelo', $ano, '$combustivel', $valor, '$estado', '$cidade', $km, '$motor', '$descricao', '$categoria')";
        mysqli_query($connect, $sql);
    } elseif ($tipo === 'editar_vendedor') {
        $id = intval($_POST['id']);
        $nome = esc($_POST['nome']);
        $email = esc($_POST['email']);
        $cargo = esc($_POST['cargo']);
        $sql = "UPDATE vendedores SET nome='$nome', email='$email', cargo='$cargo' WHERE id=$id";
        mysqli_query($connect, $sql);
    } elseif ($tipo === 'deletar_vendedor') {
        $id = intval($_POST['id']);
        mysqli_query($connect, "DELETE FROM vendedores WHERE id=$id");
    } elseif ($tipo === 'adicionar_vendedor') {
        $nome = esc($_POST['nome']);
        $email = esc($_POST['email']);
        $cargo = esc($_POST['cargo']);
        $sql = "INSERT INTO vendedores (nome, email, cargo) VALUES ('$nome', '$email', '$cargo')";
        mysqli_query($connect, $sql);
    } elseif ($tipo === 'editar_financeiro') {
        $id = intval($_POST['id']);
        $descricao = esc($_POST['descricao']);
        $valor = floatval($_POST['valor']);
        $data = esc($_POST['data']);
        $tipo_fin = esc($_POST['tipo_fin']);
        $sql = "UPDATE financeiro SET descricao='$descricao', valor=$valor, data='$data', tipo='$tipo_fin' WHERE id=$id";
        mysqli_query($connect, $sql);
    } elseif ($tipo === 'deletar_financeiro') {
        $id = intval($_POST['id']);
        mysqli_query($connect, "DELETE FROM financeiro WHERE id=$id");
    } elseif ($tipo === 'adicionar_financeiro') {
        $descricao = esc($_POST['descricao']);
        $valor = floatval($_POST['valor']);
        $data = esc($_POST['data']);
        $tipo_fin = esc($_POST['tipo_fin']);
        $sql = "INSERT INTO financeiro (descricao, valor, data, tipo) VALUES ('$descricao', $valor, '$data', '$tipo_fin')";
        mysqli_query($connect, $sql);
    }

    header("Location: configuracao.php");
    exit;
}

$veiculos = mysqli_query($connect, "SELECT * FROM veiculos ORDER BY id");
$vendedores = mysqli_query($connect, "SELECT * FROM vendedores ORDER BY id");
$financeiro = mysqli_query($connect, "SELECT * FROM financeiro ORDER BY id");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="../src/style.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <script src="../public/script/script.js"></script>
    <title>P&A Motors | Configurações</title>
</head>

<body class="text-black bg-gray-200">
    <header>
        <?php include_once '../includes/menupainel.php'; ?>
    </header>

    <main class="min-h-screen p-6 pt-40 ml-64 overflow-y-auto">

        <h1 class="mb-8 text-3xl font-bold">Configurações do Sistema</h1>

        <!-- Seção Veículos -->
        <section class="mb-16">
            <h2 class="mb-4 text-2xl font-semibold">Veículos</h2>
            <div class="overflow-x-auto">
                <table class="w-full border border-collapse border-gray-300 rounded-lg shadow table-auto">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Marca</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Modelo</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Ano</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Combustível</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Valor (R$)</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Estado</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Cidade</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">KM</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Motor</th>
                            <th class="max-w-xs p-2 break-words border border-gray-300">Descrição</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Categoria</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($v = mysqli_fetch_assoc($veiculos)): ?>
                            <tr>
                                <form method="post" class="flex flex-wrap items-center gap-1">
                                    <input type="hidden" name="tipo" value="editar_veiculo" />
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>" />
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="marca" value="<?= esc($v['marca']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="modelo" value="<?= esc($v['modelo']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" name="ano" value="<?= esc($v['ano']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="combustivel" value="<?= esc($v['combustivel']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" step="0.01" name="valor" value="<?= esc($v['valor']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="estado" value="<?= esc($v['estado']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="cidade" value="<?= esc($v['cidade']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" name="km" value="<?= esc($v['km']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="motor" value="<?= esc($v['motor']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="max-w-xs p-2 break-words border border-gray-300"><textarea name="descricao" class="w-full bg-transparent resize-none"><?= esc($v['descricao']) ?></textarea></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="categoria" value="<?= esc($v['categoria']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="flex flex-col gap-2 p-2 border border-gray-300 whitespace-nowrap">
                                        <button type="submit" class="px-2 py-1 text-white bg-green-600 rounded hover:bg-green-700">Salvar</button>
                                </form>
                                <form method="post" class="flex flex-col gap-2 whitespace-nowrap" onsubmit="return confirm('Deseja realmente excluir este veículo?')">
                                    <input type="hidden" name="tipo" value="deletar_veiculo" />
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>" />
                                    <button type="submit" class="px-2 py-1 text-white bg-red-600 rounded hover:bg-red-700">Excluir</button>
                                </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <!-- Linha para adicionar novo veículo -->
                        <tr class="bg-gray-100">
                            <form method="post">
                                <input type="hidden" name="tipo" value="adicionar_veiculo" />
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="marca" placeholder="Marca" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="modelo" placeholder="Modelo" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" name="ano" placeholder="Ano" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="combustivel" placeholder="Combustível" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" step="0.01" name="valor" placeholder="Valor" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="estado" placeholder="Estado" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="cidade" placeholder="Cidade" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="number" name="km" placeholder="KM" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="motor" placeholder="Motor" required /></td>
                                <td class="max-w-xs p-2 break-words border border-gray-300"><textarea name="descricao" placeholder="Descrição" class="resize-none" required></textarea></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="categoria" placeholder="Categoria" required /></td>
                                <td class="flex flex-col gap-2 p-2 whitespace-nowrap"><button type="submit" class="px-2 py-1 text-white bg-yellow-600 rounded hover:bg-yellow-700">Adicionar</button></td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Seção Vendedores -->
        <section class="mb-16">
            <h2 class="mb-4 text-2xl font-semibold">Usuários</h2>
            <div class="overflow-x-auto">
                <table class="w-full border border-collapse border-gray-300 rounded-lg shadow table-auto">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Nome</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Email</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Cargo</th>
                            <th class="p-2 border border-gray-300 whitespace-nowrap">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($v = mysqli_fetch_assoc($vendedores)): ?>
                            <tr>
                                <form method="post" class="flex items-center gap-1">
                                    <input type="hidden" name="tipo" value="editar_vendedor" />
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>" />
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="nome" value="<?= esc($v['nome']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="email" name="email" value="<?= esc($v['email']) ?>" class="w-full bg-transparent" /></td>
                                    <td class="p-2 border border-gray-300 whitespace-nowrap">
                                        <select name="cargo" class="w-full bg-transparent">
                                            <option value="admin" <?= $v['cargo'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                            <option value="vendedor" <?= $v['cargo'] == 'vendedor' ? 'selected' : '' ?>>Vendedor</option>
                                            <option value="user" <?= $v['cargo'] == 'user' ? 'selected' : '' ?>>User</option>
                                        </select>
                                    </td>
                                    <td class="flex flex-col gap-2 p-2 border border-gray-300 whitespace-nowrap">
                                        <button type="submit" class="px-2 py-1 text-white bg-green-600 rounded hover:bg-green-700">Salvar</button>
                                </form>
                                <form method="post" class="flex flex-col gap-2 whitespace-nowrap" onsubmit="return confirm('Deseja realmente excluir este vendedor?')">
                                    <input type="hidden" name="tipo" value="deletar_vendedor" />
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>" />
                                    <button type="submit" class="px-2 py-1 text-white bg-red-600 rounded hover:bg-red-700">Excluir</button>
                                </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <!-- Adicionar vendedor -->
                        <tr class="bg-gray-100">
                            <form method="post" class="flex items-center gap-1">
                                <input type="hidden" name="tipo" value="adicionar_vendedor" />
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="text" name="nome" placeholder="Nome" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap"><input type="email" name="email" placeholder="Email" required /></td>
                                <td class="p-2 border border-gray-300 whitespace-nowrap">
                                    <select name="cargo" class="w-full" required>
                                        <option value="">Cargo</option>
                                        <option value="admin">Admin</option>
                                        <option value="vendedor">Vendedor</option>
                                        <option value="user">User</option>
                                    </select>
                                </td>
                                <td class="flex flex-col gap-2 p-2 border border-gray-300 whitespace-nowrap"><button type="submit" class="px-2 py-1 text-white bg-yellow-600 rounded hover:bg-yellow-700">Adicionar</button></td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Seção Financeiro -->
        <section class="mb-16">
            <h2 class="mb-4 text-2xl font-semibold">Financeiro</h2>
            <table class="w-full bg-white border border-collapse border-gray-300 rounded-lg shadow table-auto">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border border-gray-300">Descrição</th>
                        <th class="p-2 border border-gray-300">Valor (R$)</th>
                        <th class="p-2 border border-gray-300">Data</th>
                        <th class="p-2 border border-gray-300">Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "
                SELECT 
                    financeiro.valor_venda,
                    financeiro.data_venda,
                    veiculos.marca,
                    veiculos.modelo,
                    vendedores.nome AS nome_vendedor
                FROM financeiro
                LEFT JOIN veiculos ON financeiro.veiculo_id = veiculos.id
                LEFT JOIN vendedores ON financeiro.vendedor_id = vendedores.id
                ORDER BY financeiro.id
            ";

                    $res = mysqli_query($connect, $query);
                    while ($f = mysqli_fetch_assoc($res)):
                    ?>
                        <tr>
                            <td class="p-2 border border-gray-300">
                                <?php echo "Venda de {$f['marca']} {$f['modelo']} por {$f['nome_vendedor']}"; ?>
                            </td>
                            <td class="p-2 border border-gray-300"><?php echo number_format($f['valor_venda'], 2, ',', '.'); ?></td>
                            <td class="p-2 border border-gray-300"><?php echo date('d/m/Y', strtotime($f['data_venda'])); ?></td>
                            <td class="p-2 border border-gray-300"><span class="font-semibold text-green-600">Entrada</span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>



    </main>
</body>

</html>