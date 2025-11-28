<?php
// Inicia a sessão para usar variáveis de sessão
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define o título padrão
$page_title = $page_title ?? "SOS Comunidade";

// Função para verificar se o usuário é administrador
function is_admin() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
}

// Define os links de navegação
$nav_links = [
    "Início" => "index.php",
    "Cadastro Famílias" => "familias.php", // Link visível apenas se a lógica abaixo permitir
    "Formulário Doações" => "doacoes.php",
    "Dicas e Informações" => "dicas.php",
];

// Lógica de visibilidade dos links
if (is_admin()) {
    $nav_links["Dashboard"] = "admin_dashboard.php";
    // Admin vê cadastro de famílias (remova o unset se admin puder ver)
    // Se admin NÃO deve ver cadastro de familias no menu principal, mantenha o unset abaixo:
    unset($nav_links["Cadastro Famílias"]); 
} else {
    // Se não for admin, o cadastro de famílias não deve aparecer
    unset($nav_links["Cadastro Famílias"]);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Importando a fonte Poppins para combinar com a página de doações -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Se você ainda usa o estilos.css para outras coisas, mantenha-o. 
         O style abaixo vai garantir o visual do header especificamente. -->
    <link rel="stylesheet" href="estilos.css">

    <style>
        /* Reset e Fonte Global */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7fafc; /* Fundo cinza bem claro para o site */
            color: #2d3748;
        }

        /* Estilo da Barra de Navegação */
        nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* O mesmo gradiente roxo */
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.25);
            position: sticky; /* Opcional: mantém o menu no topo ao rolar */
            top: 0;
            z-index: 1000;
        }

        /* Container para os links da esquerda */
        .nav-menu {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        /* Estilo dos Links */
        nav a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #764ba2;
            transform: translateY(-2px);
        }

        /* Estilo especial para o botão de Login/Logout */
        .auth-btn {
            background-color: white;
            color: #764ba2 !important; /* Texto roxo */
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 8px 20px;
        }

        .auth-btn:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        /* Responsividade para telas menores */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 1rem;
                gap: 15px;
            }
            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <nav>
        <!-- Grupo de links principais -->
        <div class="nav-menu">
            <?php foreach ($nav_links as $text => $url): ?>
                <a href="<?php echo htmlspecialchars($url); ?>"><?php echo htmlspecialchars($text); ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Botão de Ação (Login/Logout) separado à direita -->
        <?php if (is_admin()): ?>
            <a href="logout.php" class="auth-btn">Sair (Admin)</a>
        <?php else: ?>
            <a href="login.php" class="auth-btn">Login (Admin)</a>
        <?php endif; ?>
    </nav>

    <!-- A tag main permanece aberta aqui para envolver o conteúdo das outras páginas -->
    <main>