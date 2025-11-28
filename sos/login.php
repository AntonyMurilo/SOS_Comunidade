<?php
require_once 'config.php';
session_start();

if (!empty($_SESSION["loggedin"])) {
    header("Location: admin_dashboard.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $sql = "SELECT id, usuario FROM administradores WHERE usuario = ? AND senha = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);

    if ($admin) {
        $_SESSION["loggedin"] = true;
        $_SESSION["id"] = $admin["id"];
        $_SESSION["username"] = $admin["usuario"];
        header("Location: admin_dashboard.php");
        exit;
    }
    $erro = "Usuário ou senha inválidos.";
}

$page_title = "Login do Administrador";
include 'header.php';
?>

<style>
    .login-container {
        max-width: 450px;
        margin: 80px auto;
        padding: 20px;
    }

    /* --- DEFINIÇÃO DA ANIMAÇÃO (NOVO) --- */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* --- HERO SECTION --- */
    .login-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 50px 35px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        
        /* Animação */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    .login-hero::before {
        content: '🔐';
        position: absolute;
        font-size: 150px;
        opacity: 0.1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .login-hero h1 {
        margin: 0 0 10px 0;
        font-size: 32px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        color: #ffffffff;
    }

    .login-hero p {
        margin: 0;
        font-size: 15px;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    .alert-error {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #856404;
        border: 2px solid #fdcb6e;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: shake 0.5s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }

    /* --- CARD DE LOGIN --- */
    .card-login {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
        
        /* Animação com Delay */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.2s;
    }

    .card-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .label-icon {
        font-size: 18px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f7fafc;
        font-family: inherit;
    }

    .form-group input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background-color: #fff;
    }

    .btn-login {
        width: 100%;
        padding: 16px;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        margin-top: 10px;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-login:hover::before {
        width: 400px;
        height: 400px;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .info-box {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-left: 4px solid #667eea;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 13px;
        color: #4a5568;
        line-height: 1.6;
    }

    .password-toggle {
        position: relative;
    }

    .password-toggle-btn {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 20px;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #718096;
        transition: color 0.3s ease;
    }

    .password-toggle-btn:hover {
        color: #667eea;
    }

    @media (max-width: 768px) {
        .login-container {
            padding: 15px;
            margin: 50px auto;
        }

        .login-hero {
            padding: 40px 25px;
        }

        .login-hero h1 {
            font-size: 26px;
        }

        .card-login {
            padding: 30px 25px;
        }
    }
</style>

<div class="login-container">
    <div class="login-hero">
        <h1>🔐 Área do Administrador</h1>
        <p>Acesse o painel de controle</p>
    </div>

    <?php if ($erro): ?>
        <div class="alert-error">
            <span>✕</span>
            <span><?= $erro ?></span>
        </div>
    <?php endif; ?>

    <div class="card-login">
        <div class="info-box">
            🔒 <strong>Acesso Restrito:</strong> Esta área é exclusiva para administradores autorizados do sistema.
        </div>

        <form method="post">
            <div class="form-group">
                <label for="username">
                    <span class="label-icon">👤</span>
                    Usuário
                </label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Digite seu usuário"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">
                    <span class="label-icon">🔑</span>
                    Senha
                </label>
                <div class="password-toggle">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required
                    >
                    <button 
                        type="button" 
                        class="password-toggle-btn" 
                        onclick="togglePassword()"
                        tabindex="-1"
                    >
                        <span id="eye-icon">👁️</span>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                🚀 Entrar no Sistema
            </button>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        eyeIcon.textContent = '👁️';
    }
}

// Permitir toggle com Enter no botão do olho
document.querySelector('.password-toggle-btn').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        togglePassword();
    }
});
</script>

<?php include 'footer.php'; ?>