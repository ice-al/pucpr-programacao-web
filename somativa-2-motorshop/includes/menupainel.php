<?php
session_start();

if (!isset($_SESSION['id']) || !isset($_SESSION['nome']) || !isset($_SESSION['cargo'])) {
    header("Location: login.php");
    exit;
}

// Impede cache do navegador
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$nomeCompleto = trim($_SESSION['nome']);
$primeiroNome = explode(' ', $nomeCompleto)[0];
?>

<header class="fixed top-0 left-0 right-0 z-40 w-full h-20 text-white bg-black shadow">
    <div class="text-white bg-black">
        <nav class="container flex items-center justify-between p-6 px-4 mx-auto">
            <!-- Logo -->
            <div>
                <img src="../public/img/logo/logo.png" width="100" alt="Logo">
            </div>

            <div class="flex items-center space-x-2 text-white">
                <h1 class="text-4xl font-bold">PAINEL</h1>
            </div>

            <div class="flex items-center space-x-2 text-sm text-white">
                <i class="text-lg fi fi-ts-circle-user text-[35px]"></i>
                <div>
                    <span class="font-bold text-[20px]">Olá, <?= htmlspecialchars($primeiroNome) ?></span>
                </div>
            </div>
        </nav>
    </div>

    <!-- Sidebar -->
    <div class="fixed top-20 bottom-0 left-0 flex flex-col w-64 space-y-2 text-white bg-black rounded-br-[20px]">
        <h1 class="p-4 pt-10 mb-6 text-xl font-bold"></h1>

        <a href="painel.php" class="left-0 w-64 p-2 pl-4 rounded hover:bg-gray-700">
            <i class="fi fi-rr-home"></i> Início
        </a>

        <a href="veiculos.php" class="left-0 w-64 p-2 pl-4 rounded hover:bg-gray-700">
            <i class="fi fi-rr-car"></i> Veículos
        </a>

        <?php if ($_SESSION['cargo'] === 'admin'): ?>
            <a href="vendedores.php" class="left-0 w-64 p-2 pl-4 rounded hover:bg-gray-700">
                <i class="fi fi-rr-users"></i> Vendedores
            </a>
        <?php endif; ?>

        <a href="financeiro.php" class="left-0 w-64 p-2 pl-4 rounded hover:bg-gray-700">
            <i class="fi fi-rr-money"></i> Financeiro
        </a>

        <?php if ($_SESSION['cargo'] === 'admin'): ?>
            <a href="configuracao.php" class="left-0 w-64 p-2 pl-4 rounded hover:bg-gray-700">
                <i class="fi fi-rr-settings"></i> Configurações
            </a>
        <?php endif; ?>

        <a href="../includes/logout.php" class="fixed bottom-0 text-white left-0 w-64 p-2 pl-4 border-t border-gray-900 rounded-br-[20px] solid hover:bg-gray-700">
            <i class="fi fi-rr-exit"></i> Sair
        </a>
    </div>
</header>