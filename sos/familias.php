<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

require_once 'config.php';

$nome_familia = $endereco = $contato = $tipo_doacao = $quantidade_descricao = "";
$success_message = $error_message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome_familia = trim($_POST["nome-familia"]);
    $endereco = trim($_POST["endereco-familia"]);
    $contato = trim($_POST["contato-familia"]);
    $tipo_doacao = trim($_POST["tipo-doacao"]);
    $quantidade_descricao = trim($_POST["quantidade-doacao"]);

    if(empty($nome_familia) || empty($endereco) || empty($contato) || empty($tipo_doacao) || empty($quantidade_descricao)){
        $error_message = "Por favor, preencha todos os campos obrigatórios.";
    } else {
        $sql = "INSERT INTO familias (nome_familia, endereco, contato, tipo_doacao, quantidade_descricao) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $nome_familia, $endereco, $contato, $tipo_doacao, $quantidade_descricao);

        if(mysqli_stmt_execute($stmt)){
            $success_message = "Família cadastrada com sucesso!";
            $nome_familia = $endereco = $contato = $tipo_doacao = $quantidade_descricao = "";
        } else {
            $error_message = "Erro ao cadastrar a família.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}

$page_title = "Cadastro de Famílias";
include 'header.php';
?>

<style>
    .familias-container {
        max-width: 700px;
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
    .btn-back {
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
        border: 1px solid rgba(102, 126, 234, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        
        /* Animação */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateX(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        border-color: transparent;
    }

    /* --- HERO SECTION --- */
    .familias-hero {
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
        animation-delay: 0.1s;
    }

    .familias-hero::before {
        content: '👨‍👩‍👧‍👦';
        position: absolute;
        font-size: 150px;
        opacity: 0.1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .familias-hero h1 {
        margin: 0 0 10px 0;
        font-size: 36px;
        font-weight: 700;
        position: relative;
        z-index: 1;
        color: #ffffffff;
    }

    .familias-hero p {
        margin: 0;
        font-size: 16px;
        opacity: 0.95;
        position: relative;
        z-index: 1;
    }

    /* --- FORMULÁRIO (CARD) --- */
    .card-form {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
        
        /* Animação com Delay */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.3s;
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
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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

    .card-form::before {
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

    .required-badge {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f7fafc;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background-color: #fff;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 120px;
        line-height: 1.6;
    }

    .form-group select {
        cursor: pointer;
    }

    .btn-submit {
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

    .btn-submit:hover::before {
        width: 400px;
        height: 400px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .info-box {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        border-left: 4px solid #667eea;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        font-size: 14px;
        color: #4a5568;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .familias-container {
            padding: 15px;
            margin: 30px auto;
        }

        .familias-hero {
            padding: 40px 25px;
        }

        .familias-hero h1 {
            font-size: 28px;
        }

        .card-form {
            padding: 30px 25px;
        }
    }
</style>

<div class="familias-container">
    <a href="dashboard.php" class="btn-back">
        &larr; Voltar ao Dashboard
    </a>

    <div class="familias-hero">
        <h1>👨‍👩‍👧‍👦 Cadastro de Famílias</h1>
        <p>Registre famílias que precisam de ajuda</p>
    </div>

    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= $success_message ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert alert-error">
            <span>✕</span>
            <span><?= $error_message ?></span>
        </div>
    <?php endif; ?>

    <div class="card-form">
        <div class="info-box">
            💡 <strong>Atenção:</strong> Todos os campos são obrigatórios. Preencha com cuidado as informações da família que necessita de ajuda.
        </div>

        <form method="post">
            <div class="form-group">
                <label for="nome-familia">
                    Nome da Família
                    <span class="required-badge">Obrigatório</span>
                </label>
                <input 
                    type="text" 
                    id="nome-familia" 
                    name="nome-familia" 
                    value="<?= htmlspecialchars($nome_familia) ?>" 
                    placeholder="Ex: Família Silva"
                    required
                >
            </div>

            <div class="form-group">
                <label for="endereco-familia">
                    Endereço Completo
                    <span class="required-badge">Obrigatório</span>
                </label>
                <input 
                    type="text" 
                    id="endereco-familia" 
                    name="endereco-familia" 
                    value="<?= htmlspecialchars($endereco) ?>" 
                    placeholder="Rua, número, bairro, cidade"
                    required
                >
            </div>

            <div class="form-group">
                <label for="contato-familia">
                    Contato (Telefone ou Email)
                    <span class="required-badge">Obrigatório</span>
                </label>
                <input 
                    type="text" 
                    id="contato-familia" 
                    name="contato-familia" 
                    value="<?= htmlspecialchars($contato) ?>" 
                    placeholder="(00) 00000-0000 ou email@exemplo.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tipo-doacao">
                    Tipo de Doação Necessária
                    <span class="required-badge">Obrigatório</span>
                </label>
                <select id="tipo-doacao" name="tipo-doacao" required>
                    <option value="">Selecione o tipo de necessidade</option>
                    <option value="alimentos" <?= $tipo_doacao == 'alimentos' ? 'selected' : '' ?>>🥫 Alimentos</option>
                    <option value="roupas" <?= $tipo_doacao == 'roupas' ? 'selected' : '' ?>>👕 Roupas</option>
                    <option value="higiene" <?= $tipo_doacao == 'higiene' ? 'selected' : '' ?>>🧴 Produtos de Higiene</option>
                    <option value="moveis" <?= $tipo_doacao == 'moveis' ? 'selected' : '' ?>>🪑 Móveis</option>
                    <option value="eletrodomesticos" <?= $tipo_doacao == 'eletrodomesticos' ? 'selected' : '' ?>>🔌 Eletrodomésticos</option>
                    <option value="outros" <?= $tipo_doacao == 'outros' ? 'selected' : '' ?>>📦 Outros</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quantidade-doacao">
                    Quantidade/Descrição da Necessidade
                    <span class="required-badge">Obrigatório</span>
                </label>
                <textarea 
                    id="quantidade-doacao" 
                    name="quantidade-doacao" 
                    placeholder="Descreva detalhadamente o que a família precisa, incluindo quantidades e especificações..."
                    required
                ><?= htmlspecialchars($quantidade_descricao) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">
                ✓ Cadastrar Família
            </button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>