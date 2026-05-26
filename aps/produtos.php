<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php 
    include 'config.php';
    include 'navbar.php'; 
    ?>
    
    <div class="container">
        <div class="center">
            <h1>Lista de Produtos</h1>
            
            <?php
            $conn = conectarBD();
            
            // Buscar todos os produtos
            $stmt = $conn->prepare("SELECT p.*, u.nome as usuario_nome FROM produtos p 
                                   LEFT JOIN usuarios u ON p.usuario_id = u.id 
                                   ORDER BY p.data_cadastro DESC");
            $stmt->execute();
            $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <div class="produtos-grid">
                <?php if (count($produtos) > 0): ?>
                    <?php foreach ($produtos as $produto): ?>
                        <div class="produto-card">
                            <!-- Imagem do Produto -->
                            <?php if ($produto['foto_produto'] && $produto['foto_tipo']): 
                                $foto_base64 = base64_encode($produto['foto_produto']);
                            ?>
                                <div class="produto-imagem">
                                    <img src="data:<?php echo $produto['foto_tipo']; ?>;base64,<?php echo $foto_base64; ?>" 
                                         alt="<?php echo htmlspecialchars($produto['nome_produto']); ?>">
                                </div>
                            <?php else: ?>
                                <div class="produto-imagem-placeholder">
                                    <span>📦</span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Informações do Produto -->
                            <h3><?php echo htmlspecialchars($produto['nome_produto']); ?></h3>
                            <p class="tipo"><?php echo htmlspecialchars($produto['tipo_produto']); ?></p>
                            <p class="descricao"><?php echo htmlspecialchars($produto['descricao'] ?: 'Sem descrição'); ?></p>
                            <p class="preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                            <small>ID: <?php echo $produto['id']; ?></small>
                            <?php if (isset($produto['usuario_nome'])): ?>
                                <small class="vendedor">Vendedor: <?php echo htmlspecialchars($produto['usuario_nome']); ?></small>
                            <?php endif; ?>
                            
                            <!-- Botões de Ação (Apenas para o dono do produto) -->
                            <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $produto['usuario_id']): ?>
                                <div class="produto-acoes">
                                    <a href="editar_produto.php?id=<?php echo $produto['id']; ?>" class="btn-editar">✏️ Editar</a>
                                    <a href="excluir_produto.php?id=<?php echo $produto['id']; ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?')">🗑️ Excluir</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum produto cadastrado ainda.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>