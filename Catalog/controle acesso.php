<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'controle_acesso');
if ($conn->connect_error) die("Falha na conexão: " . $conn->connect_error);

function login($usuario, $senha) {
    global $conn
    $stmt = $conn->prepare("SELECT id, senha, admin FROM usuarios WHERE usuarios = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($senha, $row ['senha'])) {
            $_SESSION['user_id'] = $row ['id'];
            $_SESSION['admin'] = $row ['admin'];
            registrar_acesso($row['id']);
            header("Location: dashboard.php");
            exit();
        }
    }
    echo "<p class='error'>Usuário ou senha inválidos</p>";
}

function registrar_acesso($user_id) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO acessos (usuario_id, data_hora) VALUES (?, NOW))");
    $stmt-> bind_param("i", $user_id);
    $stmt->execute();
}

if ($_SERVER['REQUEST METHOD'] === 'POST') {
    login($_POST['usuario'], $_POST['senha']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #2c3e50, #4ca1af);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            text-align: center;
        }
        input, button {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }
        input {
            background: rgba(255, 255, 255, 0.5);
            color: #333;
        }
        button {
            background: #4ca1af;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #2c3e50;
        }
        .error {
            color: red;
        }
        </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuário" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>

        <?php> if (isset($_SESSION['admin'])&& $_SESSION['admin']): ?>
            <h2> Cadastro de Usuários</h2>
            <form method="POST" ACTION="cadastro.php">
                <input type="text" name="novo_usuario" placeholder="Novo Usuário" required>
                <input type="password" name="nova_senha" placeholder="Senha" required>
                <label>Admin:</label>
                <input type="checkbox" name="admin" value="1">
                <button type="submit">Cadastrar</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
