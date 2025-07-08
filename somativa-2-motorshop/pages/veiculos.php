<?php
include_once '../src/config/config.php';

// Contagem de veículos no estoque
$sqlCount = "SELECT COUNT(*) AS total FROM estoque";
$resultCount = $connect->query($sqlCount);
$quantidade_veiculos = 0;
if ($resultCount) {
    $row = $resultCount->fetch_assoc();
    $quantidade_veiculos = $row['total'];
}

// JOIN para buscar os dados dos veículos que estão no estoque
$sqlVeiculos = "SELECT 
                    v.modelo, v.marca, v.ano, v.combustivel, v.valor, 
                    v.cidade, v.estado, v.descricao, v.km, v.motor, v.categoria 
                FROM estoque e
                JOIN veiculos v ON e.veiculo_id = v.id
                ORDER BY v.id";
$resultVeiculos = $connect->query($sqlVeiculos);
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
    <title>P&A Motors | Veículos</title>
</head>

<body class="text-black bg-gray-300">
    <div id="toast-container" class="fixed z-50 top-5 right-5"></div>
    <header>
        <?php include_once '../includes/menupainel.php'; ?>
    </header>

    <div class="flex h-screen pt-20">
        <!-- Main Content -->
        <main class="flex-1 min-h-screen p-6 ml-64 overflow-y-auto bg-gray-200">
            <h2 class="mt-10 mb-6 text-2xl font-bold">Veículos</h2>

            <div class="grid h-40 grid-cols-2 gap-6 mt-6">
                <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl text-red-600"><i class="fi fi-rr-car"></i></div>
                    <div>
                        <p class="text-sm text-gray-500">Quantidade de veículos</p>
                        <p class="text-xl font-bold"><?php echo $quantidade_veiculos; ?></p>
                    </div>
                </div>
                <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                    <div class="text-4xl text-green-600">
                        <i class="fi fi-rr-garage-car"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-sm text-gray-500">Cadastro de veículos</p>
                        <button onclick="abrirModalVeiculo()" class="h-10 font-bold text-white bg-green-600 rounded-lg w-60 hover:bg-lime-900">
                            Cadastrar veículos
                        </button>
                    </div>
                </div>
            </div>

            <!-- Histórico de veículos -->
            <div class="grid h-auto grid-cols-1 gap-6 mt-6">
                <div class="col-span-2 p-6 overflow-auto bg-white rounded-lg max-h-96">
                    <h3 class="mb-4 text-lg font-semibold">Veículos cadastrados</h3>
                    <?php if ($resultVeiculos && $resultVeiculos->num_rows > 0): ?>
                        <div class="overflow-auto border border-gray-400 rounded-lg">
                            <table class="w-full overflow-hidden text-sm text-left text-center border-collapse rounded-md">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="p-2 border border-gray-400">Marca</th>
                                        <th class="p-2 border border-gray-400">Modelo</th>
                                        <th class="p-2 border border-gray-400">Ano</th>
                                        <th class="p-2 border border-gray-400">Combustível</th>
                                        <th class="p-2 border border-gray-400">Valor</th>
                                        <th class="p-2 border border-gray-400">Cidade</th>
                                        <th class="p-2 border border-gray-400">Estado</th>
                                        <th class="p-2 border border-gray-400">Descrição</th>
                                        <th class="p-2 border border-gray-400">Km</th>
                                        <th class="p-2 border border-gray-400">Motor</th>
                                        <th class="p-2 border border-gray-400">Categoria</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($veiculo = $resultVeiculos->fetch_assoc()): ?>
                                        <tr>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['marca']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['modelo']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['ano']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['combustivel']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['valor']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['cidade']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['estado']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['descricao']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['km']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['motor']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($veiculo['categoria']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500">Nenhum veículo cadastrado.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de cadastro de veículos -->
    <div id="modalVeiculo" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-60">
        <div class="w-[600px] bg-black max-w-full rounded-lg shadow-lg overflow-hidden">
            <iframe src="../includes/cadastroveiculo.php" class="w-full h-[600px] border-0 rounded-lg"></iframe>
        </div>
    </div>
</body>

</html>