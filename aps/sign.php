<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign - Cadastro de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php 
    // Iniciar sessão apenas uma vez
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include 'navbar.php'; 
    ?>
    
    <div class="center">
        <h1>Sistema de Cadastro</h1>
    </div>
    <div class="center">
        <?php
        // Redirecionar se já estiver logado
        if (isset($_SESSION['usuario_id'])) {
            header('Location: produtos.php');
            exit();
        }
        
        // Verificar se o formulário foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            include 'config.php';
            
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $confirmar_senha = $_POST['confirmar_senha'] ?? '';
            $data_nascimento = $_POST['date'] ?? null;
            
            $erros = [];
            
            // Validações
            if (empty($nome) || empty($email) || empty($senha)) {
                $erros[] = "Todos os campos são obrigatórios!";
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erros[] = "Email inválido!";
            }
            
            if ($senha !== $confirmar_senha) {
                $erros[] = "As senhas não coincidem!";
            }
            
            if (strlen($senha) < 6) {
                $erros[] = "A senha deve ter pelo menos 6 caracteres!";
            }
            
            if (empty($erros)) {
                try {
                    $conn = conectarBD();
                    
                    // Verificar se email já existe
                    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
                    $stmt->execute([$email]);
                    
                    if ($stmt->rowCount() > 0) {
                        $erros[] = "Este email já está cadastrado!";
                    } else {
                        // Processar foto
                        $foto_blob = null;
                        $foto_tipo = null;
                        
                        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
                            $fileTmpPath = $_FILES['file']['tmp_name'];
                            $fileType = $_FILES['file']['type'];
                            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                            
                            if (in_array($fileType, $allowedTypes)) {
                                $foto_blob = file_get_contents($fileTmpPath);
                                $foto_tipo = $fileType;
                            }
                        }
                        
                        // Hash da senha
                        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                        
                        // Inserir usuário
                        $sql = "INSERT INTO usuarios (nome, email, senha, data_nascimento, foto_perfil, foto_tipo) 
                                VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$nome, $email, $senha_hash, $data_nascimento, $foto_blob, $foto_tipo]);
                        
                        echo '<div class="alert alert-success">Cadastro realizado com sucesso! Faça seu <a href="login.php">login</a>.</div>';
                    }
                } catch(PDOException $e) {
                    $erros[] = "Erro ao cadastrar: " . $e->getMessage();
                }
            }
            
            // Exibir erros
            if (!empty($erros)) {
                echo '<div class="alert alert-danger">';
                foreach ($erros as $erro) {
                    echo $erro . "<br>";
                }
                echo '</div>';
            }
        }
        ?>
        
        <form action="sign.php" enctype="multipart/form-data" method="post">
            <label for="nome">Nome completo: </label>
            <input type="text" id="nome" name="nome" required>
            
            <label for="email">Email: </label> 
            <input type="email" id="email" name="email" required>
            
            <label for="date">Data de Nascimento: </label>
            <input type="date" id="date" name="date">
            
            <label for="senha">Senha: </label> 
            <input type="password" id="senha" name="senha" required>
            
            <label for="confirmar_senha">Confirmar Senha: </label> 
            <input type="password" id="confirmar_senha" name="confirmar_senha" required>
            
            <label for="file">Foto de perfil: </label>
            <input type="file" name="file" accept="image/*">
            
            <button type="submit" id="enviarBtn">Cadastrar</button>
        </form>
        
        <p style="margin-top: 20px;">Já tem conta? <a href="login.php">Faça login</a></p>
    </div>
</body>
</html>