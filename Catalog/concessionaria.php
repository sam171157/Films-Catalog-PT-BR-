<?php
$conn = new mysqli("localhost", "root", "", "carros_db");

if ($conn->connect_error) {
    die("Falha na conexão: ". $conn->connect_error);
}

$sql = "SELECT id, marca, modelo, ano, preco FROM carros";
$result = $conn->query($sql);

$carros = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $carros[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charshet="utf-8">
        <meta name="viewport" content="width=device-width, inicial scale=1.0">
        <title>Concessionária</title>
        <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .carro { border: 1px solid #ddd; margin: 10px; padding: 10px; display: inline-block; }
    </style>
    </head>
<body>
    <h1>Loja de Carros</h1>
    <div class="carro">
        <h2><?php echo htmlspecialchars($carro['$marca'] . " " . $carro['$modelo']); ?></h2>
    <p>Ano: <?php echo htmlspecialchars($carro['ano']); ?></p>
    <p>Preço: R$ <?php echo number_format($carro['$preco'], 2, ',' '.'); ?></p>
    <a href="detalhes.php?id=<?php echo htmlspecialchars($carro['id']); ?>">Ver Detalhes</a>
</div>
<?php endforeach; ?>
<?php else: ?>
    <p>Nenhum carro disponível no momento.</p>
    <?php endif; ?>
</body>
</html>