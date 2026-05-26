<?php
include 'config.php';
verificarLogin();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="center">
            <h1>Cadastrar Novo Produto</h1>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nome_produto = $_POST['nome_produto'] ?? '';
                $descricao = $_POST['descricao'] ?? '';
                $tipo_produto = $_POST['tipo_produto'] ?? '';
                $preco = $_POST['preco'] ?? '';
                
                $erros = [];
                
                // Validações
                if (empty($nome_produto)) {
                    $erros[] = "Nome do produto é obrigatório!";
                }
                if (empty($tipo_produto)) {
                    $erros[] = "Tipo do produto é obrigatório!";
                }
                if (empty($preco) || !is_numeric($preco) || $preco <= 0) {
                    $erros[] = "Preço válido é obrigatório!";
                }
                
                // Processar foto do produto
                $foto_blob = null;
                $foto_tipo = null;
                
                if (isset($_FILES['foto_produto']) && $_FILES['foto_produto']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['foto_produto']['tmp_name'];
                    $fileType = $_FILES['foto_produto']['type'];
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $maxFileSize = 5 * 1024 * 1024; // 5MB
                    
                    if ($_FILES['foto_produto']['size'] > $maxFileSize) {
                        $erros[] = "A foto do produto deve ter no máximo 5MB!";
                    } elseif (in_array($fileType, $allowedTypes)) {
                        $foto_blob = file_get_contents($fileTmpPath);
                        $foto_tipo = $fileType;
                    } else {
                        $erros[] = "Formato de imagem não permitido. Use JPEG, PNG, GIF ou WEBP.";
                    }
                }
                
                if (empty($erros)) {
                    try {
                        $conn = conectarBD();
                        $sql = "INSERT INTO produtos (usuario_id, nome_produto, descricao, tipo_produto, preco, foto_produto, foto_tipo) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$_SESSION['usuario_id'], $nome_produto, $descricao, $tipo_produto, $preco, $foto_blob, $foto_tipo]);
                        
                        echo '<div class="alert alert-success">Produto cadastrado com sucesso! <a href="produtos.php">Ver produtos</a></div>';
                    } catch(PDOException $e) {
                        echo '<div class="alert alert-danger">Erro ao cadastrar produto: ' . $e->getMessage() . '</div>';
                    }
                } else {
                    echo '<div class="alert alert-danger">';
                    foreach ($erros as $erro) {
                        echo $erro . "<br>";
                    }
                    echo '</div>';
                }
            }
            ?>
            
            <form action="cadastrar_produto.php" method="post" class="produto-form" enctype="multipart/form-data">
                <label for="nome_produto">Nome do Produto:</label>
                <input type="text" id="nome_produto" name="nome_produto" required>
                
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="3"></textarea>
                
                <label for="tipo_produto">Tipo do Produto:</label>
                <select id="tipo_produto" name="tipo_produto" required>
                    <option value="">Selecione um tipo</option>
                    <?php
                    $tipos = ['Eletrônicos', 'Roupas', 'Alimentos', 'Livros', 'Móveis', 'Esportes', 'Beleza', 'Brinquedos'];
                    foreach ($tipos as $tipo) {
                        echo "<option value='$tipo'>$tipo</option>";
                    }
                    ?>
                </select>
                
                <label for="preco">Preço (R$):</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0.01" required>
                
                <label for="foto_produto">Foto do Produto:</label>
                <input type="file" id="foto_produto" name="foto_produto" accept="image/*">
                <small style="color: #666; margin-top: -5px; margin-bottom: 10px; display: block;">Formatos permitidos: JPEG, PNG, GIF, WEBP (Max 5MB)</small>
                
                <div class="info-extra">
                    <small>ID do produto será gerado automaticamente</small>
                </div>
                
                <button type="submit" id="enviarBtn">Cadastrar Produto</button>
            </form>
        </div>
    </div>
</body>
</html>