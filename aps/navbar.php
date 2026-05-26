<?php
// navbar.php - Componente de navegação
// Não incluir config.php aqui para evitar duplicação
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav>
    <ul>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <!-- Menu para usuário logado -->
            <li><a href="produtos.php">Produtos</a></li>
            <li><a href="cadastrar_produto.php">Cadastrar Produto</a></li>
            <li style="margin-left: auto;">
                <div class="user-menu">
                    <?php
                    // Buscar foto do usuário - incluir config apenas se necessário
                    if (!function_exists('conectarBD')) {
                        include 'config.php';
                    }
                    
                    try {
                        $conn = conectarBD();
                        $stmt = $conn->prepare("SELECT foto_perfil, foto_tipo, nome FROM usuarios WHERE id = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($usuario && $usuario['foto_perfil'] && $usuario['foto_tipo']): 
                            $foto_base64 = base64_encode($usuario['foto_perfil']);
                    ?>
                            <img src="data:<?php echo $usuario['foto_tipo']; ?>;base64,<?php echo $foto_base64; ?>" 
                                 alt="Perfil" class="nav-avatar" id="perfilBtn">
                    <?php 
                        elseif ($usuario): 
                    ?>
                            <div class="nav-avatar-placeholder" id="perfilBtn">
                                <?php echo strtoupper(substr($usuario['nome'], 0, 1)); ?>
                            </div>
                    <?php 
                        endif;
                    } catch(Exception $e) {
                        // Fallback se não conseguir conectar
                    ?>
                        <div class="nav-avatar-placeholder" id="perfilBtn">
                            <?php echo strtoupper(substr($_SESSION['usuario_nome'] ?? 'U', 0, 1)); ?>
                        </div>
                    <?php
                    }
                    ?>
                    
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="perfil.php">Meu Perfil</a>
                        <a href="logout.php">Sair</a>
                    </div>
                </div>
            </li>
        <?php else: ?>
            <!-- Menu para usuário não logado -->
            <li><a href="login.php">Login</a></li>
            <li><a href="sign.php">Sign</a></li>
            <li><a href="produtos.php">Produtos</a></li>
        <?php endif; ?>
    </ul>
</nav>

<script>
// Script para o dropdown do perfil
document.addEventListener('DOMContentLoaded', function() {
    const perfilBtn = document.getElementById('perfilBtn');
    const dropdownMenu = document.getElementById('dropdownMenu');
    
    if (perfilBtn && dropdownMenu) {
        perfilBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });
        
        // Fechar dropdown ao clicar fora
        document.addEventListener('click', function() {
            dropdownMenu.classList.remove('show');
        });
    }
});
</script>