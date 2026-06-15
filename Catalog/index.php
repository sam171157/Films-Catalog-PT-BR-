<?php
// Conexão com o banco de dados
$host = 'localhost'; // Define o servidor do banco de dados como "localhost".
$dbname = 'estoque'; // Nome do banco de dados a ser utilizado.
$user = 'root'; // Nome de usuário para conexão com o banco.
$pass = ''; // Senha do usuário para conexão com o banco.

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass); // Cria uma nova instância de PDO para conectar ao banco.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configura o modo de erro do PDO para lançar exceções.
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage()); // Exibe mensagem de erro e encerra a execução em caso de falha.
}

// Ações CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') { // Verifica se o método HTTP da requisição é POST.
    if (isset($_POST['add'])) { // Verifica se o botão de adicionar foi acionado.
        $nome = $_POST['nome']; // Obtém o nome do produto enviado pelo formulário.
        $quantidade = $_POST['quantidade']; // Obtém a quantidade do produto enviada pelo formulário.
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, quantidade) VALUES (?, ?)"); // Prepara a query SQL para inserir os dados.
        $stmt->execute([$nome, $quantidade]); // Executa a query com os valores fornecidos.
    } elseif (isset($_POST['update'])) { // Verifica se o botão de atualizar foi acionado.
        $id = $_POST['id']; // Obtém o ID do produto enviado pelo formulário.
        $nome = $_POST['nome']; // Obtém o novo nome do produto.
        $quantidade = $_POST['quantidade']; // Obtém a nova quantidade do produto.
        $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, quantidade = ? WHERE id = ?"); // Prepara a query SQL para atualizar os dados.
        $stmt->execute([$nome, $quantidade, $id]); // Executa a query com os valores fornecidos.
    } elseif (isset($_POST['delete'])) { // Verifica se o botão de excluir foi acionado.
        $id = $_POST['id']; // Obtém o ID do produto enviado pelo formulário.
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?"); // Prepara a query SQL para deletar o produto.
        $stmt->execute([$id]); // Executa a query com o valor fornecido.
    }
}

// Listagem dos produtos
$produtos = $pdo->query("SELECT * FROM produtos")->fetchAll(PDO::FETCH_ASSOC); // Consulta todos os produtos no banco e retorna como array associativo.
?>

<!DOCTYPE html>
<html>
<head>
    <title>Controle de Estoque</title> <!-- Define o título da página. -->
    <style>
        body {
    font-family: Arial, sans-serif; /* Define a fonte principal da página como Arial, com uma alternativa sans-serif. */
    background-color: #f4f4f4; /* Define a cor de fundo do corpo como um cinza claro. */
    text-align: center; /* Centraliza o texto no corpo da página. */
}

h2 {
    color: #333; /* Define a cor do texto do título como cinza escuro. */
}

form {
    margin: 20px 0; /* Define uma margem de 20px acima e abaixo do formulário. */
}

input, button {
    padding: 10px; /* Adiciona 10px de preenchimento interno aos campos e botões. */
    margin: 5px; /* Adiciona 5px de margem externa ao redor de cada campo e botão. */
}

table {
    width: 60%; /* Define a largura da tabela como 60% da largura da página. */
    margin: 20px auto; /* Centraliza a tabela horizontalmente e adiciona 20px de margem vertical. */
    border-collapse: collapse; /* Remove o espaço entre as bordas das células da tabela. */
    background: #fff; /* Define a cor de fundo da tabela como branco. */
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Adiciona uma sombra sutil ao redor da tabela. */
}

th, td {
    padding: 10px; /* Adiciona 10px de preenchimento interno às células da tabela. */
    border: 1px solid #ddd; /* Define uma borda de 1px sólida e cinza claro ao redor das células. */
    text-align: center; /* Centraliza o texto dentro das células. */
}

th {
    background-color: #007BFF; /* Define a cor de fundo dos cabeçalhos da tabela como azul. */
    color: white; /* Define a cor do texto dos cabeçalhos da tabela como branco. */
}

button {
    background-color: #28a745; /* Define a cor de fundo dos botões como verde. */
    color: white; /* Define a cor do texto dos botões como branco. */
    border: none; /* Remove quaisquer bordas do botão. */
    cursor: pointer; /* Define o cursor como "pointer" ao passar sobre o botão. */
}

button:hover {
    background-color: #218838; /* Altera a cor de fundo do botão para um verde mais escuro ao passar o cursor. */
}
    </style>
</head>
<body>
    <h2>Controle de Estoque</h2> <!-- Título principal da página. -->
    <form method="POST"> <!-- Formulário para adicionar novos produtos. -->
        <input type="text" name="nome" placeholder="Nome do produto" required> <!-- Campo para inserir o nome do produto. -->
        <input type="number" name="quantidade" placeholder="Quantidade" required> <!-- Campo para inserir a quantidade do produto. -->
        <button type="submit" name="add">Adicionar</button> <!-- Botão para adicionar o produto. -->
    </form>
    <table border="1"> <!-- Cria uma tabela com borda para exibir os produtos. -->
        <tr>
            <th>ID</th> <!-- Cabeçalho da coluna ID. -->
            <th>Nome</th> <!-- Cabeçalho da coluna Nome. -->
            <th>Quantidade</th> <!-- Cabeçalho da coluna Quantidade. -->
            <th>Ações</th> <!-- Cabeçalho da coluna Ações. -->
        </tr>
        <?php foreach ($produtos as $produto): ?> <!-- Itera sobre a lista de produtos obtidos do banco. -->
        <tr>
            <td><?= $produto['id'] ?></td> <!-- Exibe o ID do produto. -->
            <td><?= $produto['nome'] ?></td> <!-- Exibe o nome do produto. -->
            <td><?= $produto['quantidade'] ?></td> <!-- Exibe a quantidade do produto. -->
            <td>
                <form method="POST" style="display:inline-block;"> <!-- Formulário para editar o produto. -->
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>"> <!-- Campo oculto com o ID do produto. -->
                    <input type="text" name="nome" value="<?= $produto['nome'] ?>" required> <!-- Campo para atualizar o nome do produto. -->
                    <input type="number" name="quantidade" value="<?= $produto['quantidade'] ?>" required> <!-- Campo para atualizar a quantidade do produto. -->
                    <button type="submit" name="update">Editar</button> <!-- Botão para salvar as alterações. -->
                </form>
                <form method="POST" style="display:inline-block;"> <!-- Formulário para excluir o produto. -->
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>"> <!-- Campo oculto com o ID do produto. -->
                    <button type="submit" name="delete">Excluir</button> <!-- Botão para excluir o produto. -->
                </form>
            </td>
        </tr>
        <?php endforeach; ?> <!-- Fim da iteração dos produtos. -->
    </table>
</body>
</html>