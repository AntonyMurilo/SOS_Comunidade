<?php
// Garante a conexão com o banco de dados
require_once 'config.php';

$page_title = "SOS Comunidade - Início";
include 'header.php';

// --- LÓGICA PARA BUSCAR OS DADOS REAIS ---

// 1. Contar Famílias Cadastradas
$total_familias = 0;
if (isset($link)) {
    $sql_fam = "SELECT COUNT(*) as total FROM familias";
    $result_fam = mysqli_query($link, $sql_fam);
    if ($result_fam) {
        $row_fam = mysqli_fetch_assoc($result_fam);
        $total_familias = $row_fam['total'];
    }
}

// 2. Contar Doações Realizadas
$total_doacoes = 0;
if (isset($link)) {
    $sql_doa = "SELECT COUNT(*) as total FROM doacoes";
    $result_doa = mysqli_query($link, $sql_doa);
    if ($result_doa) {
        $row_doa = mysqli_fetch_assoc($result_doa);
        $total_doacoes = $row_doa['total'];
    }
}
?>

<style>
/* ... (Seu CSS original mantido intacto para preservar o design) ... */
.home-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

.hero-section {
    text-align: center;
    background: white;
    padding: 5rem 3rem;
    border-radius: 28px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
    backdrop-filter: blur(15px);
    margin-bottom: 4rem;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
}

.hero-section h1 {
    font-size: clamp(3rem, 6vw, 4.5rem);
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0 0 1.5rem 0;
    letter-spacing: -2px;
    position: relative;
}

.hero-section h1::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
    border-radius: 2px;
}

.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2.5rem;
    margin-top: 2rem;
}

.content-card {
    background: white;
    padding: 3rem;
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255,255,255,0.3);
    position: relative;
    overflow: hidden;
}

.content-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.content-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.2);
}

.content-card:hover::before {
    transform: scaleX(1);
}

.content-icon {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2rem;
    font-size: 2rem;
    font-weight: 700;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.content-1 .content-icon { 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transform: rotate(-5deg);
}

.content-2 .content-icon { 
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    transform: rotate(3deg);
}

.content-3 .content-icon { 
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    transform: rotate(-3deg);
}

.content-card h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 1.5rem 0;
    line-height: 1.4;
}

.content-card p {
    color: #475569;
    line-height: 1.8;
    font-size: 1.1rem;
    margin: 0;
}

.cta-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    margin-top: 4rem;
    flex-wrap: wrap;
}

.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.25rem 2.5rem;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    position: relative;
    overflow: hidden;
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 25px 50px rgba(102, 126, 234, 0.6);
}

.cta-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.cta-button:hover::before {
    left: 100%;
}

.stats-bar {
    display: flex;
    gap: 2rem;
    margin-top: 4rem;
    justify-content: center;
    flex-wrap: wrap;
}

.stat-item {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(15px);
    padding: 1.5rem 2.5rem;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    color: #374151;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-item:hover {
    transform: scale(1.05);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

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

/* Responsivo */
@media (max-width: 768px) {
    .home-container {
        padding: 1.5rem 1rem;
    }
    
    .hero-section {
        padding: 3.5rem 2rem;
        margin-bottom: 3rem;
    }
    
    .content-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .content-card {
        padding: 2.5rem 2rem;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .stats-bar {
        gap: 1rem;
    }
    
    .stat-item {
        padding: 1.25rem 2rem;
    }

    .scroll-to-top {
        bottom: 20px;
        right: 20px;
        width: 55px;
        height: 55px;
        font-size: 1.3rem;
    }
}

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

.hero-section {
    animation: fadeInUp 1s ease forwards;
}

.content-card {
    animation: fadeInUp 0.8s ease forwards;
}

.content-card:nth-child(1) { animation-delay: 0.2s; }
.content-card:nth-child(2) { animation-delay: 0.4s; }
.content-card:nth-child(3) { animation-delay: 0.6s; }
</style>

<div class="home-container">
    <!-- Hero Section -->
    <div class="hero-section">
        <h1>SOS Comunidade</h1>
        <div style="max-width: 700px; margin: 0 auto;">
            <p style="font-size: 1.4rem; color: #64748b; line-height: 1.6; margin-bottom: 3rem;">
                A internet unindo corações para transformar vidas
            </p>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="content-grid">
        <div class="content-card content-1">
            <div class="content-icon">🌐</div>
            <h2>Tecnologia com Propósito</h2>
            <p>
                Em um mundo cada vez mais conectado, a internet se tornou uma poderosa ferramenta para unir pessoas
                e transformar realidades. O <strong>SOS Comunidade</strong> nasce com esse propósito.
            </p>
        </div>

        <div class="content-card content-2">
            <div class="content-icon">🤝</div>
            <h2>Ponte Solidária</h2>
            <p>
                Muitas famílias enfrentam dificuldades para ter acesso a produtos básicos, e muitas pessoas têm o
                desejo de fazer o bem, mas não sabem por onde começar. Nós criamos essa conexão essencial.
            </p>
        </div>

        <div class="content-card content-3">
            <div class="content-icon">✨</div>
            <h2>Impacto Real</h2>
            <p>
                Com apenas alguns cliques, é possível fazer a diferença — seja doando alimentos, roupas, produtos de
                higiene ou outros itens essenciais. A tecnologia multiplica gestos de amor e empatia.
            </p>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="cta-buttons">
        <a href="dicas.php" class="cta-button">
            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
            </svg>
            Dicas e Informações
        </a>
        <a href="doacoes.php" class="cta-button">
            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            Quero Doar
        </a>
    </div>

    <!-- Stats Conectados ao Banco de Dados -->
    <div class="stats-bar">
        <div class="stat-item">
            <!-- Exibe o total de famílias do banco -->
            <div class="stat-number">+<?php echo $total_familias; ?></div>
            <div>Famílias Conectadas</div>
        </div>
        <div class="stat-item">
            <!-- Exibe o total de doações do banco -->
            <div class="stat-number"><?php echo $total_doacoes; ?>+</div>
            <div>Doações Realizadas</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">24h</div>
            <div>Resposta Garantida</div>
        </div>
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