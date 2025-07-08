<?php
include_once '../src/config/config.php';
session_start();

// Verifica se está logado
if (!isset($_SESSION['id']) || !isset($_SESSION['email']) || !isset($_SESSION['cargo'])) {
    header("Location: login.php");
    exit;
}

// Restringe acesso se for apenas 'user'
if ($_SESSION['cargo'] !== 'admin' && $_SESSION['cargo'] !== 'vendedor') {
    header("Location: acesso_negado.php");
    exit;
}

// Impede cache do navegador
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Dados do usuário
$nomeCompleto = trim($_SESSION['nome']);
$primeiroNome = explode(' ', $nomeCompleto)[0];
$cargo = $_SESSION['cargo'];

// Consulta de veículos
$sqlCount = "SELECT COUNT(*) AS total FROM estoque";
$resultCount = $connect->query($sqlCount);
$quantidade_veiculos = ($resultCount && $resultCount->num_rows > 0) ? $resultCount->fetch_assoc()['total'] : 0;

// Total de vendas
$total_vendas = 'R$ 95.000';
$total_vendedores = 5;

// Define o número de cards para ajustar grid
$total_cards = ($cargo === 'admin') ? 3 : 2;
$grid_class = match ($total_cards) {
    1 => 'grid-cols-1',
    2 => 'grid-cols-1 sm:grid-cols-2',
    default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
};

$sqlTotalMes = "SELECT SUM(valor_venda) AS total FROM financeiro WHERE MONTH(data_venda) = MONTH(CURRENT_DATE()) AND YEAR(data_venda) = YEAR(CURRENT_DATE())";
$resultTotal = $connect->query($sqlTotalMes);
$totalMes = ($resultTotal && $row = $resultTotal->fetch_assoc()) ? $row['total'] : 0;

// Total de vendedores
$totalVendedoresQuery = "SELECT COUNT(*) AS total FROM vendedores WHERE cargo = 'vendedor'";
$resultTotalVendedores = $connect->query($totalVendedoresQuery);
$totalVendedores = ($resultTotalVendedores && $row = $resultTotalVendedores->fetch_assoc()) ? $row['total'] : 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <script src="../public/script/script.js"></script>
    <title>P&A Motors | Dashboard</title>
</head>

<body>
    <header>
        <?php include_once '../includes/menupainel.php'; ?>
    </header>

    <main class="pt-20 text-black bg-gray-300">
        <div class="flex h-screen">
            <main class="flex-1 min-h-screen p-6 ml-64 overflow-y-auto bg-gray-200">
                <h2 class="mt-10 mb-6 text-2xl font-bold">Dashboard</h2>

                <!-- Cards dinâmicos -->
                <div class="grid <?= $grid_class ?> gap-6 mb-8">
                    <!-- Veículos -->
                    <div class="flex items-center gap-4 p-6 bg-white rounded-lg shadow">
                        <div class="text-4xl text-red-600"><i class="fi fi-rr-car"></i></div>
                        <div>
                            <p class="text-sm text-gray-500">Quantidade de veículos</p>
                            <p class="text-xl font-bold"><?= $quantidade_veiculos ?></p>
                        </div>
                    </div>

                    <!-- Vendas -->
                    <div class="flex items-center gap-4 p-6 bg-white rounded-lg shadow">
                        <div class="text-4xl text-green-600"><i class="fi fi-rr-money-bill-wave"></i></div>
                        <div>
                            <p class="text-sm text-gray-500">Vendas no mês</p>
                            <p class="text-xl font-bold">R$ <?php echo number_format($totalMes, 2, ',', '.'); ?></p>
                        </div>
                    </div>

                    <!-- Vendedores (apenas admin) -->
                    <?php if ($cargo === 'admin'): ?>
                        <div class="flex items-center gap-4 p-6 bg-white rounded-lg shadow">
                            <div class="text-4xl text-yellow-500"><i class="fi fi-rr-users"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Vendedores</p>
                                <p class="text-xl font-bold"><?php echo $totalVendedores; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
        </div>
    </main>
    </div>
    </main>
</body>

</html>