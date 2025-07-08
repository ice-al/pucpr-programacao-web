<?php
include_once '../src/config/config.php';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($connect, $_GET['search']);
    $sql = "SELECT e.*, v.marca, v.modelo, v.ano, v.combustivel, v.valor, v.km, v.motor, v.categoria, v.descricao AS descricao_veiculo, v.imagem_veiculo
            FROM estoque e
            JOIN veiculos v ON e.veiculo_id = v.id
            WHERE v.modelo LIKE '%$search%' OR v.marca LIKE '%$search%' 
            ORDER BY e.id DESC";
} else {
    $sql = "SELECT e.*, v.marca, v.modelo, v.ano, v.combustivel, v.valor, v.km, v.motor, v.categoria, v.descricao AS descricao_veiculo, v.imagem_veiculo
            FROM estoque e
            JOIN veiculos v ON e.veiculo_id = v.id
            ORDER BY e.id DESC";
}

$result = mysqli_query($connect, $sql);
?>

<div class="grid gap-6 mx-auto max-w-7xl sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($veiculo = mysqli_fetch_assoc($result)) {
            $imagem = "../uploads/veiculos/" . $veiculo['imagem_veiculo'];
            if (!file_exists($imagem) || empty($veiculo['imagem_veiculo'])) {
                $imagem = "../public/img/veiculos/imagem-padrao.png";
            }

            echo '
            <div class="overflow-hidden bg-black shadow-lg rounded-xl">
                <img src="' . htmlspecialchars($imagem) . '" alt="' . htmlspecialchars($veiculo['modelo']) . '" class="object-cover w-full h-48 p-2 rounded-t-xl" />
                <div class="p-4 text-white">
                    <h3 class="text-lg font-bold">' . htmlspecialchars($veiculo['marca']) . ' / ' . htmlspecialchars($veiculo['modelo']) . '</h3>
                    <p class="text-sm text-gray-300">' . htmlspecialchars($veiculo['descricao_veiculo']) . '</p>
                    <div class="flex justify-between pt-2 mt-3 text-sm text-gray-400 border-t border-gray-600">
                        <span>' . htmlspecialchars($veiculo['ano']) . '</span>
                        <span>' . number_format($veiculo['km'], 0, ',', '.') . ' Km</span>
                    </div>
                    <div class="mt-4 text-xl font-bold">R$ ' . number_format($veiculo['valor'], 2, ',', '.') . '</div>
                    <button class="flex items-center justify-center w-full gap-2 py-2 mt-3 font-semibold text-black bg-white rounded-full hover:bg-gray-300">
                        <a href="https:/wa.me/5500000000000"><i class="fi fi-brands-whatsapp"></i> Fale com um vendedor</a>
                    </button>
                </div>
            </div>
            ';
        }
    } else {
        echo '<p class="text-xl font-semibold text-center text-gray-600 col-span-full">Nenhum veículo encontrado</p>';
    }
    ?>
</div>