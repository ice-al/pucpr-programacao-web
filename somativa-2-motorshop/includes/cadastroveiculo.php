<?php
if (isset($_POST['submit'])) {
    include_once '../src/config/config.php';

    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano_veiculo'];
    $combustivel = $_POST['combustivel'];
    $valor = $_POST['valor_veiculo'];
    $estado = $_POST['estado'];
    $cidade = $_POST['cidade'];
    $km = $_POST['km_veiculo'];
    $motor = $_POST['motor'];
    $descricao = $_POST['descricao'];
    $categoria = $_POST['categoria'];

    // Tratamento da imagem
    $imagemNome = null;
    if (isset($_FILES['imagem_veiculo']) && $_FILES['imagem_veiculo']['error'] === UPLOAD_ERR_OK) {
        $pastaUploads = '../uploads/veiculos/';
        if (!is_dir($pastaUploads)) {
            mkdir($pastaUploads, 0755, true);
        }

        $nomeOriginal = $_FILES['imagem_veiculo']['name'];
        $extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
        $novoNome = uniqid('veiculo_', true) . '.' . $extensao;
        $caminhoCompleto = $pastaUploads . $novoNome;

        if (move_uploaded_file($_FILES['imagem_veiculo']['tmp_name'], $caminhoCompleto)) {
            $imagemNome = $novoNome;
        } else {
            echo "<p class='text-red-600'>Erro ao enviar a imagem.</p>";
        }
    }

    $query = "INSERT INTO veiculos (valor, marca, modelo, motor, combustivel, km, ano, estado, cidade, descricao, categoria, imagem_veiculo) 
              VALUES ('$valor', '$marca', '$modelo', '$motor', '$combustivel', '$km', '$ano', '$estado', '$cidade', '$descricao', '$categoria', '$imagemNome')";

    $result = mysqli_query($connect, $query);

    if ($result) {
        echo "<script>parent.fecharModalVeiculoComNotificacao('Veículo cadastrado com sucesso!');</script>";
    } else {
        echo "<p class='text-red-600'>Erro ao cadastrar veículo: " . mysqli_error($connect) . "</p>";
    }
}
?>

<link href="../public/output.css" rel="stylesheet" />
<link rel="stylesheet" href="../src/style.css">
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
<link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
<script src="../public/script/script.js"></script>

<section class="flex items-center justify-center min-h-screen">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="w-full max-w-xl p-8 space-y-5 text-white bg-black shadow-lg rounded-2xl">
            <h2 class="mb-4 text-2xl font-bold text-center">Cadastro de Veículos</h2>

            <!-- campo de upload da imagem -->
            <label class="block mb-2 text-sm font-medium" for="imagem_veiculo">Imagem do Veículo</label>
            <input
                type="file"
                name="imagem_veiculo"
                id="imagem_veiculo"
                accept="image/*"
                class="hidden"
                onchange="mostrarNomeArquivo(this)" />

            <label
                for="imagem_veiculo"
                class="inline-flex items-center px-4 py-2 mb-2 text-black bg-white rounded cursor-pointer hover:bg-gray-400">
                <i class="mr-2 fi fi-rr-upload"></i> Escolher imagem do veículo
            </label>
            <p id="nome-arquivo" class="text-sm text-gray-700"></p>

            <div class="flex gap-4">
                <div class="flex flex-col w-[48%]">
                    <label for="valor_veiculo" class="mb-1 text-sm">Valor do Veículo</label>
                    <input id="valor_veiculo" name="valor_veiculo" type="number" placeholder="R$" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg" required>
                </div>
                <div class="flex flex-col w-[48%]">
                    <label for="marca" class="mb-1 text-sm">Marca</label>
                    <input id="marca" name="marca" type="text" placeholder="Marca do Veículo" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg" required>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex flex-col w-[48%]">
                    <label for="modelo" class="mb-1 text-sm">Modelo</label>
                    <input id="modelo" name="modelo" type="text" placeholder="Modelo do Veículo" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg" required>
                </div>

                <div class="flex flex-col w-[48%]">
                    <label for="motor" class="mb-1 text-sm">Motor</label>
                    <select id="motor" name="motor" class="w-full px-4 py-2 text-black rounded-lg cursor-pointer" required>
                        <option value="">Selecione o motor</option>
                        <option value="0.6">0.6</option>
                        <option value="0.8">0.8</option>
                        <option value="0.9 Turbo">0.9 Turbo</option>
                        <option value="1.0 Flex">1.0 Flex</option>
                        <option value="1.0 Turbo">1.0 Turbo</option>
                        <option value="1.0 TSI">1.0 TSI</option>
                        <option value="1.1">1.1</option>
                        <option value="1.2">1.2</option>
                        <option value="1.2 TSI">1.2 TSI</option>
                        <option value="1.3">1.3</option>
                        <option value="1.3 Turbo">1.3 Turbo</option>
                        <option value="1.4">1.4</option>
                        <option value="1.4 Turbo">1.4 Turbo</option>
                        <option value="1.4 TSI">1.4 TSI</option>
                        <option value="1.5">1.5</option>
                        <option value="1.5 Turbo">1.5 Turbo</option>
                        <option value="1.6">1.6</option>
                        <option value="1.6 Flex">1.6 Flex</option>
                        <option value="1.7 Diesel">1.7 Diesel</option>
                        <option value="1.8">1.8</option>
                        <option value="1.8 Flex">1.8 Flex</option>
                        <option value="1.9 Diesel">1.9 Diesel</option>
                        <option value="2.0">2.0</option>
                        <option value="2.0 Flex">2.0 Flex</option>
                        <option value="2.0 Turbo">2.0 Turbo</option>
                        <option value="2.1">2.1</option>
                        <option value="2.2 Diesel">2.2 Diesel</option>
                        <option value="2.3">2.3</option>
                        <option value="2.3 EcoBoost">2.3 EcoBoost</option>
                        <option value="2.4">2.4</option>
                        <option value="2.5">2.5</option>
                        <option value="2.5 Diesel">2.5 Diesel</option>
                        <option value="2.5 V6">2.5 V6</option>
                        <option value="2.6">2.6</option>
                        <option value="2.7 V6">2.7 V6</option>
                        <option value="2.8 Diesel">2.8 Diesel</option>
                        <option value="2.9 Diesel">2.9 Diesel</option>
                        <option value="3.0">3.0</option>
                        <option value="3.0 V6">3.0 V6</option>
                        <option value="3.0 Diesel">3.0 Diesel</option>
                        <option value="3.2">3.2</option>
                        <option value="3.5 V6">3.5 V6</option>
                        <option value="3.6 V6">3.6 V6</option>
                        <option value="3.8">3.8</option>
                        <option value="4.0 V6">4.0 V6</option>
                        <option value="4.2 V8">4.2 V8</option>
                        <option value="4.4 V8">4.4 V8</option>
                        <option value="5.0 V8">5.0 V8</option>
                        <option value="5.7 V8">5.7 V8</option>
                        <option value="6.0 V12">6.0 V12</option>
                        <option value="6.2 V8">6.2 V8</option>
                        <option value="6.4 V8">6.4 V8</option>
                        <option value="6.5 V12">6.5 V12</option>
                        <option value="6.6 Diesel">6.6 Diesel</option>
                        <option value="6.7 Diesel">6.7 Diesel</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex flex-col w-[48%]">
                    <label for="combustivel" class="mb-1 text-sm">Combustível</label>
                    <input id="combustivel" name="combustivel" type="text" placeholder="Combustível" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg" readonly>
                </div>

                <div class="flex flex-col w-[48%]">
                    <label for="km_veiculo" class="mb-1 text-sm">KM do Veículo</label>
                    <input id="km_veiculo" name="km_veiculo" type="number" placeholder="KM" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg">
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex flex-col w-[48%]">
                    <label for="ano_veiculo" class="mb-1 text-sm">Ano do Veículo</label>
                    <input id="ano_veiculo" name="ano_veiculo" type="number" placeholder="ex: 2025" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg">
                </div>
                <div class="flex flex-col w-[48%]">
                    <label for="categoria" class="mb-1 text-sm">Categoria</label>
                    <select id="categoria" name="categoria" class="w-full px-4 py-2 text-black rounded-lg cursor-pointer">
                        <option value="">Selecione a categoria</option>
                        <option value="suv">SUV</option>
                        <option value="esportivo">Esportivo</option>
                        <option value="sedan">Sedan</option>
                        <option value="hatch">Hatch</option>
                        <option value="picape">Picape</option>
                        <option value="crossover">Crossover</option>
                        <option value="van">Van</option>
                        <option value="utilitario">Utilitário</option>
                        <option value="conversivel">Conversível</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="flex flex-col w-[48%]">
                    <label for="estado" class="mb-1 text-sm">Estado</label>
                    <select id="estado" name="estado" class="w-full px-4 py-2 text-black rounded-lg cursor-pointer">
                        <option value="">Selecione o estado</option>
                        <option value="AC">Acre (AC)</option>
                        <option value="AL">Alagoas (AL)</option>
                        <option value="AP">Amapá (AP)</option>
                        <option value="AM">Amazonas (AM)</option>
                        <option value="BA">Bahia (BA)</option>
                        <option value="CE">Ceará (CE)</option>
                        <option value="DF">Distrito Federal (DF)</option>
                        <option value="ES">Espírito Santo (ES)</option>
                        <option value="GO">Goiás (GO)</option>
                        <option value="MA">Maranhão (MA)</option>
                        <option value="MT">Mato Grosso (MT)</option>
                        <option value="MS">Mato Grosso do Sul (MS)</option>
                        <option value="MG">Minas Gerais (MG)</option>
                        <option value="PA">Pará (PA)</option>
                        <option value="PB">Paraíba (PB)</option>
                        <option value="PR">Paraná (PR)</option>
                        <option value="PE">Pernambuco (PE)</option>
                        <option value="PI">Piauí (PI)</option>
                        <option value="RJ">Rio de Janeiro (RJ)</option>
                        <option value="RN">Rio Grande do Norte (RN)</option>
                        <option value="RS">Rio Grande do Sul (RS)</option>
                        <option value="RO">Rondônia (RO)</option>
                        <option value="RR">Roraima (RR)</option>
                        <option value="SC">Santa Catarina (SC)</option>
                        <option value="SP">São Paulo (SP)</option>
                        <option value="SE">Sergipe (SE)</option>
                        <option value="TO">Tocantins (TO)</option>
                    </select>
                </div>

                <div class="flex flex-col w-[48%]">
                    <label for="cidade" class="mb-1 text-sm">Cidade</label>
                    <input id="cidade" name="cidade" type="text" placeholder="Cidade" class="px-4 py-2 text-black placeholder-gray-400 rounded-lg">
                </div>
            </div>

            <div class="flex flex-col">
                <label for="descricao" class="mb-1 text-sm">Descrição</label>
                <textarea id="descricao" name="descricao" class="w-full h-48 px-4 py-2 text-black placeholder-gray-400 rounded-lg resize-none"></textarea>
            </div>

            <div class="flex justify-between pt-2">
                <button type="submit" name="submit" class="w-[48%] h-[42px] font-bold text-white bg-lime-700 rounded-lg hover:bg-lime-900">
                    Confirmar
                </button>

                <button type="button" onclick="parent.fecharModalVeiculo()" class="w-1/2 px-4 py-2 font-bold text-white bg-red-700 rounded hover:bg-red-800">
                    Cancelar
                </button>
            </div>
        </div>
    </form>
</section>