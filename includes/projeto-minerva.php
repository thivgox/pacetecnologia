<?php
/**
 * Dados do projeto Website Lanchonete Minerva: equipe, sprints, entregas e atas.
 *
 * Fonte: Sprint Backlogs #1 a #3 e atas das reuniões (originais em assets/docs/).
 * A página desenvolvimento-projeto.php monta todas as seções a partir destes arrays:
 * para registrar uma nova sprint ou reunião, basta acrescentar um item abaixo.
 */

$projeto = [
    'nome'          => 'Website Lanchonete Minerva',
    'cliente'       => 'Lanchonete Minerva',
    'product_owner' => 'eduardo',
    'scrum_master'  => 'luis',
    'metodologia'   => 'Scrum, com revisão e planejamento a cada sprint',
    'inicio'        => '2026-10-05',
    'fim'           => '2026-12-14',
];

/* Equipe do projeto. "cod" é o código de tarefa (cod_tar) que acompanha o integrante em todas as sprints. */
$equipe = [
    'eduardo' => [
        'nome'   => 'Eduardo Silva Costa',
        'curto'  => 'Eduardo',
        'foto'   => 'assets/images/membro4.jpeg',
        'papel'  => 'Product Owner',
        'cod'    => '101.02',
        'frente' => 'Itens indisponíveis e observação do pedido',
    ],
    'luis' => [
        'nome'   => 'Luis Fernando Soares Siqueira',
        'curto'  => 'Luis Fernando',
        'foto'   => 'assets/images/membro5.png',
        'papel'  => 'Scrum Master',
        'cod'    => '110.01',
        'frente' => 'Cardápio: layout e conteúdo',
    ],
    'nicole' => [
        'nome'   => 'Nicole dos Santos Morais',
        'curto'  => 'Nicole',
        'foto'   => 'assets/images/membro3.jpg',
        'papel'  => 'Desenvolvedora',
        'cod'    => '103.01',
        'frente' => 'Carrinho de compras',
    ],
    'joao' => [
        'nome'   => 'João Pedro Bezerra Isidio',
        'curto'  => 'João Pedro',
        'foto'   => 'assets/images/membro1.png',
        'papel'  => 'Desenvolvedor',
        'cod'    => '103.02',
        'frente' => 'Horário de funcionamento',
    ],
    'michael' => [
        'nome'   => 'Michael Barbosa de Chagas Leite',
        'curto'  => 'Michael',
        'foto'   => 'assets/images/membro6.jpg',
        'papel'  => 'Desenvolvedor',
        'cod'    => '104.01',
        'frente' => 'Formulário e resumo do pedido',
    ],
    'thiago' => [
        'nome'   => 'Thiago Moraes da Silva',
        'curto'  => 'Thiago',
        'foto'   => 'assets/images/membro2.png',
        'papel'  => 'Desenvolvedor',
        'cod'    => '104.02',
        'frente' => 'Pagamento, troco e localização',
    ],
];

/*
 * Sprints. "planejamento" e "revisao" apontam para o número da ata em $reunioes.
 * Uma sprint sem "revisao" ainda não foi revisada: o status é calculado pela data.
 */
$sprints = [
    1 => [
        'inicio'       => '2026-10-05',
        'fim'          => '2026-10-20',
        'tema'         => 'Fundação do cardápio digital',
        'objetivo'     => 'Construir as funcionalidades essenciais do site: estrutura do layout, carrinho de compras, formulário de identificação do pedido e informações de localização e pagamento.',
        'planejamento' => 1,
        'revisao'      => 2,
        'pdf'          => 'assets/docs/sprint-backlog-1.pdf',
        'tarefas'      => [
            ['cod' => '110.01', 'resp' => 'luis',    'titulo' => 'Desenvolver estrutura do layout (categorias, fotos, descrições e preços)'],
            ['cod' => '101.02', 'resp' => 'eduardo', 'titulo' => 'Implementar bloqueio visual de itens “Indisponíveis”'],
            ['cod' => '103.01', 'resp' => 'nicole',  'titulo' => 'Desenvolver lógica do Carrinho (adicionar, remover, alterar quantidade)'],
            ['cod' => '103.02', 'resp' => 'joao',    'titulo' => 'Desenvolver indicador visual em tempo real (Aberto/Fechado)'],
            ['cod' => '104.01', 'resp' => 'michael', 'titulo' => 'Formulário de identificação (Entrega/Retirada, Pagamento)'],
            ['cod' => '104.02', 'resp' => 'thiago',  'titulo' => 'Inserir link do Google Maps/Waze e métodos de pagamento na página'],
        ],
    ],
    2 => [
        'inicio'       => '2026-10-20',
        'fim'          => '2026-11-10',
        'tema'         => 'Conteúdo real e personalização do pedido',
        'objetivo'     => 'Substituir o conteúdo provisório pelos produtos reais da lanchonete e permitir que o cliente personalize e confira o pedido antes de enviá-lo.',
        'planejamento' => 2,
        'revisao'      => 3,
        'pdf'          => 'assets/docs/sprint-backlog-2.pdf',
        'tarefas'      => [
            ['cod' => '110.01', 'resp' => 'luis',    'titulo' => 'Trocar os itens genéricos de bar pelos produtos reais (nome, descrição, preço e categoria)'],
            ['cod' => '101.02', 'resp' => 'eduardo', 'titulo' => 'Campo “Observação” no pedido (ex.: “sem cebola”), no formulário e na mensagem do WhatsApp'],
            ['cod' => '103.01', 'resp' => 'nicole',  'titulo' => 'Botão “Limpar carrinho”'],
            ['cod' => '103.02', 'resp' => 'joao',    'titulo' => 'Horário de funcionamento da semana no rodapé, lido do Horario.php'],
            ['cod' => '104.01', 'resp' => 'michael', 'titulo' => 'Resumo dos itens e total na tela do formulário, antes de confirmar o pedido'],
            ['cod' => '104.02', 'resp' => 'thiago',  'titulo' => 'Campo “Troco para quanto?”, que aparece quando o pagamento é dinheiro, no formulário e na mensagem'],
        ],
    ],
    3 => [
        'inicio'       => '2026-11-11',
        'fim'          => '2026-12-14',
        'tema'         => 'Refinamento, validações e usabilidade',
        'objetivo'     => 'Refinar o que já foi entregue: padronizar o cardápio, validar os campos do pedido e deixar as ações e mensagens mais claras e seguras para o cliente.',
        'planejamento' => 3,
        'revisao'      => null,
        'pdf'          => 'assets/docs/sprint-backlog-3.pdf',
        'tarefas'      => [
            [
                'cod' => '110.01', 'resp' => 'luis', 'titulo' => 'Padronização e revisão do cardápio',
                'itens' => [
                    'Padronizar o formato do preço em todo o site (ex.: “R$ 12,50”, sempre com duas casas decimais e vírgula)',
                    'Conferir se todos os produtos têm categoria definida e se a ordem das categorias faz sentido (lanches, bebidas, porções etc.)',
                    'Revisar as descrições dos produtos: corrigir erros de digitação e limitar o tamanho para não quebrar o layout dos cards',
                ],
            ],
            [
                'cod' => '101.02', 'resp' => 'eduardo', 'titulo' => 'Refinamento do campo “Observação”',
                'itens' => [
                    'Limitar o campo a um número máximo de caracteres (ex.: 150) e mostrar um contador',
                    'Tratar caracteres especiais e quebras de linha para que a mensagem do WhatsApp não saia quebrada',
                    'Omitir a linha “Observação” da mensagem quando o campo estiver vazio',
                ],
            ],
            [
                'cod' => '103.01', 'resp' => 'nicole', 'titulo' => 'Melhorias no “Limpar carrinho”',
                'itens' => [
                    'Pedir confirmação ao clicar em “Limpar carrinho” (“Deseja mesmo esvaziar o carrinho?”)',
                    'Exibir mensagem amigável quando o carrinho estiver vazio e desabilitar o botão “Limpar carrinho” nesse caso',
                    'Atualizar o contador de itens e o total imediatamente após limpar o carrinho',
                ],
            ],
            [
                'cod' => '103.02', 'resp' => 'joao', 'titulo' => 'Melhorias no horário do rodapé',
                'itens' => [
                    'Destacar o dia atual na lista de horários do rodapé',
                    'Exibir “Fechado” nos dias sem expediente, em vez de deixar o campo em branco',
                    'Tratar o caso de falha na leitura do Horario.php com uma mensagem padrão (ex.: “Horário indisponível no momento”)',
                ],
            ],
            [
                'cod' => '104.01', 'resp' => 'michael', 'titulo' => 'Resumo detalhado do pedido',
                'itens' => [
                    'Mostrar quantidade, nome, valor unitário e subtotal de cada item no resumo',
                    'Incluir a observação e a informação de troco no resumo, para o cliente conferir tudo antes de confirmar',
                    'Adicionar um botão “Voltar ao cardápio” para o cliente corrigir o pedido sem perder o carrinho',
                ],
            ],
            [
                'cod' => '104.02', 'resp' => 'thiago', 'titulo' => 'Validação do troco',
                'itens' => [
                    'Validar que o valor informado é numérico e maior ou igual ao total do pedido',
                    'Ocultar e limpar o campo automaticamente se o cliente trocar a forma de pagamento para outra que não seja dinheiro',
                    'Incluir na mensagem do WhatsApp o valor do troco já calculado (ex.: “Troco para R$ 50,00 → troco de R$ 7,50”)',
                ],
            ],
        ],
    ],
];

/* Entregas parciais: o que o site ganhou ao fim de cada sprint (atividades declaradas nas revisões). */
$entregas = [
    1 => [
        'titulo' => 'Base funcional do cardápio digital',
        'itens'  => [
            'Estrutura do layout com categorias, fotos, descrições e preços',
            'Bloqueio visual de itens “Indisponíveis”',
            'Carrinho: adicionar, remover e alterar quantidade',
            'Indicador Aberto/Fechado em tempo real',
            'Formulário de identificação (Entrega/Retirada e Pagamento)',
            'Link do Google Maps/Waze e métodos de pagamento na página',
            'Mensagem do pedido formatada e redirecionamento para o WhatsApp',
        ],
    ],
    2 => [
        'titulo' => 'Cardápio real e pedido personalizado',
        'itens'  => [
            'Produtos reais da lanchonete no lugar dos itens genéricos de bar',
            'Campo “Observação” no formulário e na mensagem do WhatsApp',
            'Botão “Limpar carrinho”',
            'Horário de funcionamento da semana no rodapé, lido do Horario.php',
            'Resumo dos itens e total antes de confirmar o pedido',
            'Campo “Troco para quanto?” para pagamento em dinheiro',
        ],
    ],
    3 => [
        'titulo' => 'Cardápio refinado e pedido validado',
        'itens'  => [
            'Preços no formato “R$ 12,50” e cardápio com categorias e descrições revisadas',
            'Observação com limite de caracteres, contador e mensagem sem quebras',
            'Confirmação antes de esvaziar o carrinho e botão desabilitado quando vazio',
            'Dia atual destacado, “Fechado” nos dias sem expediente e mensagem padrão em caso de falha',
            'Resumo com valor unitário, subtotal, observação, troco e botão “Voltar ao cardápio”',
            'Troco validado e já calculado na mensagem do WhatsApp',
        ],
    ],
];

/*
 * Atas das reuniões. "revisa" e "planeja" apontam para o número da sprint.
 * "revisao" segue a ordem da tabela da ata: integrante => [atividade declarada, prática e aprendizado].
 */
$reunioes = [
    1 => [
        'data'          => '2026-10-06',
        'titulo'        => 'Planejamento da Sprint 1',
        'tipos'         => ['Planejamento'],
        'resumo'        => 'Definição do escopo da Sprint 1 e distribuição das tarefas por sorteio em uma roleta online, com o resultado aceito por todos.',
        'participantes' => ['eduardo', 'luis', 'nicole', 'joao', 'michael', 'thiago'],
        'objetivo_rotulo' => 'Pauta',
        'objetivo'      => 'Definição do escopo da Sprint nº 1 do projeto Website Lanchonete Minerva e distribuição das tarefas entre os membros da equipe.',
        'desenvolvimento' => [
            'Aos 6 dias do mês de outubro de 2026, reuniu-se a equipe do projeto Website Lanchonete Minerva para o planejamento da Sprint nº 1, com vigência de 05/10 a 20/10. A reunião foi conduzida pelo Scrum Master, Luis Fernando Soares Siqueira, com a participação do Product Owner, Eduardo Silva Costa, e dos demais integrantes da equipe.',
            'Inicialmente, foram apresentadas e discutidas as tarefas que compõem o Sprint Backlog nº 1, relacionadas à construção das funcionalidades essenciais do site, como a estrutura do layout, o carrinho de compras, o formulário de identificação do pedido e as informações de localização e pagamento.',
            'Em seguida, para garantir imparcialidade e dinamismo na divisão do trabalho, a equipe decidiu atribuir as responsabilidades por meio de uma roleta online, sendo cada tarefa sorteada entre os membros. Após o sorteio, o resultado foi aceito por todos os presentes, ficando a distribuição definida conforme abaixo.',
        ],
        'revisa'        => null,
        'planeja'       => 1,
        'encaminhamentos' => [
            'Cada responsável deverá executar a tarefa que lhe foi atribuída dentro do período da sprint, comunicando ao Scrum Master eventuais impedimentos que possam comprometer o prazo.',
        ],
        'encerramento'  => 'Nada mais havendo a tratar, a reunião foi encerrada, e a presente ata foi lavrada para registro das decisões tomadas.',
        'pdf'           => 'assets/docs/ata-sprint-1.pdf',
    ],
    2 => [
        'data'          => '2026-10-20',
        'titulo'        => 'Revisão da Sprint 1 e planejamento da Sprint 2',
        'tipos'         => ['Revisão', 'Planejamento'],
        'resumo'        => 'Todos concluíram as atividades da Sprint 1. A equipe planejou a Sprint 2, com foco nos produtos reais e na personalização do pedido.',
        'participantes' => ['eduardo', 'joao', 'luis', 'nicole', 'michael', 'thiago'],
        'objetivo_rotulo' => 'Objetivo',
        'objetivo'      => 'Realizar a revisão das atividades da Sprint 1 e alinhar a equipe quanto às tarefas da Sprint 2 do Website Lanchonete Minerva.',
        'desenvolvimento' => [],
        'revisa'        => 1,
        'revisao_texto' => 'Todos os participantes relataram ter concluído as atividades que lhes foram atribuídas na Sprint 1. Os aprendizados não foram aprofundados durante a reunião; abaixo, resumem-se as atividades declaradas e o que foi praticado e potencialmente aprendido em cada uma.',
        'revisao'       => [
            'eduardo' => ['Bloqueio visual de itens “Indisponíveis”; formatação da mensagem e link de redirecionamento para o WhatsApp.', 'Prática de controle de estado na interface e de montagem de URLs dinâmicas; aprendizado sobre a integração entre o site e canais externos de atendimento.'],
            'joao'    => ['Indicador visual em tempo real (Aberto/Fechado).', 'Prática de manipulação de data e hora e de atualização dinâmica da página; aprendizado sobre lógica condicional aplicada ao horário de funcionamento.'],
            'luis'    => ['Estrutura do layout (categorias, fotos, descrições e preços).', 'Prática de HTML e CSS semânticos e de organização visual do conteúdo; aprendizado sobre hierarquia de informação e responsividade.'],
            'nicole'  => ['Lógica do carrinho (adicionar, remover e alterar quantidade).', 'Prática de JavaScript, estruturas de dados e cálculo de totais; aprendizado sobre manipulação do DOM e gerenciamento de estado.'],
            'michael' => ['Formulário de identificação (Entrega/Retirada e Pagamento).', 'Prática de construção e validação de formulários; aprendizado sobre campos condicionais e experiência do usuário no fluxo do pedido.'],
            'thiago'  => ['Link do Google Maps/Waze e métodos de pagamento na página.', 'Prática de incorporação de serviços externos e de apresentação clara de informações; aprendizado sobre usabilidade e comunicação com o cliente.'],
        ],
        'planeja'       => 2,
        'encaminhamentos' => [
            'Cada responsável executa a tarefa atribuída dentro do período da Sprint 2 (20/10 a 10/11).',
            'Dúvidas ou impedimentos devem ser comunicados ao Scrum Master o quanto antes.',
            'Na próxima reunião, os aprendizados de cada tarefa serão compartilhados com mais detalhe.',
        ],
        'encerramento'  => null,
        'pdf'           => 'assets/docs/ata-sprint-2.pdf',
    ],
    3 => [
        'data'          => '2026-11-10',
        'titulo'        => 'Revisão da Sprint 2 e planejamento da Sprint 3',
        'tipos'         => ['Revisão', 'Planejamento'],
        'resumo'        => 'Todas as tarefas do Sprint Backlog #2 foram entregues. A Sprint 3 foi planejada com foco em refinamento, validações e usabilidade.',
        'participantes' => ['eduardo', 'joao', 'luis', 'nicole', 'michael', 'thiago'],
        'objetivo_rotulo' => 'Objetivo',
        'objetivo'      => 'Realizar a revisão das atividades da Sprint 2 e alinhar a equipe quanto às tarefas da Sprint 3 do Website Lanchonete Minerva.',
        'desenvolvimento' => [],
        'revisa'        => 2,
        'revisao_texto' => 'Todos os participantes relataram ter cumprido as metas que lhes foram atribuídas na Sprint 2, e a equipe concluiu que todas as tarefas do Sprint Backlog #2 foram entregues. Os aprendizados não foram aprofundados durante a reunião; abaixo, resumem-se as atividades declaradas e o que foi praticado e potencialmente aprendido em cada uma.',
        'revisao'       => [
            'eduardo' => ['Campo “Observação” no pedido, no formulário e na mensagem do WhatsApp.', 'Prática de captura e envio de dados de formulário para mensagens dinâmicas; aprendizado sobre a importância de personalizar o pedido na experiência do cliente.'],
            'joao'    => ['Horário de funcionamento da semana no rodapé, lido do Horario.php.', 'Prática de leitura de dados em PHP e de exibição no front-end; aprendizado sobre separação entre dados e apresentação.'],
            'luis'    => ['Troca dos itens genéricos de bar pelos produtos reais (nome, descrição, preço e categoria).', 'Prática de levantamento e organização de informações de cardápio; aprendizado sobre consistência de conteúdo e alinhamento com a necessidade do cliente.'],
            'nicole'  => ['Botão “Limpar carrinho”.', 'Prática de reinicialização de estado e de atualização da interface; aprendizado sobre ações destrutivas e reversibilidade na usabilidade.'],
            'michael' => ['Resumo dos itens e total na tela do formulário, antes de confirmar o pedido.', 'Prática de composição de resumos e cálculo de totais; aprendizado sobre transparência no fluxo de compra e redução de erros do cliente.'],
            'thiago'  => ['Campo “Troco para quanto?”, exibido quando o pagamento é em dinheiro, no formulário e na mensagem.', 'Prática de exibição condicional de campos e de integração com a mensagem do WhatsApp; aprendizado sobre regras de negócio ligadas ao pagamento.'],
        ],
        'planeja'       => 3,
        'encaminhamentos' => [
            'Cada responsável executa a tarefa atribuída dentro do período da Sprint 3 (11/11 a 14/12).',
            'Dúvidas ou impedimentos devem ser comunicados ao Scrum Master o quanto antes.',
            'Na próxima reunião, os aprendizados de cada tarefa serão compartilhados com mais detalhe.',
        ],
        'encerramento'  => null,
        'pdf'           => 'assets/docs/ata-sprint-3.pdf',
    ],
];

/* ---------- Funções auxiliares ---------- */

function proj_e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/* Data de hoje (Y-m-d) no fuso de São Paulo. */
function proj_hoje()
{
    return (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d');
}

/* "2026-10-05" => "05/10/2026" (ou "05/10" sem o ano). */
function proj_data($ymd, $com_ano = true)
{
    [$ano, $mes, $dia] = explode('-', $ymd);
    return $dia . '/' . $mes . ($com_ano ? '/' . $ano : '');
}

/* "2026-10-05", "2026-10-20" => "05/10 a 20/10/2026". */
function proj_periodo($inicio, $fim)
{
    return proj_data($inicio, false) . ' a ' . proj_data($fim);
}

function proj_mes_abreviado($ymd)
{
    $meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    return $meses[(int) substr($ymd, 5, 2) - 1];
}

/* Dias de $de até $ate (negativo se $ate já passou). */
function proj_dias_ate($de, $ate)
{
    return (int) (new DateTime($de))->diff(new DateTime($ate))->format('%r%a');
}

/* Uma sprint revisada em ata está concluída; nas demais, o status vem das datas. */
function proj_status_sprint(array $sprint, $hoje)
{
    if (!empty($sprint['revisao'])) {
        return 'concluida';
    }
    if ($hoje < $sprint['inicio']) {
        return 'planejada';
    }
    if ($hoje <= $sprint['fim']) {
        return 'andamento';
    }
    return 'revisao';
}

function proj_icone_status($status)
{
    $icones = ['concluida' => '✅', 'andamento' => '🔄', 'planejada' => '🗓️', 'revisao' => '⏳'];
    return $icones[$status] ?? '';
}

function proj_rotulo_sprint($status, $com_icone = true)
{
    $rotulos = [
        'concluida' => 'Concluída',
        'andamento' => 'Em andamento',
        'planejada' => 'Planejada',
        'revisao'   => 'Aguardando revisão',
    ];
    $rotulo = $rotulos[$status] ?? $status;
    return $com_icone ? proj_icone_status($status) . ' ' . $rotulo : $rotulo;
}

function proj_rotulo_tarefa($status)
{
    $rotulos = [
        'concluida' => 'Entregue',
        'andamento' => 'Em andamento',
        'planejada' => 'Planejada',
        'revisao'   => 'Em revisão',
    ];
    return proj_icone_status($status) . ' ' . ($rotulos[$status] ?? $status);
}

/* Linha do tempo: reuniões, sprints e a revisão prevista das sprints ainda não revisadas, em ordem de data. */
function proj_etapas(array $sprints, array $reunioes, $hoje)
{
    $etapas = [];

    foreach ($reunioes as $n => $r) {
        $etapas[] = [
            'tipo'   => 'reuniao',
            'data'   => $r['data'],
            'ordem'  => 0,
            'quando' => proj_data($r['data']),
            'icone'  => '📝',
            'titulo' => 'Reunião: ' . $r['titulo'],
            'texto'  => $r['resumo'],
            'tag'    => 'Ata nº ' . $n,
            'status' => null,
            'link'   => '#ata-' . $n,
            'link_texto' => 'Ler a ata →',
        ];
    }

    foreach ($sprints as $n => $s) {
        $etapas[] = [
            'tipo'   => 'sprint',
            'data'   => $s['inicio'],
            'ordem'  => 1,
            'quando' => proj_periodo($s['inicio'], $s['fim']),
            'icone'  => '🏃',
            'titulo' => 'Sprint ' . $n . ': ' . $s['tema'],
            'texto'  => $s['objetivo'],
            'tag'    => null,
            'status' => $s['status'],
            'link'   => '#sprint-' . $n,
            'link_texto' => 'Ver o Sprint Backlog →',
        ];

        if (empty($s['revisao'])) {
            $etapas[] = [
                'tipo'   => 'prevista',
                'data'   => $s['fim'],
                'ordem'  => 2,
                'quando' => proj_data($s['fim']),
                'icone'  => '📅',
                'titulo' => 'Encerramento e revisão da Sprint ' . $n,
                'texto'  => 'Fim da sprint. Na próxima reunião, a equipe revisa as entregas e compartilha com mais detalhe os aprendizados de cada tarefa.',
                'tag'    => $s['fim'] >= $hoje ? 'Previsto' : 'Revisão pendente',
                'status' => null,
                'link'   => null,
                'link_texto' => null,
            ];
        }
    }

    usort($etapas, function ($a, $b) {
        return [$a['data'], $a['ordem']] <=> [$b['data'], $b['ordem']];
    });

    return $etapas;
}
