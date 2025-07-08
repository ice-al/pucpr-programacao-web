    <?php
    include_once '../src/config/config.php';

    // Busca vendedores para listagem
    $sqlVendedores = "SELECT id, nome, email, cargo  FROM vendedores WHERE cargo = 'vendedor'";
    $resultVendedores = $connect->query($sqlVendedores);


    // Total de vendedores
    $totalVendedoresQuery = "SELECT COUNT(*) AS total FROM vendedores WHERE cargo = 'vendedor'";
    $resultTotalVendedores = $connect->query($totalVendedoresQuery);
    $totalVendedores = ($resultTotalVendedores && $row = $resultTotalVendedores->fetch_assoc()) ? $row['total'] : 0;
    ?>

    <!DOCTYPE html>
    <html lang="pt-br">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>P&A Motors | Vendedores</title>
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
            <!-- Main Content -->
            <main class="flex-1 min-h-screen p-6 ml-64 overflow-y-auto bg-gray-200">
                <h2 class="mt-10 mb-6 text-2xl font-bold">Vendedores</h2>

                <!-- Informações de Vendedores -->
                <div class="grid h-40 grid-cols-2 gap-6 mt-6">
                    <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                        <div class="text-4xl text-yellow-500">
                            <i class="fi fi-rr-users"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Vendedores</p>
                            <p class="text-xl font-bold"><?php echo $totalVendedores; ?></p>
                        </div>
                    </div>
                    <div class="flex items-center h-40 gap-4 p-6 bg-white rounded-lg shadow">
                        <div class="text-4xl text-green-600">
                            <i class="fi fi-rr-user-add"></i>
                        </div>
                        <div>
                            <p class="mb-2 text-sm text-gray-500">Cadastro de vendedores</p>
                            <button onclick="abrirModalCadastroVendedor()" class="h-10 font-bold text-white bg-green-600 rounded-lg w-60 hover:bg-lime-900">
                                Cadastrar vendedor
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Lista de Vendedores -->
                <div class="grid h-auto grid-cols-1 gap-6 mt-6">
                    <div class="p-6 bg-white rounded-lg shadow overflow-auto max-h-[480px]">
                        <h3 class="mb-4 text-lg font-semibold">Lista de Vendedores</h3>
                        <?php if ($resultVendedores && $resultVendedores->num_rows > 0): ?>
                            <table class="w-full text-sm text-center border-collapse rounded-md">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="p-2 border border-gray-400">Nome</th>
                                        <th class="p-2 border border-gray-400">E-mail</th>
                                        <th class="p-2 border border-gray-400">Cargo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($vendedor = $resultVendedores->fetch_assoc()): ?>
                                        <tr>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($vendedor['nome']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo htmlspecialchars($vendedor['email']); ?></td>
                                            <td class="p-2 border border-gray-400"><?php echo ucfirst(htmlspecialchars($vendedor['cargo'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-gray-500">Nenhum vendedor cadastrado.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>

        <!-- Modal Cadastro Venda Vendedor -->
        <div id="modalVendaVendedor" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-60">
            <div class="w-[600px] max-w-full rounded-lg shadow-lg overflow-hidden bg-black">
                <iframe id="iframeVendaVendedor" src="../includes/cadastrovenda.php" class="w-full h-[600px] border-0 rounded-lg"></iframe>
            </div>
        </div>

        <!-- Modal de cadastro de vendedores -->
        <div id="modalCadastroVendedor" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-60">
            <div class="w-[600px] max-w-full rounded-lg shadow-lg overflow-hidden bg-black">
                <iframe src="../includes/cadastrovendedor.php" class="w-full h-[600px] border-0 rounded-lg"></iframe>
            </div>
        </div>

    </body>

    </html>