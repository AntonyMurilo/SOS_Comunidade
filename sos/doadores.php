<?php
require_once 'config.php';
session_start();

$msg_doador = $msg_doacao = "";
$tipo_msg_doador = $tipo_msg_doacao = "";

// Processa cadastro do doador
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["form_doador"])) {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");
    $cidade = trim($_POST["cidade"] ?? "");
    $estado = trim($_POST["estado"] ?? "");

    $sql = "INSERT INTO doadores (nome_completo, email, telefone, endereco, cidade, estado) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $nome, $email, $telefone, $endereco, $cidade, $estado);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['id_doador'] = mysqli_insert_id($link);
        $msg_doador = "Doador cadastrado com sucesso!";
        $tipo_msg_doador = "sucesso";
    } else {
        $msg_doador = "Erro ao cadastrar o doador.";
        $tipo_msg_doador = "erro";
    }
    mysqli_stmt_close($stmt);
}

// Processa registro da doação
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["form_doacao"])) {
    $tipo_doacao = trim($_POST["tipo_doacao"] ?? "");
    $id_doador = $_SESSION['id_doador'] ?? null;

    if ($tipo_doacao) {
        $sql = "INSERT INTO doacoes (tipo_doacao, id_doador) VALUES (?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "si", $tipo_doacao, $id_doador);

        if (mysqli_stmt_execute($stmt)) {
            $msg_doacao = "Doação registrada com sucesso!";
            $tipo_msg_doacao = "sucesso";
        } else {
            $msg_doacao = "Erro ao registrar a doação.";
            $tipo_msg_doacao = "erro";
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg_doacao = "Selecione o tipo de doação.";
        $tipo_msg_doacao = "erro";
    }
}

// Consulta necessidades das famílias
$necessidades = [];
$result = mysqli_query($link, "SELECT nome_familia, tipo_doacao, quantidade_descricao FROM familias ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $necessidades[] = $row;
}
mysqli_close($link);

$page_title = "Doadores e Doações";
include 'header.php';
?>

<style>
    .container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .page-header h1 {
        font-size: 2.2rem;
        color: #2d3748;
        margin-bottom: 10px;
    }

    .page-header p {
        color: #718096;
        font-size: 1.1rem;
    }

    .alerta {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alerta-sucesso {
        background-color: #f0fff4;
        border: 1px solid #9ae6b4;
        color: #276749;
    }

    .alerta-erro {
        background-color: #fff5f5;
        border: 1px solid #feb2b2;
        color: #c53030;
    }

    .grid-principal {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 25px;
    }

    @media (max-width: 992px) {
        .grid-principal {
            grid-template-columns: 1fr;
        }
    }

    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .card-header .icone {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    .icone-doador {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .icone-doacao {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .icone-necessidade {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .card-header h3 {
        font-size: 1.1rem;
        color: #2d3748;
        margin: 0;
    }

    .card-header span {
        font-size: 0.85rem;
        color: #718096;
    }

    .form-grupo {
        margin-bottom: 18px;
    }

    .form-grupo label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 6px;
    }

    .form-grupo input,
    .form-grupo select {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background-color: #f7fafc;
    }

    .form-grupo input:focus,
    .form-grupo select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background-color: #fff;
    }

    .form-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 12px;
    }

    .btn {
        width: 100%;
        padding: 13px;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-top: 8px;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-doador {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-doador:hover {
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .btn-doacao {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .btn-doacao:hover {
        box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
    }

    .necessidades-lista {
        list-style: none;
        padding: 0;
        margin: 0;
        max-height: 450px;
        overflow-y: auto;
    }

    .necessidade-item {
        padding: 14px;
        background: #f7fafc;
        border-radius: 8px;
        margin-bottom: 10px;
        border-left: 4px solid #4facfe;
    }

    .necessidade-familia {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 4px;
    }

    .necessidade-desc {
        font-size: 0.88rem;
        color: #718096;
    }

    .necessidade-tipo {
        display: inline-block;
        background: #edf2f7;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: #4a5568;
        margin-top: 8px;
    }

    .vazio {
        text-align: center;
        padding: 40px 20px;
        color: #a0aec0;
    }

    .vazio-icone {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .opcional {
        font-size: 0.75rem;
        color: #a0aec0;
        font-weight: normal;
        margin-left: 5px;
    }
</style>

<div class="container">
    <div class="page-header">
        <h1>Central de Doações</h1>
        <p>Ajude famílias necessitadas com sua contribuição</p>
    </div>

    <div class="grid-principal">
        <!-- Card Cadastro Doador -->
        <div class="card">
            <div class="card-header">
                <div class="icone icone-doador">👤</div>
                <div>
                    <h3>Dados do Doador</h3>
                    <span>Opcional</span>
                </div>
            </div>

            <?php if ($msg_doador): ?>
                <div class="alerta <?= $tipo_msg_doador == 'sucesso' ? 'alerta-sucesso' : 'alerta-erro' ?>">
                    <?= $tipo_msg_doador == 'sucesso' ? '✓' : '✕' ?> <?= $msg_doador ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="form_doador" value="1">

                <div class="form-grupo">
                    <label for="nome">Nome Completo <span class="opcional">(opcional)</span></label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome completo">
                </div>

                <div class="form-grupo">
                    <label for="email">Email <span class="opcional">(opcional)</span></label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com">
                </div>

                <div class="form-grupo">
                    <label for="telefone">Telefone <span class="opcional">(opcional)</span></label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                </div>

                <div class="form-grupo">
                    <label for="endereco">Endereço <span class="opcional">(opcional)</span></label>
                    <input type="text" id="endereco" name="endereco" placeholder="Rua, número, bairro">
                </div>

                <div class="form-row">
                    <div class="form-grupo">
                        <label for="cidade">Cidade <span class="opcional">(opcional)</span></label>
                        <input type="text" id="cidade" name="cidade" placeholder="Sua cidade">
                    </div>
                    <div class="form-grupo">
                        <label for="estado">UF</label>
                        <select id="estado" name="estado">
                            <option value="">--</option>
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

                <button type="submit" class="btn btn-doador">Salvar Dados</button>
            </form>
        </div>

        <!-- Card Formulário Doação -->
        <div class="card">
            <div class="card-header">
                <div class="icone icone-doacao">🎁</div>
                <div>
                    <h3>Registrar Doação</h3>
                    <span>O que você deseja doar?</span>
                </div>
            </div>

            <?php if ($msg_doacao): ?>
                <div class="alerta <?= $tipo_msg_doacao == 'sucesso' ? 'alerta-sucesso' : 'alerta-erro' ?>">
                    <?= $tipo_msg_doacao == 'sucesso' ? '✓' : '✕' ?> <?= $msg_doacao ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="form_doacao" value="1">

                <div class="form-grupo">
                    <label for="tipo_doacao">Tipo de Doação</label>
                    <select id="tipo_doacao" name="tipo_doacao" required>
                        <option value="">Selecione o tipo</option>
                        <option value="alimentos">Alimentos</option>
                        <option value="roupas">Roupas</option>
                        <option value="higiene">Produtos de Higiene</option>
                        <option value="moveis">Móveis</option>
                        <option value="eletrodomesticos">Eletrodomésticos</option>
                        <option value="dinheiro">Dinheiro</option>
                        <option value="outros">Outros</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-doacao">Registrar Doação</button>
            </form>
        </div>

        <!-- Card Necessidades -->
        <div class="card">
            <div class="card-header">
                <div class="icone icone-necessidade">📋</div>
                <div>
                    <h3>Necessidades</h3>
                    <span>O que as famílias precisam</span>
                </div>
            </div>

            <?php if ($necessidades): ?>
                <ul class="necessidades-lista">
                    <?php foreach ($necessidades as $n): ?>
                        <li class="necessidade-item">
                            <div class="necessidade-familia"><?= htmlspecialchars($n['nome_familia']) ?></div>
                            <div class="necessidade-desc"><?= htmlspecialchars($n['quantidade_descricao']) ?></div>
                            <span class="necessidade-tipo"><?= htmlspecialchars(ucfirst($n['tipo_doacao'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="vazio">
                    <div class="vazio-icone">📦</div>
                    <p>Nenhuma necessidade cadastrada</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>