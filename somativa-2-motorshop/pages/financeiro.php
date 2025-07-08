<?php
include_once '../src/config/config.php';

// Total vendas
$sqlTotalMes = "SELECT SUM(valor_venda) AS total FROM financeiro WHERE MONTH(data_venda) = MONTH(CURRENT_DATE()) AND YEAR(data_venda) = YEAR(CURRENT_DATE())";
$resultTotal = $connect->query($sqlTotalMes);
$totalMes = ($resultTotal && $row = $resultTotal->fetch_assoc()) ? $row['total'] : 0;

// Histórico vendas
$sqlHistorico = "SELECT f.valor_venda, f.data_venda, v.modelo, v.descricao, vd.nome AS vendedor
FROM financeiro f
JOIN veiculos v ON v.id = f.veiculo_id
JOIN vendedores vd ON vd.id = f.vendedor_id
ORDER BY f.data_venda DESC";
$resultHistorico = $connect->query($sqlHistorico);

// Veículos disponíveis (para o select no modal)
$sqlVeiculosDisp = "SELECT id, marca, modelo, descricao FROM veiculos WHERE id NOT IN (SELECT veiculo_id FROM financeiro)";
$resultVeiculosDisp = $connect->query($sqlVeiculosDisp);

// Vendedores com cargo admin ou vendedor
$sqlVendedores = "SELECT id, nome FROM vendedores WHERE cargo IN ('admin', 'vendedor')";
$resultVendedores = $connect->query($sqlVendedores);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>P&A Motors | Financeiro</title>
    <link href="../public/output.css" rel="stylesheet" />
    <link rel="stylesheet" href="../src/style.css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <script src="../public/script/script.js"></script>
</head>

<body class="text-black bg-gray-300">
    <div id="toast-container" class="fixed z-50 top-5 right-5"></div>
    <header>
        <?php include_once '../includes/menupainel.php'; ?>
    </header>

    <div class="flex h-screen pt-20">
        <main class="flex-1 min-h-screen p-6 ml-64 overflow-y-auto bg-gray-200">
            <h2 class="mt-10 mb-6 text-2xl font-bold">Financeiro</h2>

            <div class="grid h-40 grid-cols-2 gap-6 mt-6">
                <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl text-green-600">
                        <i class="fi fi-rr-money-bill-wave"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Vendas no mês</p>
                        <p class="text-xl font-bold">R$ <?php echo number_format($totalMes, 2, ',', '.'); ?></p>
                    </div>
                </div>
                <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl text-green-600">
                        <i class="fi fi-rr-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-sm text-gray-500">Cadastro de vendas</p>
                        <button onclick="abrirModalVenda()" class="h-10 font-bold text-white bg-green-600 rounded-lg w-60 hover:bg-lime-900">
                            Cadastrar venda
                        </button>
                    </div>
                </div>
            </div>

            <!-- Histórico -->
            <div class="grid grid-cols-1 gap-6 mt-6">
                <div class="p-6 bg-white rounded-lg shadow overflow-auto max-h-[480px]">
                    <h3 class="mb-4 text-lg font-semibold">Histórico de vendas</h3>
                    <?php if ($resultHistorico && $resultHistorico->num_rows > 0): ?>
                        <table class="w-full text-sm text-center border-collapse rounded-md">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="p-2 border border-gray-400">Veículo</th>
                                    <th class="p-2 border border-gray-400">Descrição</th>
                                    <th class="p-2 border border-gray-400">Valor</th>
                                    <th class="p-2 border border-gray-400">Vendedor</th>
                                    <th class="p-2 border border-gray-400">Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($venda = $resultHistorico->fetch_assoc()): ?>
                                    <tr>
                                        <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($venda['modelo']); ?></td>
                                        <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($venda['descricao']); ?></td>
                                        <td class="p-2 border border-gray-400">R$ <?php echo number_format($venda['valor_venda'], 2, ',', '.'); ?></td>
                                        <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($venda['vendedor']); ?></td>
                                        <td class="p-2 border border-gray-400"><?php echo date('d/m/Y', strtotime($venda['data_venda'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-gray-500">Nenhuma venda cadastrada.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de cadastro de vendas -->
    <div id="modalVenda" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-60">
        <div class="w-[600px] max-w-full rounded-lg shadow-lg overflow-hidden bg-black">
            <iframe src="../includes/cadastrovenda.php" class="w-full h-[600px] border-0 rounded-lg"></iframe>
        </div>
    </div>
</body>

</html>
