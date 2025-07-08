<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="\img\logo\logo.png" type="image/x-icon">
  <title>P&A Motors</title>
</head>

<body class="w-full min-h-screen p-0 m-0">
  <header>
    <!-- Menu -->
    <?php
    include_once '../includes/navbar.php';
    ?>
  </header>

  <main>
    <!-- Carrossel -->
    <section>
      <?php
      include_once '../includes/carrossel.php';
      ?>
    </section>

    <!-- Resultados da Busca -->
    <section>
      <?php
      // Verifica a busca
      if (isset($_GET['search']) && !empty($_GET['search'])) {
        include_once '../src/config/config.php';

        $search = mysqli_real_escape_string($connect, $_GET['search']);

        // Realiza a busca com LIKE nas colunas marca e modelo
        $query = "SELECT e.*, v.marca, v.modelo, v.ano, v.combustivel, v.valor, v.km, v.motor, v.categoria, v.descricao AS descricao_veiculo, v.imagem_veiculo
                  FROM estoque e
                  JOIN veiculos v ON e.veiculo_id = v.id
                  WHERE v.modelo LIKE '%$search%' OR v.marca LIKE '%$search%'
                  ORDER BY e.id DESC";

        $result = mysqli_query($connect, $query);

        // Se tiver resultados, exibe os veículos encontrados pela busca
        if ($result && mysqli_num_rows($result) > 0) {
          echo "<p class='mt-10 mb-10 text-xl font-semibold text-center text-gray-600 col-span-full'>Resultados para '$search':</h3>";
          include_once '../includes/card_veiculos.php'; 
        } else {
          // Se não tiver resultados, exibe a mensagem:
          echo "<p class='text-xl font-semibold text-center text-gray-600 col-span-full'>Nenhum veículo encontrado com a marca ou modelo '$search'.</p>";
        }
      } else {
        // Se não houver busca, exibe todos os veículos
        include_once '../includes/card_veiculos.php';
      }
      ?>
    </section>

  </main>

  <!-- Footer -->
  <footer>
    <?php
    include_once '../includes/footer.php';
    ?>
  </footer>
</body>

</html>