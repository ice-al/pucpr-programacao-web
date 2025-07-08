<?php
include_once '../src/config/config.php';

// Busca veículos disponíveis (não vendidos)
$sqlVeiculosDisp = "SELECT id, marca, modelo, descricao FROM veiculos WHERE id NOT IN (SELECT veiculo_id FROM financeiro)";
$resultVeiculosDisp = $connect->query($sqlVeiculosDisp);

// Busca vendedores (usuarios) com cargo admin ou vendedor
$sqlVendedores = "SELECT id, nome FROM vendedores WHERE cargo IN ('admin', 'vendedor')";
$resultVendedores = $connect->query($sqlVendedores);

if (isset($_POST['submit'])) {
    $veiculo_id = $_POST['veiculo_id'];
    $vendedor_id = $_POST['vendedor_id'];
    $valor_venda = $_POST['valor_venda'];
    $data_venda = $_POST['data_venda'];

    // Insere a venda no financeiro
    $query = "INSERT INTO financeiro (veiculo_id, vendedor_id, valor_venda, data_venda) VALUES (?, ?, ?, ?)";
    $stmt = $connect->prepare($query);
    $stmt->bind_param('iids', $veiculo_id, $vendedor_id, $valor_venda, $data_venda);

    if ($stmt->execute()) {
        echo "<script>parent.fecharModalVendaComNotificacao('Venda cadastrada com sucesso!');</script>";
        exit;
    } else {
        echo "<p class='text-red-600'>Erro ao cadastrar venda: " . $stmt->error . "</p>";
    }
}
?>

<link href="../public/output.css" rel="stylesheet" />
<link rel="stylesheet" href="../src/style.css" />
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-thin-straight/css/uicons-thin-straight.css" />
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css" />
<script src="../public/script/script.js"></script>

<section class="flex items-center justify-center min-h-screen">
    <form action="" method="post" class="w-full max-w-xl p-8 space-y-5 text-white bg-black shadow-lg rounded-2xl">
        <h2 class="mb-4 text-2xl font-bold text-center">Cadastro de Venda</h2>

        <div class="flex gap-4">
            <div class="flex flex-col w-[48%]">
                <label for="valor_venda" class="mb-1 text-sm">Valor da Venda</label>
                <input
                    id="valor_venda"
                    name="valor_venda"
                    type="number"
                    step="0.01"
                    min="0"
                    placeholder="R$"
                    class="px-4 py-2 text-black placeholder-gray-400 rounded-lg"
                    required
                />
            </div>
            <div class="flex flex-col w-[48%]">
                <label for="veiculo_id" class="mb-1 text-sm">Veículo</label>
                <select id="veiculo_id" name="veiculo_id" class="px-4 py-2 text-black rounded-lg cursor-pointer" required onchange="mostrarDescricaoVeiculo()">
                    <option value="">Selecione um veículo</option>
                    <?php if ($resultVeiculosDisp && $resultVeiculosDisp->num_rows > 0): ?>
                        <?php while ($veiculo = $resultVeiculosDisp->fetch_assoc()): ?>
                            <option value="<?php echo $veiculo['id']; ?>" data-descricao="<?php echo htmlspecialchars($veiculo['descricao']); ?>">
                                <?php echo htmlspecialchars($veiculo['marca'] . ' ' . $veiculo['modelo']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option disabled>Não há veículos disponíveis</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="flex flex-col">
            <label for="descricao_veiculo" class="mb-1 text-sm">Descrição do Veículo</label>
            <input
                type="text"
                id="descricao_veiculo"
                class="w-full px-4 py-2 text-black placeholder-gray-400 rounded-lg"
                readonly
                placeholder="Selecione um veículo para ver a descrição"
            />
        </div>

        <div class="flex gap-4">
            <div class="flex flex-col w-[48%]">
                <label for="vendedor_id" class="mb-1 text-sm">Vendedor</label>
                <select id="vendedor_id" name="vendedor_id" class="px-4 py-2 text-black rounded-lg cursor-pointer" required>
                    <option value="">Selecione um vendedor</option>
                    <?php if ($resultVendedores && $resultVendedores->num_rows > 0): ?>
                        <?php while ($vendedor = $resultVendedores->fetch_assoc()): ?>
                            <option value="<?php echo $vendedor['id']; ?>"><?php echo htmlspecialchars($vendedor['nome']); ?></option>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <option disabled>Não há vendedores cadastrados</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="flex flex-col w-[48%]">
                <label for="data_venda" class="mb-1 text-sm">Data da Venda</label>
                <input
                    id="data_venda"
                    name="data_venda"
                    type="date"
                    class="px-4 py-2 text-black rounded-lg"
                    value="<?php echo date('Y-m-d'); ?>"
                    required
                />
            </div>
        </div>

        <div class="flex justify-between pt-2">
            <button type="submit" name="submit" class="w-[48%] h-[42px] font-bold text-white bg-lime-700 rounded-lg hover:bg-lime-900">
                Confirmar
            </button>

            <button type="button" onclick="parent.fecharModalVenda()" class="w-1/2 px-4 py-2 font-bold text-white bg-red-700 rounded hover:bg-red-800">
                Cancelar
            </button>
        </div>
    </form>
</section>

<script>
function mostrarDescricaoVeiculo() {
    const selectVeiculo = document.getElementById('veiculo_id');
    const descricaoInput = document.getElementById('descricao_veiculo');
    const selectedOption = selectVeiculo.options[selectVeiculo.selectedIndex];
    const descricao = selectedOption ? selectedOption.getAttribute('data-descricao') : '';
    descricaoInput.value = descricao || '';
}
</script>
