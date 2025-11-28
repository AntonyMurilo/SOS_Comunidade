<?php
require_once 'config.php';
session_start();

// Você pode remover este trecho se a conexão em config.php já existir
if (!isset($link)) {
    // $link = mysqli_connect('localhost', 'root', '', 'sos_comunidade');
}

$msg = "";
$tipo_msg = "";

// Processa o formulário unificado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize e capture os dados
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");
    $cidade = trim($_POST["cidade"] ?? "");
    $estado = trim($_POST["estado"] ?? "");
    
    // CAMPOS OBRIGATÓRIOS
    $tipo_doacao = trim($_POST["tipo_doacao"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    // Verifica se os campos OBRIGATÓRIOS foram preenchidos
    if (!empty($tipo_doacao) && !empty($descricao)) {
        $id_doador = null;
        
        // Se pelo menos um dado do doador foi preenchido, cadastra o doador
        if (!empty($nome) || !empty($email) || !empty($telefone)) {
            $sql = "INSERT INTO doadores (nome_completo, email, telefone, endereco, cidade, estado) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($link, $sql);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssss", $nome, $email, $telefone, $endereco, $cidade, $estado);
                if (mysqli_stmt_execute($stmt)) {
                    $id_doador = mysqli_insert_id($link);
                }
                mysqli_stmt_close($stmt);
            } else {
                 $msg = "Erro de preparação de doador: " . mysqli_error($link);
                 $tipo_msg = "erro";
            }
        }

        // Se não houve erro de preparação anterior, registra a doação
        if ($tipo_msg !== "erro") {
            $sql = "INSERT INTO doacoes (tipo_doacao, descricao_quantidade, id_doador) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($link, $sql);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssi", $tipo_doacao, $descricao, $id_doador);

                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Doação registrada com sucesso! Obrigado pela sua contribuição.";
                    $tipo_msg = "sucesso";
                    $_POST = array(); 
                } else {
                    $msg = "Erro ao registrar a doação: " . mysqli_error($link);
                    $tipo_msg = "erro";
                }
                mysqli_stmt_close($stmt);
            } else {
                $msg = "Erro de preparação de doação: " . mysqli_error($link);
                $tipo_msg = "erro";
            }
        }
    } else {
        $msg = "Preencha o **tipo** e a **descrição** da doação. Eles são obrigatórios.";
        $tipo_msg = "erro";
    }
}

// Consulta necessidades das famílias
$necessidades = [];
if (isset($link) && $link) {
    $result = mysqli_query($link, "SELECT nome_familia, tipo_doacao, quantidade_descricao FROM familias ORDER BY id DESC");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $necessidades[] = $row;
        }
    }
    mysqli_close($link);
}

$page_title = "Central de Doações";
include 'header.php';
?>

<style>
    /* ... Configurações Gerais ... */
    
    .doacoes-container {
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

    /* --- ESTILO DO BOTÃO VOLTAR --- */
    .back-to-home {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 25px;
        background-color: white;
        color: #667eea;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        border-radius: 50px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.15);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(102, 126, 234, 0.1);
        
        /* Animação */
        opacity: 0; 
        animation: fadeInUp 0.8s ease forwards;
    }

    .back-to-home:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateX(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        border-color: transparent;
    }

    /* --- HERO SECTION --- */
    .doacoes-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 50px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;

        /* Animação com pequeno delay */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.1s;
    }

    .doacoes-hero::before {
        content: '🎁';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .doacoes-hero h1 {
        margin: 0 0 15px 0;
        font-size: 42px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        color: #ffffffff;
    }

    .doacoes-hero p {
        margin: 0;
        font-size: 18px;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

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

    /* --- CARDS PRINCIPAIS --- */
    .card-section {
        background: white;
        border-radius: 20px;
        padding: 35px;
        margin-bottom: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;

        /* Animação Base */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        /* Delay base para o primeiro card */
        animation-delay: 0.3s;
    }

    /* Seletor para o segundo .card-section (Formulário) ter mais delay */
    .card-section + .card-section {
        animation-delay: 0.5s;
    }

    .card-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .card-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .icon-necessidade { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon-doacao { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }

    .card-header-text h3 {
        margin: 0 0 5px 0;
        font-size: 24px;
        color: #2d3748;
        font-weight: 700;
    }

    .card-header-text span {
        font-size: 14px;
        color: #718096;
    }

    .section-divider {
        padding: 25px 0;
        border-bottom: 2px solid #f0f0f0;
    }

    .section-divider:last-of-type {
        border-bottom: none;
        padding-bottom: 0;
    }

    .section-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .section-title-row h4 {
        font-size: 18px;
        color: #2d3748;
        margin: 0;
        font-weight: 700;
    }

    .badge {
        font-size: 11px;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-optional {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #856404;
    }

    .badge-required {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-left: 4px solid #667eea;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
        color: #4a5568;
        line-height: 1.6;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 15px;
    }

    .form-group { display: flex; flex-direction: column; }
    .form-group.small { grid-column: span 1; max-width: 120px; }
    .form-group.large { grid-column: span 2; }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f7fafc;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background-color: #fff;
    }

    .btn-submit {
        width: 100%;
        max-width: 300px;
        margin: 30px auto 0;
        display: block;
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
    }

    .btn-submit::before {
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

    .btn-submit:hover::before { width: 300px; height: 300px; }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .necessidades-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .necessidade-card {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }

    .necessidade-card:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }

    .necessidade-familia {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 10px;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .necessidade-desc {
        font-size: 14px;
        color: #718096;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .necessidade-badge {
        display: inline-block;
        background: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        color: #667eea;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #a0aec0;
    }

    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state p { font-size: 16px; color: #718096; }

    /* === BOTÃO VOLTAR AO TOPO === */
    .scroll-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        opacity: 0;
        visibility: hidden;
        transform: scale(0.8) translateY(20px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .scroll-to-top.show {
        opacity: 1;
        visibility: visible;
        transform: scale(1) translateY(0);
    }

    .scroll-to-top:hover {
        transform: scale(1.1) translateY(-3px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    }

    .scroll-to-top:active {
        transform: scale(0.95);
    }

    @media (max-width: 768px) {
        .doacoes-container { padding: 15px; margin: 30px auto; }
        .doacoes-hero { padding: 40px 25px; }
        .doacoes-hero h1 { font-size: 32px; }
        .card-section { padding: 25px 20px; }
        .form-row { grid-template-columns: 1fr; }
        .form-group.large, .form-group.small { grid-column: span 1; max-width: 100%; }
        .necessidades-grid { grid-template-columns: 1fr; }

        .scroll-to-top {
            bottom: 20px;
            right: 20px;
            width: 55px;
            height: 55px;
            font-size: 1.3rem;
        }
    }
</style>

<div class="doacoes-container">
    <a href="index.php" class="back-to-home">
        &larr; Voltar para o Início
    </a>

    <div class="doacoes-hero">
        <h1>💝 Central de Doações</h1>
        <p>Sua contribuição transforma vidas. Junte-se a nós nessa corrente do bem!</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert <?= $tipo_msg == 'sucesso' ? 'alert-success' : 'alert-error' ?>">
            <span><?= $tipo_msg == 'sucesso' ? '✓' : '✕' ?></span>
            <span><?= htmlspecialchars($msg) ?></span>
        </div>
    <?php endif; ?>

    <div class="card-section">
        <div class="card-header">
            <div class="card-icon icon-necessidade">📋</div>
            <div class="card-header-text">
                <h3>Necessidades das Famílias</h3>
                <span>Veja como você pode ajudar agora</span>
            </div>
        </div>

        <?php if ($necessidades): ?>
            <div class="necessidades-grid">
                <?php foreach ($necessidades as $n): ?>
                    <div class="necessidade-card">
                        <div class="necessidade-familia">
                            👨‍👩‍👧 <?= htmlspecialchars($n['nome_familia']) ?>
                        </div>
                        <div class="necessidade-desc">
                            <?= htmlspecialchars($n['quantidade_descricao']) ?>
                        </div>
                        <span class="necessidade-badge">
                            <?= htmlspecialchars(ucfirst($n['tipo_doacao'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <p>Nenhuma necessidade cadastrada no momento</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-section">
        <div class="card-header">
            <div class="card-icon icon-doacao">🎁</div>
            <div class="card-header-text">
                <h3>Fazer uma Doação</h3>
                <span>Preencha as informações abaixo para registrar sua doação</span>
            </div>
        </div>

        <form method="post">
            <div class="section-divider">
                <div class="section-title-row">
                    <h4>📦 Informações da Doação</h4>
                    <span class="badge badge-required">Obrigatório</span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipo_doacao">Tipo de Doação</label>
                        <select id="tipo_doacao" name="tipo_doacao" required>
                            <option value="">Selecione o tipo</option>
                            <option value="alimentos">🥫 Alimentos</option>
                            <option value="roupas">👕 Roupas</option>
                            <option value="higiene">🧴 Produtos de Higiene</option>
                            <option value="moveis">🪑 Móveis</option>
                            <option value="eletrodomesticos">🔌 Eletrodomésticos</option>
                            <option value="dinheiro">💰 Dinheiro</option>
                            <option value="outros">📦 Outros</option>
                        </select>
                    </div>

                    <div class="form-group large">
                        <label for="descricao">Descrição e Quantidade</label>
                        <input type="text" id="descricao" name="descricao" placeholder="Ex: 10 cestas básicas, 5 cobertores, roupas infantis tamanho 8..." required>
                    </div>
                </div>
            </div>

            <div class="section-divider">
                <div class="section-title-row">
                    <h4>👤 Seus Dados</h4>
                    <span class="badge badge-optional">Opcional</span>
                </div>

                <div class="info-box">
                    💡 <strong>Doação Anônima:</strong> O preenchimento dos seus dados é opcional. Se preferir doar anonimamente, basta deixar os campos abaixo em branco e preencher apenas as informações da doação acima.
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="seu@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                    </div>
                </div>

                <div class="form-row" style="margin-top: 20px;">
                    <div class="form-group large">
                        <label for="endereco">Endereço</label>
                        <input type="text" id="endereco" name="endereco" placeholder="Rua, número, bairro">
                    </div>

                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" placeholder="Sua cidade">
                    </div>

                    <div class="form-group small">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado">
                            <option value="">UF</option>
                            <option value="AC">AC</option>
                            <option value="AL">AL</option>
                            <option value="AP">AP</option>
                            <option value="AM">AM</option>
                            <option value="BA">BA</option>
                            <option value="CE">CE</option>
                            <option value="DF">DF</option>
                            <option value="ES">ES</option>
                            <option value="GO">GO</option>
                            <option value="MA">MA</option>
                            <option value="MT">MT</option>
                            <option value="MS">MS</option>
                            <option value="MG">MG</option>
                            <option value="PA">PA</option>
                            <option value="PB">PB</option>
                            <option value="PR">PR</option>
                            <option value="PE">PE</option>
                            <option value="PI">PI</option>
                            <option value="RJ">RJ</option>
                            <option value="RN">RN</option>
                            <option value="RS">RS</option>
                            <option value="RO">RO</option>
                            <option value="RR">RR</option>
                            <option value="SC">SC</option>
                            <option value="SP">SP</option>
                            <option value="SE">SE</option>
                            <option value="TO">TO</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">🎁 Registrar Doação</button>
        </form>
    </div>
</div>

<!-- === BOTÃO VOLTAR AO TOPO === -->
<button id="scrollToTop" class="scroll-to-top" title="Voltar ao topo">
    ⬆
</button>

<script>
// Scroll suave e lento para o topo
document.getElementById('scrollToTop').addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Mostrar/esconder botão baseado no scroll
window.addEventListener('scroll', function() {
    const scrollToTopBtn = document.getElementById('scrollToTop');
    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollPosition > 300) {
        scrollToTopBtn.classList.add('show');
    } else {
        scrollToTopBtn.classList.remove('show');
    }
});
</script>

<?php include 'footer.php'; ?>