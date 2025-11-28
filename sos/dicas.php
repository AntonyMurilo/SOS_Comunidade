<?php
$page_title = "SOS Comunidade - Dicas e Informações";
include 'header.php';
?>

<style>
    .dicas-container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 20px;
    }

    /* --- ANIMAÇÃO (NOVO) --- */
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
        border: 1px solid rgba(102, 126, 234, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        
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
    .dicas-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 40px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 40px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        
        /* Animação */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.1s;
    }

    .dicas-hero h2 {
        margin: 0 0 15px 0;
        font-size: 42px;
        font-weight: 700;
        color: #ffffffff; 
    }

    .dicas-hero p {
        margin: 0;
        font-size: 18px;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto;
    }

    .dicas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    /* --- CARDS DE DICA --- */
    .dica-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
        position: relative;
        overflow: hidden;
        
        /* Animação Base */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
    }

    /* Delays em Cascata para os Cards */
    .dica-card:nth-child(1) { animation-delay: 0.2s; }
    .dica-card:nth-child(2) { animation-delay: 0.3s; }
    .dica-card:nth-child(3) { animation-delay: 0.4s; }
    .dica-card:nth-child(4) { animation-delay: 0.5s; }
    .dica-card:nth-child(5) { animation-delay: 0.6s; }
    .dica-card:nth-child(6) { animation-delay: 0.7s; }

    .dica-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .dica-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .dica-card:hover::before {
        opacity: 1;
    }

    .dica-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
        position: relative;
        z-index: 1;
    }

    .dica-content {
        position: relative;
        z-index: 1;
    }

    .dica-content h3 {
        margin: 0 0 12px 0;
        font-size: 20px;
        color: #2d3748;
        font-weight: 600;
    }

    .dica-content p {
        margin: 0;
        color: #4a5568;
        line-height: 1.6;
        font-size: 15px;
    }

    /* --- INFO BANNER --- */
    .info-banner {
        background: #f7fafc;
        border: 2px dashed #cbd5e0;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        margin-top: 40px;
        
        /* Animação (aparece por último) */
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.9s;
    }

    .info-banner h3 {
        margin: 0 0 10px 0;
        color: #2d3748;
        font-size: 24px;
    }

    .info-banner p {
        margin: 0;
        color: #4a5568;
        font-size: 16px;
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

    @media (max-width: 768px) {
        .dicas-container {
            padding: 15px;
            margin: 30px auto;
        }

        .dicas-hero {
            padding: 40px 25px;
        }

        .dicas-hero h2 {
            font-size: 32px;
        }

        .dicas-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .dica-card {
            padding: 25px;
        }

        .scroll-to-top {
            bottom: 20px;
            right: 20px;
            width: 55px;
            height: 55px;
            font-size: 1.3rem;
        }
    }
</style>

<div class="dicas-container">
    
    <a href="index.php" class="back-to-home">
        &larr; Voltar para o Início
    </a>

    <div class="dicas-hero">
        <h2>💡 Dicas e Informações</h2>
        <p>Orientações importantes para fazer sua doação chegar com segurança e qualidade a quem mais precisa</p>
    </div>

    <div class="dicas-grid">
        <div class="dica-card">
            <div class="dica-icon">🥫</div>
            <div class="dica-content">
                <h3>Alimentos</h3>
                <p>Armazene corretamente para evitar desperdícios. Verifique sempre a validade e mantenha em locais secos e arejados.</p>
            </div>
        </div>

        <div class="dica-card">
            <div class="dica-icon">👕</div>
            <div class="dica-content">
                <h3>Roupas</h3>
                <p>Doe roupas em bom estado, limpas e apropriadas para a estação. Peças bem conservadas fazem toda a diferença.</p>
            </div>
        </div>

        <div class="dica-card">
            <div class="dica-icon">🧴</div>
            <div class="dica-content">
                <h3>Higiene</h3>
                <p>Produtos de higiene devem estar lacrados e dentro do prazo de validade. Segurança em primeiro lugar!</p>
            </div>
        </div>

        <div class="dica-card">
            <div class="dica-icon">📞</div>
            <div class="dica-content">
                <h3>Comunicação</h3>
                <p>Entre em contato com as famílias para entender suas necessidades específicas e tornar sua ajuda mais efetiva.</p>
            </div>
        </div>

        <div class="dica-card">
            <div class="dica-icon">🤝</div>
            <div class="dica-content">
                <h3>Transparência</h3>
                <p>Seja transparente e seguro na entrega das doações. Combine horários e locais adequados para ambos.</p>
            </div>
        </div>

        <div class="dica-card">
            <div class="dica-icon">❤️</div>
            <div class="dica-content">
                <h3>Empatia</h3>
                <p>Trate cada família com respeito e dignidade. Sua generosidade pode transformar vidas de forma positiva.</p>
            </div>
        </div>
    </div>

    <div class="info-banner">
        <h3>🌟 Lembre-se</h3>
        <p>Cada contribuição, por menor que seja, faz uma diferença real na vida de quem precisa. Obrigado por ser parte dessa corrente do bem!</p>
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