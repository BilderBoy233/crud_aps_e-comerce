<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php 
    include 'config.php';
    include 'navbar.php'; 
    ?>
    
    <div class="center">
        <?php
        // Redirecionar se já estiver logado
        if (isset($_SESSION['usuario_id'])) {
            header('Location: produtos.php');
            exit();
        }
        
        echo "<h1>Login</h1>";
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            
            if (empty($email) || empty($senha)) {
                echo '<div class="alert alert-danger">Email e senha são obrigatórios!</div>';
            } else {
                try {
                    $conn = conectarBD();
                    $stmt = $conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
                    $stmt->execute([$email]);
                    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($usuario && password_verify($senha, $usuario['senha'])) {
                        $_SESSION['usuario_id'] = $usuario['id'];
                        $_SESSION['usuario_nome'] = $usuario['nome'];
                        $_SESSION['usuario_email'] = $usuario['email'];
                        
                        echo '<div class="alert alert-success">Login realizado com sucesso! Redirecionando...</div>';
                        echo '<meta http-equiv="refresh" content="2;url=produtos.php">';
                    } else {
                        echo '<div class="alert alert-danger">Email ou senha incorretos!</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="alert alert-danger">Erro ao fazer login!</div>';
                }
            }
        }
        ?>
    </div>
    <div class="center">
        <form action="login.php" method="post">
            <label for="email">Email: </label> 
            <input type="email" id="email" name="email" required>
            
            <label for="senha">Senha: </label> 
            <input type="password" id="senha" name="senha" required>
            
            <button type="submit" id="enviarBtn">Entrar</button>
        </form>
        <p style="margin-top: 20px;">Não tem conta? <a href="sign.php">Cadastre-se</a></p>
    </div>
</body>
</html>