<link href="../public/output.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
<link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
<script src="../public/script/script.js"></script>


<div class="relative w-full h-[500px] mb-10 bg-black overflow-hidden" id="banner-carousel">
    <!-- Imagens -->
    <div class="flex w-full h-full transition-transform duration-700 ease-in-out" id="layout-carrossel">
        <img src="../public/img/banner/banner1.jpg" class="flex-shrink-0 object-cover w-full h-full" alt="Banner 1">
        <img src="../public/img/banner/banner2.jpg" class="flex-shrink-0 object-cover w-full h-full" alt="Banner 2">
        <img src="../public/img/banner/banner3.jpg" class="flex-shrink-0 object-cover w-full h-full" alt="Banner 3">
    </div>

    <!-- Botões -->


    <!-- Botão Direita -->
    <button id="nextBtn"
        class="absolute right-0 z-10 h-full p-4 -translate-y-1/2 top-1/2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            fill="white" fill-opacity="0.3"
            class="w-10 h-10 transition duration-200 rotate-180 hover:fill-opacity-80">
            <path d="M9.4 12L16 18.6L14.6 20L6.6 12L14.6 4L16 5.4L9.4 12Z" />
        </svg>
    </button>

    <!-- Botão Esquerda -->
    <button id="prevBtn"
        class="absolute left-0 z-10 h-full p-4 -translate-y-1/2 top-1/2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            fill="white" fill-opacity="0.3"
            class="w-10 h-10 transition duration-200 hover:fill-opacity-80">
            <path d="M9.4 12L16 18.6L14.6 20L6.6 12L14.6 4L16 5.4L9.4 12Z" />
        </svg>
    </button>


    <!-- Indicadores de qual imagem esta -->
    <div class="absolute flex gap-2 -translate-x-1/2 bottom-4 left-1/2">
        <span class="w-3 h-3 bg-white rounded-full cursor-pointer dot opacity-70"></span>
        <span class="w-3 h-3 bg-white rounded-full opacity-50 cursor-pointer dot"></span>
        <span class="w-3 h-3 bg-white rounded-full opacity-50 cursor-pointer dot"></span>
    </div>
</div>