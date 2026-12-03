<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'labitech',
        'hero_title'          => 'Laboratório de<br />Inovação em Tecnologias Renováveis',
        'hero_highlight'      => '(LabItech)',
        'hero_description'    => 'Tecnologia, engenharia química e eletroquímica para produção de hidrogênio de baixa emissão de carbono',
        'hero_image'          => 'impressorhorizontal.jpeg',
        'hero_image_alt'      => 'Impressora 3D e prototipagem do Laboratório LabItech',
        'research_paragraphs' => array(
            'O Laboratório de Inovação em Tecnologias Renováveis (LabItech) atua no <strong>desenvolvimento de protótipos em escala piloto para sistemas de tratamento de água</strong>, com ênfase em processos eletrolíticos, como eletrocoagulação e eletro-oxidação. O laboratório integra diversas áreas do conhecimento, incluindo engenharia química, ciências da computação, engenharia de energias renováveis e eletroquímica, para o desenvolvimento de soluções tecnológicas inovadoras e sustentáveis.',
            'As pesquisas envolvem a <strong>integração de sistemas de tratamento com a produção de energia limpa</strong>, com foco na geração de hidrogênio de baixa emissão de carbono e seu reuso nos próprios processos. Um dos pilares do laboratório é a automação, abrangendo <strong>monitoramento e controle automáticos dos sistemas</strong>, aquisição de dados em tempo real e estratégias inteligentes de operação. O objetivo é desenvolver tecnologias aplicáveis à economia circular, promovendo eficiência ambiental e energética.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Tratamento Eletrolítico de Água e Efluentes',
                'description' => 'Eletrocoagulação e eletro-oxidação em sistemas piloto.',
            ),
            array(
                'title'       => 'Produção e Reuso de Hidrogênio',
                'description' => 'Geração de hidrogênio de baixa emissão integrada aos processos.',
            ),
            array(
                'title'       => 'Automação e Controle de Processos',
                'description' => 'Monitoramento e controle automático em tempo real.',
            ),
            array(
                'title'       => 'Tecnologias em Energia Renovável',
                'description' => 'Soluções sustentáveis aplicadas à economia circular.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'impressorhorizontal.jpeg',
                'alt'         => 'Impressora 3D utilizada para prototipagem no LabItech',
                'name'        => 'Impressora 3D',
                'description' => 'É utilizada para a prototipação rápida de ferramentas, componentes e reatores aplicados a sistemas de tratamento de água e processos eletroquímicos. O equipamento possibilita a fabricação de peças funcionais personalizadas para montagem, suporte e organização dos reatores, permitindo maior flexibilidade no desenvolvimento experimental e otimização do desempenho dos sistemas.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Células eletroquímicas para produção sustentável de hidrogênio',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Reatores integrados: combinando biotecnologia e eletroquímica',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Avaliação de sistemas de monitoramento para processos eletroquímicos',
            ),
        ),
    )
);

get_footer();
