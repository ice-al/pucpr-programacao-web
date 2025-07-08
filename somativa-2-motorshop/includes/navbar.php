<link href="../public/output.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
<link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
<script src="../public/script/script.js"></script>

<!-- Menu de navegação -->
<div class="text-white bg-black">
    <nav class="container flex items-center justify-between p-6 px-4 mx-auto">
        <!-- Logo -->
        <div>
            <img src="../public/img/logo/logo.png" width="100" alt="Logo">
        </div>

        <!-- Busca -->
        <div class="flex justify-center flex-1">
            <form class="flex" action="../public/index.php" method="GET">
                <input
                    type="search"
                    name="search"
                    placeholder="Pesquise por marca ou modelo"
                    class="h-10 w-[28rem] px-5 text-gray-700 bg-white border-solid rounded-l-full shadow-md outline-none" />
                <button class="flex items-center justify-center w-12 h-10 text-black bg-white border-l border-gray-300 rounded-r-full">
                    <i class="fi fi-rr-search"></i>
                </button>
            </form>
        </div>

        <!-- Login -->
        <div class="flex items-center space-x-2 text-sm text-white text-[]">
            <i class="text-lg fi fi-ts-circle-user text-[40px]"></i>
            <div class="flex-col w-30 text-login">
                <a href="../pages/login.php" class="font-bold">Área do vendedor</a>
            </div>
        </div>
    </nav>
</div>