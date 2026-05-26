<?php
include 'config.php';
verificarLogin();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="center">
            <h1>Meu Perfil</h1>
            
            <div class="perfil-container">
                <?php
                $conn = conectarBD();
                $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
                $stmt->execute([$_SESSION['usuario_id']]);
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($usuario):
                ?>
                
                <div class="perfil-header">
                    <?php if ($usuario['foto_perfil'] && $usuario['foto_tipo']): 
                        $foto_base64 = base64_encode($usuario['foto_perfil']);
                    ?>
                        <img src="data:<?php echo $usuario['foto_tipo']; ?>;base64,<?php echo $foto_base64; ?>" 
                             alt="Foto de perfil" class="foto-perfil">
                    <?php else: ?>
                        <div class="foto-placeholder">
                            <span><?php echo strtoupper(substr($usuario['nome'], 0, 1)); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="perfil-info">
                    <p><strong>ID:</strong> <?php echo $usuario['id']; ?></p>
                    <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario['nome']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                    <p><strong>Data de Nascimento:</strong> <?php echo $usuario['data_nascimento'] ? date('d/m/Y', strtotime($usuario['data_nascimento'])) : 'Não informada'; ?></p>
                    <p><strong>Data de Cadastro:</strong> <?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></p>
                </div>
                
                <div class="perfil-stats">
                    <h3>Meus Produtos</h3>
                    <?php
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM produtos WHERE usuario_id = ?");
                    $stmt->execute([$_SESSION['usuario_id']]);
                    $total_produtos = $stmt->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <p>Total de produtos cadastrados: <?php echo $total_produtos['total']; ?></p>
                    <a href="produtos.php" class="btn-primary">Ver meus produtos</a>
                </div>
                
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>