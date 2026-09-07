<?php define('PAGE_TITLE', 'História do Demandante');
include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="section-padding" style="
    background: linear-gradient(rgba(133, 160, 193, 0.38), rgba(19, 33, 51, 0.75)), url('assets/images/pexels-lauraoliveira-36137408.jpg') center/cover no-repeat;
    color: var(--white);
    padding: 5rem 0;
">
    <div class="container" style="max-width: 800px; text-align: center;">
        <h1 style="font-size: 2.5rem; color: var(--white); margin-bottom: 0.5rem;">
            O Fim do Cardápio de Papel
        </h1>
        <p style="font-size: 1.2rem; font-weight: 400; color: var(--accent-color); margin-bottom: 1.5rem;">
            A Transformação Digital da Lanchonete Minerva
        </p>
        <p
            style="font-size: 1.1rem; font-weight: 300; color: var(--white); text-align: center; line-height: 1.7; opacity: 0.95;">
            A <b>Lanchonete Minerva</b> é um comércio local/familiar que necessitava de uma presença digital para
            modernizar a experiência dos seus clientes. O principal problema enfrentado pelo demandante era a
            dependência constante de cardápios impressos, o que tornava a atualização de preços e itens um processo
            lento e custoso.
        </p>
    </div>
</section>

<!-- Seção do Vídeo -->
<section class="section-padding" style="background-color: var(--light-gray);">
    <div class="container" style="text-align: center;">
        <h2 class="section-title">Vídeo: A Expectativa do Projeto</h2>
        <p style="font-size: 1rem; color: var(--text-color); margin-bottom: 2rem;">
            Assista ao vídeo abaixo e conheça, em poucos minutos, a história e as expectativas do demandante para este
            projeto.
        </p>

        <!-- Container do Vídeo -->
        <div
            style="max-width: 720px; margin: 0 auto; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <video width="100%" controls poster="assets/images/demandante-video-thumb.png">
                <source src="assets/videos/demandante-video.mp4" type="video/mp4">
                Seu navegador não suporta a exibição de vídeos.
            </video>
        </div>

        <!-- Container do Botão -->
        <div style="margin-top: 2.5rem;">
            <a href="lanchonete-minerva.php" class="btn" style="text-decoration: none; display: inline-block;">
                Ver o Case Completo →
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>