<?php define('PAGE_TITLE', 'Home');
include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <img src="assets/images/logo_pace_2.png" alt="Logo da Pace - O motor tecnológico de startups visionárias"
            style="height: 200px; width: auto; margin: 0 auto; display: block;">
    </div>
</section>

<!-- Destaques Section (Fundo Claro + Cards Brancos) -->
<section id="destaques" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title">Destaques</h2>
        <div class="card-grid destaques-grid">

            <!-- Destaque 1 -->
            <div class="card white-card">
                <span class="tag tag-soft" style="margin-bottom: 12px; width: fit-content;">💡 Conceito Fundamental</span>
                <h3>O que é um demandante?</h3>
                <p>No ciclo de vida de um sistema, o demandante é a pessoa, área ou cliente que traz a necessidade de
                    negócio.</p>
                <a href="demandante.php" style="color: var(--primary-color); margin-top: auto; font-weight: 600;">Ler
                    mais →</a>
            </div>

            <div class="card white-card">
                <!-- Tag indicando o status -->
                <span class="tag tag-soft" style="margin-bottom: 10px; width: fit-content;">🚀 Projeto Atual</span>

                <!-- Título limpo -->
                <h3>Lanchonete Minerva</h3>

                <p>Cardápio digital interativo e presença online desenvolvida para valorizar o comércio local.</p>
                <a href="lanchonete-minerva.php"
                    style="color: var(--primary-color); margin-top: auto; font-weight: 600;">Acompanhar o Case →</a>
            </div>

            <div class="card white-card">
                <span class="tag tag-soft" style="margin-bottom: 10px; width: fit-content;">📋 Diário do Projeto</span>
                <h3>Desenvolvimento do Projeto</h3>
                <p>Etapas, sprints, atas das reuniões e entregas parciais do cardápio digital da Lanchonete Minerva.</p>
                <a href="desenvolvimento-projeto.php"
                    style="color: var(--primary-color); margin-top: auto; font-weight: 600;">Ver sprints e atas →</a>
            </div>

        </div>
    </div>
</section>

<!-- Sobre Nós Section -->
<section class="section-padding bg-white">
    <div class="container">
        <h2 class="section-title">Sobre Nós</h2>
        <div class="card-grid">
            
            <!-- Card Missão -->
            <div class="card">
                <div class="card-icon">🚀</div>
                <h3>Nossa Missão</h3>
                <p>Desenvolver e lançar MVPs de alto impacto e sistemas escaláveis para impulsionar startups.</p>
                <a href="sobre.php#missao" class="card-button">Ler mais →</a>
            </div>
            
            <!-- Card Visão -->
            <div class="card">
                <div class="card-icon">👁️</div>
                <h3>Nossa Visão</h3>
                <p>Ser o principal parceiro estratégico e tecnológico no ecossistema de inovação e startups.</p>
                <a href="sobre.php#visao" class="card-button">Ler mais →</a>
            </div>
            
            <!-- Card Valores -->
            <div class="card">
                <div class="card-icon">💎</div>
                <h3>Nossos Valores</h3>
                <p>Agilidade, Inovação, Escalabilidade, Transparência total e Qualidade técnica superior.</p>
                <a href="sobre.php#valores" class="card-button">Ler mais →</a>
            </div>

        </div>
    </div>
</section>

<?php include 'contato.php'; ?>

<?php include 'includes/footer.php'; ?>