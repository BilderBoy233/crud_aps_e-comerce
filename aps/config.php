<?php
// config.php
if (!defined('CONFIG_LOADED')) {
    define('CONFIG_LOADED', true);

    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'sistema_cadastro');

    function conectarBD() {
        try {
            $conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch(PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }

    // Função para verificar se usuário está logado
    function verificarLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: login.php');
            exit();
        }
    }

    // Iniciar sessão para todas as páginas
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
?>