<?php
// Inicia a sessão se ainda não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

require_once 'config.php';

$page_title = "Dashboard do Administrador";
include 'header.php';
?>

<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 50px auto;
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
    .dashboard-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 50px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        
        /* Animação */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    .dashboard-hero::before {
        content: '👨‍💼';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .dashboard-hero h1 {
        margin: 0 0 15px 0;
        font-size: 42px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        color: #ffffff;
    }

    .dashboard-hero p {
        margin: 0;
        font-size: 18px;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    /* Alertas */
    .alert {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert-success {
        background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
        color: #155724;
        border: 2px solid #96e6a1;
    }

    .alert-error {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #856404;
        border: 2px solid #fdcb6e;
    }

    /* --- CARDS/SEÇÕES --- */
    .section-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        margin-bottom: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
        
        /* Animação Base */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    /* Delays para efeito cascata */
    .section-card:nth-of-type(1) { animation-delay: 0.2s; } /* Card Famílias */
    .section-card:nth-of-type(2) { animation-delay: 0.4s; } /* Card Doações */

    .section-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .section-title h3 {
        margin: 0;
        font-size: 24px;
        color: #2d3748;
        font-weight: 700;
    }

    /* Botão de Adicionar */
    .manage-link {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
    }

    .manage-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 172, 254, 0.5);
    }

    /* Tabelas */
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 20px;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .data-table thead tr {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .data-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table th:first-child { border-top-left-radius: 12px; }
    .data-table th:last-child { border-top-right-radius: 12px; }

    .data-table tbody tr {
        background: white;
        transition: all 0.3s ease;
    }

    .data-table tbody tr:nth-child(even) { background: #f8f9fa; }

    .data-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        transform: scale(1.005);
    }

    .data-table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        color: #4a5568;
        font-size: 14px;
        vertical-align: middle;
    }

    /* ESTILO NOVO PARA O BOTÃO REMOVER */
    .btn-remover {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5253 100%);
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 4px 10px rgba(238, 82, 83, 0.2);
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-remover:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(238, 82, 83, 0.4);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #a0aec0;
    }
    
    @media (max-width: 768px) {
        /* ... estilos mobile ... */
        .dashboard-container { padding: 15px; }
        .data-table th, .data-table td { padding: 10px 8px; font-size: 12px; }
        .btn-remover { padding: 6px 10px; font-size: 12px; }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-hero">
        <h1>👨‍💼 Dashboard do Administrador</h1>
        <p>Gerencie famílias cadastradas e doações recebidas de forma eficiente</p>
    </div>

    <!-- Mensagens de Feedback -->
    <?php if(isset($_SESSION['msg_success'])): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= $_SESSION['msg_success']; unset($_SESSION['msg_success']); ?></span>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['msg_error'])): ?>
        <div class="alert alert-error">
            <span>✕</span>
            <span><?= $_SESSION['msg_error']; unset($_SESSION['msg_error']); ?></span>
        </div>
    <?php endif; ?>

    <!-- 1. TABELA DE FAMÍLIAS -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">👨‍👩‍👧‍👦</div>
                <h3>Famílias Cadastradas</h3>
            </div>
            <a href="familias.php" class="manage-link">➕ Cadastrar Nova Família</a>
        </div>

        <?php
        $sql_familias = "SELECT id, nome_familia, contato, tipo_doacao, quantidade_descricao FROM familias ORDER BY id DESC";
        if($result_familias = mysqli_query($link, $sql_familias)){
            if(mysqli_num_rows($result_familias) > 0){
                echo "<table class='data-table'>";
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Família</th>";
                            echo "<th>Contato</th>";
                            echo "<th>Necessidade</th>";
                            echo "<th>Descrição</th>";
                            echo "<th width='120' style='text-align: center;'>Ações</th>"; 
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result_familias)){
                        echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['nome_familia']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['contato']) . "</td>";
                            echo "<td><span style='background: #e6f7ff; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; color: #0066cc;'>" . htmlspecialchars($row['tipo_doacao']) . "</span></td>";
                            echo "<td>" . htmlspecialchars($row['quantidade_descricao']) . "</td>";
                            
                            echo "<td style='text-align: center;'>";
                                echo "<a href='delete_item.php?type=familia&id=" . $row['id'] . "' class='btn-remover' onclick='return confirm(\"⚠️ Tem certeza que deseja REMOVER esta família permanentemente?\");'>";
                                echo "🗑️ Remover";
                                echo "</a>";
                            echo "</td>";
                            
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                mysqli_free_result($result_familias);
            } else{
                echo "<div class='empty-state'>";
                    echo "<div class='empty-state-icon'>📦</div>";
                    echo "<p>Nenhuma família cadastrada ainda</p>";
                echo "</div>";
            }
        } else{
            echo "<div class='alert alert-error'><span>✕</span><span>Erro ao carregar famílias: " . mysqli_error($link) . "</span></div>";
        }
        ?>
    </div>

    <!-- 2. TABELA DE DOAÇÕES (DOADORES) -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-title">
                <div class="section-icon">🎁</div>
                <h3>Doações Registradas</h3>
            </div>
        </div>

        <?php
        $sql_doacoes = "SELECT d.id, d.tipo_doacao, d.descricao_quantidade, d.preferencia_contato, o.nome_completo AS nome_doador
                        FROM doacoes d
                        LEFT JOIN doadores o ON d.id_doador = o.id
                        ORDER BY d.id DESC";
        if($result_doacoes = mysqli_query($link, $sql_doacoes)){
            if(mysqli_num_rows($result_doacoes) > 0){
                echo "<table class='data-table'>";
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>Doador</th>";
                            echo "<th>Tipo</th>";
                            echo "<th>Descrição</th>";
                            echo "<th>Contato Pref.</th>";
                            echo "<th width='120' style='text-align: center;'>Ações</th>"; 
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result_doacoes)){
                        echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['nome_doador'] ?? 'Anônimo') . "</strong></td>";
                            echo "<td><span style='background: #fff4e6; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; color: #cc6600;'>" . htmlspecialchars($row['tipo_doacao']) . "</span></td>";
                            echo "<td>" . htmlspecialchars($row['descricao_quantidade']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['preferencia_contato']) . "</td>";
                            
                            echo "<td style='text-align: center;'>";
                                echo "<a href='delete_item.php?type=doacao&id=" . $row['id'] . "' class='btn-remover' onclick='return confirm(\"⚠️ Tem certeza que deseja APAGAR este registro de doação?\");'>";
                                echo "🗑️ Remover";
                                echo "</a>";
                            echo "</td>";
                            
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                mysqli_free_result($result_doacoes);
            } else{
                echo "<div class='empty-state'>";
                    echo "<div class='empty-state-icon'>📦</div>";
                    echo "<p>Nenhuma doação registrada ainda</p>";
                echo "</div>";
            }
        } else{
            echo "<div class='alert alert-error'><span>✕</span><span>Erro ao carregar doações: " . mysqli_error($link) . "</span></div>";
        }
        ?>
    </div>
</div>

<?php
mysqli_close($link);
include 'footer.php';
?>