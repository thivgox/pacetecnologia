<?php
define('PAGE_TITLE', 'Desenvolvimento do Projeto');
require_once 'includes/projeto-minerva.php';

$hoje = proj_hoje();

// Status de cada sprint e números gerais do projeto
$total_tarefas = 0;
$tarefas_entregues = 0;
$sprints_concluidas = 0;
$sprint_atual = null;

foreach ($sprints as $n => $s) {
    $sprints[$n]['status'] = proj_status_sprint($s, $hoje);
    $total_tarefas += count($s['tarefas']);

    if ($sprints[$n]['status'] === 'concluida') {
        $tarefas_entregues += count($s['tarefas']);
        $sprints_concluidas++;
    } elseif ($sprint_atual === null) {
        $sprint_atual = $n;
    }
}

$projeto_concluido = $sprint_atual === null;
$sprint_aberta = $projeto_concluido ? array_key_last($sprints) : $sprint_atual; // aba exibida ao abrir a página
$percentual = $total_tarefas ? (int) round($tarefas_entregues / $total_tarefas * 100) : 0;
$ultima_ata = array_key_last($reunioes);

$etapas = proj_etapas($sprints, $reunioes, $hoje);

// Próximo marco: primeira etapa a partir de hoje
$proximo_marco = null;
foreach ($etapas as $etapa) {
    if ($etapa['data'] >= $hoje && $etapa['tipo'] !== 'reuniao') {
        $proximo_marco = $etapa;
        break;
    }
}

include 'includes/header.php';
?>

<!-- Hero -->
<section class="hero proj-hero">
    <div class="container">
        <span class="tag tag-soft proj-hero-tag">
            <?= $projeto_concluido ? '✅ Projeto Concluído' : '🚀 Projeto em Andamento' ?>
        </span>
        <h1>Desenvolvimento do Projeto</h1>
        <p class="proj-hero-sub">
            Lanchonete Minerva: acompanhe as etapas, as sprints, as atas das reuniões e as entregas parciais do cardápio digital.
        </p>

        <ul class="proj-hero-stats">
            <li><strong><?= count($sprints) ?></strong><span>sprints</span></li>
            <li><strong><?= $total_tarefas ?></strong><span>tarefas planejadas</span></li>
            <li><strong><?= count($reunioes) ?></strong><span>atas registradas</span></li>
            <li><strong><?= count($equipe) ?></strong><span>integrantes</span></li>
        </ul>

        <nav class="proj-subnav" aria-label="Seções da página">
            <a href="#visao-geral">Visão geral</a>
            <a href="#etapas">Etapas</a>
            <a href="#sprints">Sprints</a>
            <a href="#entregas">Entregas parciais</a>
            <a href="#atas">Atas</a>
        </nav>
    </div>
</section>

<!-- Visão Geral -->
<section id="visao-geral" class="section-padding bg-light proj-section">
    <div class="container">
        <h2 class="section-title">Visão Geral</h2>

        <blockquote class="quote-card">
            "O principal problema enfrentado pelo demandante era a dependência constante de cardápios impressos,
            o que tornava a atualização de preços e itens um processo lento e custoso."
            <a href="demandante-historia.php" class="proj-quote-link">Conheça a história do demandante →</a>
        </blockquote>

        <div class="proj-overview">
            <article class="proj-box">
                <h3 class="proj-box-title">📁 Dados do Projeto</h3>
                <dl class="proj-dl">
                    <div><dt>Projeto</dt><dd><?= proj_e($projeto['nome']) ?></dd></div>
                    <div><dt>Cliente</dt><dd><?= proj_e($projeto['cliente']) ?></dd></div>
                    <div><dt>Product Owner</dt><dd><?= proj_e($equipe[$projeto['product_owner']]['nome']) ?></dd></div>
                    <div><dt>Scrum Master</dt><dd><?= proj_e($equipe[$projeto['scrum_master']]['nome']) ?></dd></div>
                    <div><dt>Período</dt><dd><?= proj_e(proj_periodo($projeto['inicio'], $projeto['fim'])) ?></dd></div>
                    <div><dt>Metodologia</dt><dd><?= proj_e($projeto['metodologia']) ?></dd></div>
                </dl>
            </article>

            <article class="proj-box">
                <h3 class="proj-box-title">📊 Andamento</h3>

                <div class="proj-progress-label">
                    <span>Tarefas entregues</span>
                    <strong><?= $tarefas_entregues ?> de <?= $total_tarefas ?> (<?= $percentual ?>%)</strong>
                </div>
                <div class="proj-progress" role="progressbar" aria-label="Tarefas entregues"
                    aria-valuemin="0" aria-valuemax="<?= $total_tarefas ?>" aria-valuenow="<?= $tarefas_entregues ?>">
                    <span style="width: <?= $percentual ?>%;"></span>
                </div>

                <ul class="proj-sprint-list">
                    <?php foreach ($sprints as $n => $s): ?>
                        <li>
                            <a href="#sprint-<?= $n ?>" class="proj-link">Sprint <?= $n ?></a>
                            <span class="proj-sprint-list-period"><?= proj_e(proj_periodo($s['inicio'], $s['fim'])) ?></span>
                            <span class="tag tag-status tag-status--<?= $s['status'] ?>"><?= proj_rotulo_sprint($s['status']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="proj-next">
                    <?php if ($proximo_marco): ?>
                        <?php $dias = proj_dias_ate($hoje, $proximo_marco['data']); ?>
                        ⏭️ Próximo marco: <strong><?= proj_e($proximo_marco['titulo']) ?></strong>
                        em <?= proj_e(proj_data($proximo_marco['data'])) ?>
                        (<?= $dias === 0 ? 'hoje' : ($dias === 1 ? 'falta 1 dia' : 'faltam ' . $dias . ' dias') ?>)
                    <?php else: ?>
                        ✅ Todas as sprints planejadas foram revisadas e concluídas.
                    <?php endif; ?>
                </p>
            </article>
        </div>

        <h3 class="proj-subtitle">Time do Projeto</h3>
        <ul class="proj-team">
            <?php foreach ($equipe as $membro): ?>
                <li class="proj-member">
                    <img src="<?= proj_e($membro['foto']) ?>" alt="Foto de <?= proj_e($membro['nome']) ?>" loading="lazy">
                    <div>
                        <span class="proj-member-name"><?= proj_e($membro['nome']) ?></span>
                        <span class="tag <?= $membro['papel'] === 'Product Owner' || $membro['papel'] === 'Scrum Master' ? 'tag-hard' : 'tag-soft' ?>">
                            <?= proj_e($membro['papel']) ?>
                        </span>
                        <span class="proj-member-front">
                            <span class="proj-code"><?= proj_e($membro['cod']) ?></span> <?= proj_e($membro['frente']) ?>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="proj-center-link"><a href="equipe.php" class="proj-link">Conheça a equipe completa da Pace →</a></p>
    </div>
</section>

<!-- Etapas do Projeto -->
<section id="etapas" class="section-padding bg-white proj-section">
    <div class="container">
        <h2 class="section-title">Etapas do Projeto</h2>
        <p class="proj-lead">
            Linha do tempo do projeto: as sprints e as reuniões de planejamento e revisão, do início até a próxima entrega.
        </p>

        <ol class="proj-timeline">
            <?php foreach ($etapas as $etapa): ?>
                <li class="proj-timeline-item proj-timeline-item--<?= $etapa['tipo'] ?>">
                    <div class="proj-timeline-card">
                        <span class="proj-timeline-date"><?= proj_e($etapa['quando']) ?></span>
                        <h3><?= $etapa['icone'] ?> <?= proj_e($etapa['titulo']) ?></h3>
                        <p><?= proj_e($etapa['texto']) ?></p>
                        <div class="proj-timeline-meta">
                            <?php if ($etapa['status']): ?>
                                <span class="tag tag-status tag-status--<?= $etapa['status'] ?>"><?= proj_rotulo_sprint($etapa['status']) ?></span>
                            <?php endif; ?>
                            <?php if ($etapa['tag']): ?>
                                <span class="tag tag-soft"><?= proj_e($etapa['tag']) ?></span>
                            <?php endif; ?>
                            <?php if ($etapa['link']): ?>
                                <a href="<?= proj_e($etapa['link']) ?>" class="proj-link"><?= proj_e($etapa['link_texto']) ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- Sprints -->
<section id="sprints" class="section-padding bg-light proj-section">
    <div class="container">
        <h2 class="section-title">Sprints</h2>
        <p class="proj-lead">
            Cada sprint tem seis tarefas, uma por integrante. O código da tarefa (cod_tar) acompanha o mesmo
            responsável em todas as sprints.
        </p>

        <div class="proj-tabs" data-tabs>
            <div class="proj-tablist" role="tablist" aria-label="Sprints do projeto">
                <?php foreach ($sprints as $n => $s): ?>
                    <button type="button" class="proj-tab" role="tab" id="tab-sprint-<?= $n ?>"
                        aria-controls="sprint-<?= $n ?>"
                        aria-selected="<?= $n === $sprint_aberta ? 'true' : 'false' ?>"
                        tabindex="<?= $n === $sprint_aberta ? '0' : '-1' ?>">
                        <span class="proj-tab-title">Sprint <?= $n ?></span>
                        <span class="proj-tab-info"><?= proj_e(proj_data($s['inicio'], false) . ' a ' . proj_data($s['fim'], false)) ?> · <?= proj_rotulo_sprint($s['status'], false) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($sprints as $n => $s): ?>
                <div class="proj-panel" role="tabpanel" id="sprint-<?= $n ?>" aria-labelledby="tab-sprint-<?= $n ?>" tabindex="0">
                    <div class="proj-panel-head">
                        <div>
                            <span class="proj-eyebrow">Sprint Backlog #<?= $n ?></span>
                            <h3><?= proj_e($s['tema']) ?></h3>
                        </div>
                        <div class="proj-badges">
                            <span class="tag tag-hard">📅 <?= proj_e(proj_periodo($s['inicio'], $s['fim'])) ?></span>
                            <span class="tag tag-status tag-status--<?= $s['status'] ?>"><?= proj_rotulo_sprint($s['status']) ?></span>
                        </div>
                    </div>

                    <p class="proj-panel-goal"><strong>🎯 Objetivo:</strong> <?= proj_e($s['objetivo']) ?></p>

                    <ul class="proj-panel-links">
                        <li>📝 Planejada na <a href="#ata-<?= $s['planejamento'] ?>">reunião de <?= proj_e(proj_data($reunioes[$s['planejamento']]['data'])) ?></a></li>
                        <?php if ($s['revisao']): ?>
                            <li>✅ Revisada na <a href="#ata-<?= $s['revisao'] ?>">reunião de <?= proj_e(proj_data($reunioes[$s['revisao']]['data'])) ?></a></li>
                        <?php else: ?>
                            <li>⏳ Revisão prevista para o encerramento, em <?= proj_e(proj_data($s['fim'])) ?></li>
                        <?php endif; ?>
                        <li>📄 <a href="<?= proj_e($s['pdf']) ?>" target="_blank" rel="noopener noreferrer">Backlog original (PDF)</a></li>
                    </ul>

                    <table class="proj-table proj-table--backlog">
                        <caption class="proj-sr-only">Tarefas do Sprint Backlog #<?= $n ?></caption>
                        <thead>
                            <tr>
                                <th scope="col">cod_tar</th>
                                <th scope="col">Tarefa</th>
                                <th scope="col">Responsável</th>
                                <th scope="col">Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($s['tarefas'] as $tarefa): $resp = $equipe[$tarefa['resp']]; ?>
                                <tr>
                                    <td data-label="Código"><span class="proj-code"><?= proj_e($tarefa['cod']) ?></span></td>
                                    <td data-label="Tarefa">
                                        <span class="proj-task-title"><?= proj_e($tarefa['titulo']) ?></span>
                                        <?php if (!empty($tarefa['itens'])): ?>
                                            <ul class="proj-subtasks">
                                                <?php foreach ($tarefa['itens'] as $item): ?>
                                                    <li><?= proj_e($item) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Responsável">
                                        <span class="proj-person">
                                            <img src="<?= proj_e($resp['foto']) ?>" alt="" class="proj-avatar" loading="lazy">
                                            <?= proj_e($resp['nome']) ?>
                                        </span>
                                    </td>
                                    <td data-label="Situação">
                                        <span class="tag tag-status tag-status--<?= $s['status'] ?>"><?= proj_rotulo_tarefa($s['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Entregas Parciais -->
<section id="entregas" class="section-padding bg-white proj-section">
    <div class="container">
        <h2 class="section-title">Entregas Parciais</h2>
        <p class="proj-lead">
            O que o site da Lanchonete Minerva ganhou ao fim de cada sprint, conforme as atividades declaradas nas
            reuniões de revisão.
        </p>

        <div class="proj-increments">
            <?php foreach ($sprints as $n => $s): $entrega = $entregas[$n]; $entregue = $s['status'] === 'concluida'; ?>
                <article class="card white-card proj-increment proj-increment--<?= $s['status'] ?>">
                    <div class="proj-increment-head">
                        <span class="tag tag-hard">Sprint <?= $n ?></span>
                        <span class="tag tag-status tag-status--<?= $s['status'] ?>"><?= proj_rotulo_sprint($s['status']) ?></span>
                    </div>
                    <h3><?= proj_e($entrega['titulo']) ?></h3>
                    <p class="proj-increment-period"><?= proj_e(proj_periodo($s['inicio'], $s['fim'])) ?></p>

                    <?php if (!$entregue): ?>
                        <p class="proj-increment-note">Resultado esperado ao fim da sprint:</p>
                    <?php endif; ?>
                    <ul class="proj-checklist<?= $entregue ? '' : ' proj-checklist--pendente' ?>">
                        <?php foreach ($entrega['itens'] as $item): ?>
                            <li><?= proj_e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="proj-increment-foot">
                        <?php if ($entregue): ?>
                            ✅ Entrega declarada na revisão de <?= proj_e(proj_data($reunioes[$s['revisao']]['data'], false)) ?> ·
                            <a href="#ata-<?= $s['revisao'] ?>" class="proj-link">Ver ata →</a>
                        <?php else: ?>
                            ⏳ Revisão prevista para <?= proj_e(proj_data($s['fim'], false)) ?> ·
                            <a href="#sprint-<?= $n ?>" class="proj-link">Ver tarefas →</a>
                        <?php endif; ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Registros e Atas das Reuniões -->
<section id="atas" class="section-padding bg-light proj-section">
    <div class="container">
        <h2 class="section-title">Registros e Atas das Reuniões</h2>
        <p class="proj-lead">
            Atas das reuniões de planejamento e revisão, da mais recente para a mais antiga, com o documento original
            em PDF.
        </p>

        <div class="proj-atas">
            <?php foreach (array_reverse($reunioes, true) as $n => $ata): ?>
                <details class="proj-ata" id="ata-<?= $n ?>" <?= $n === $ultima_ata ? 'open' : '' ?>>
                    <summary>
                        <span class="proj-ata-date" aria-hidden="true">
                            <strong><?= substr($ata['data'], 8, 2) ?></strong>
                            <span><?= proj_mes_abreviado($ata['data']) ?></span>
                            <small><?= substr($ata['data'], 0, 4) ?></small>
                        </span>
                        <span class="proj-ata-heading">
                            <span class="proj-eyebrow">Ata nº <?= $n ?> · <?= proj_e(proj_data($ata['data'])) ?></span>
                            <span class="proj-ata-title"><?= proj_e($ata['titulo']) ?></span>
                            <span class="proj-ata-tags">
                                <?php foreach ($ata['tipos'] as $tipo): ?>
                                    <span class="tag tag-soft"><?= proj_e($tipo) ?></span>
                                <?php endforeach; ?>
                            </span>
                        </span>
                        <span class="proj-ata-chevron" aria-hidden="true"></span>
                    </summary>

                    <div class="proj-ata-body">
                        <dl class="proj-ata-meta">
                            <div><dt>Data</dt><dd><?= proj_e(proj_data($ata['data'])) ?></dd></div>
                            <div><dt>Projeto</dt><dd><?= proj_e($projeto['nome']) ?></dd></div>
                            <div><dt>Product Owner</dt><dd><?= proj_e($equipe[$projeto['product_owner']]['nome']) ?></dd></div>
                            <div><dt>Scrum Master</dt><dd><?= proj_e($equipe[$projeto['scrum_master']]['nome']) ?></dd></div>
                            <div class="proj-span-all">
                                <dt>Participantes</dt>
                                <dd class="proj-participants">
                                    <span class="proj-avatars">
                                        <?php foreach ($ata['participantes'] as $chave): ?>
                                            <img src="<?= proj_e($equipe[$chave]['foto']) ?>" alt="" class="proj-avatar" loading="lazy">
                                        <?php endforeach; ?>
                                    </span>
                                    <?php
                                    $nomes = array_map(function ($chave) use ($equipe) {
                                        return $equipe[$chave]['curto'];
                                    }, $ata['participantes']);
                                    $ultimo_nome = array_pop($nomes);
                                    echo proj_e(implode(', ', $nomes) . ' e ' . $ultimo_nome . '.');
                                    ?>
                                </dd>
                            </div>
                        </dl>

                        <h4><?= proj_e($ata['objetivo_rotulo']) ?></h4>
                        <p><?= proj_e($ata['objetivo']) ?></p>

                        <?php if (!empty($ata['desenvolvimento'])): ?>
                            <h4>Desenvolvimento</h4>
                            <?php foreach ($ata['desenvolvimento'] as $paragrafo): ?>
                                <p><?= proj_e($paragrafo) ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if ($ata['revisa']): ?>
                            <h4>Revisão da Sprint <?= $ata['revisa'] ?></h4>
                            <p><?= proj_e($ata['revisao_texto']) ?></p>
                            <table class="proj-table proj-table--review">
                                <caption class="proj-sr-only">Atividades declaradas na revisão da Sprint <?= $ata['revisa'] ?></caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Membro</th>
                                        <th scope="col">Atividade declarada</th>
                                        <th scope="col">Prática e aprendizado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ata['revisao'] as $chave => [$atividade, $aprendizado]): ?>
                                        <tr>
                                            <td data-label="Membro">
                                                <span class="proj-person">
                                                    <img src="<?= proj_e($equipe[$chave]['foto']) ?>" alt="" class="proj-avatar" loading="lazy">
                                                    <?= proj_e($equipe[$chave]['nome']) ?>
                                                </span>
                                            </td>
                                            <td data-label="Atividade declarada"><?= proj_e($atividade) ?></td>
                                            <td data-label="Prática e aprendizado"><?= proj_e($aprendizado) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                        <h4><?= $ata['revisa'] ? 'Planejamento da Sprint ' . $ata['planeja'] : 'Distribuição das tarefas' ?></h4>
                        <p>
                            <?= $ata['revisa']
                                ? 'Ficou acordado que cada membro realizará as tarefas abaixo, conforme o Sprint Backlog #' . $ata['planeja'] . '.'
                                : 'Resultado do sorteio, que compõe o Sprint Backlog #' . $ata['planeja'] . ':' ?>
                        </p>
                        <ul class="proj-ata-tasks">
                            <?php foreach ($sprints[$ata['planeja']]['tarefas'] as $tarefa): ?>
                                <li>
                                    <span class="proj-code"><?= proj_e($tarefa['cod']) ?></span>
                                    <span><?= proj_e($tarefa['titulo']) ?></span>
                                    <span class="proj-ata-task-owner"><?= proj_e($equipe[$tarefa['resp']]['nome']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <h4>Encaminhamentos</h4>
                        <ul class="proj-bullets">
                            <?php foreach ($ata['encaminhamentos'] as $item): ?>
                                <li><?= proj_e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <?php if ($ata['encerramento']): ?>
                            <h4>Encerramento</h4>
                            <p><?= proj_e($ata['encerramento']) ?></p>
                        <?php endif; ?>

                        <div class="proj-ata-actions">
                            <a href="<?= proj_e($ata['pdf']) ?>" class="btn" target="_blank" rel="noopener noreferrer">📄 Abrir ata original (PDF)</a>
                            <a href="#sprint-<?= $ata['planeja'] ?>" class="btn btn-outline">Ver Sprint Backlog #<?= $ata['planeja'] ?> →</a>
                        </div>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Chamada final -->
<section class="section-padding bg-white proj-cta">
    <div class="container">
        <h2 class="section-title">Quer ser o próximo case de sucesso?</h2>
        <div class="proj-cta-actions">
            <a href="index.php#contato" class="btn">Fale com a pace →</a>
            <a href="lanchonete-minerva.php" class="btn btn-outline">← Voltar ao case Lanchonete Minerva</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
