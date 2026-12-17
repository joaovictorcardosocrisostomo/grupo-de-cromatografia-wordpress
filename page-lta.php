<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'lta',
        'hero_title'          => 'Laboratório de<br />Tecnologias Analíticas',
        'hero_highlight'      => '(LTA)',
        'hero_description'    => 'Desenvolvimento e validação de metodologias analíticas inovadoras para monitoramento ambiental e aplicações científicas de alta precisão',
        'hero_image'          => 'lta-lab.jpg',
        'hero_image_alt'      => 'Bancada do Laboratório de Tecnologias Analíticas (LTA)',
        'research_paragraphs' => array(
            'O Laboratório de Tecnologias Analíticas (LTA), vinculado ao Departamento de Química Analítica e Físico-Química (DQAFQ) da UFC, atua no <strong>desenvolvimento, otimização e validação de metodologias analíticas avançadas</strong> voltadas à identificação e quantificação de compostos químicos em matrizes ambientais, alimentares e industriais.',
            'Integrando técnicas modernas de <strong>preparo de amostras, separação cromatográfica e instrumentação analítica</strong>, o laboratório busca soluções tecnológicas eficientes, sustentáveis e de alta sensibilidade, promovendo a formação de recursos humanos qualificados na graduação e no Programa de Pós-Graduação em Química da UFC.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Metodologias Analíticas',
                'description' => 'Desenvolvimento e validação de métodos analíticos de alta sensibilidade e seletividade.',
            ),
            array(
                'title'       => 'Química Analítica Ambiental',
                'description' => 'Investigação e monitoramento de contaminantes químicos em matrizes ambientais.',
            ),
            array(
                'title'       => 'Preparo de Amostras',
                'description' => 'Estratégias modernas e sustentáveis de extração e pré-concentração de analitos.',
            ),
            array(
                'title'       => 'Tecnologias Instrumentais',
                'description' => 'Aplicação de técnicas instrumentais avançadas para controle de qualidade e pesquisa.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'hplc-dad.jpg',
                'alt'         => 'Sistema de Cromatografia Líquida de Alta Eficiência (HPLC-DAD)',
                'name'        => 'Cromatografia Líquida de Alta Eficiência (HPLC-DAD)',
                'description' => 'Utilizada para separação, identificação e quantificação de compostos orgânicos em diferentes matrizes com elevada precisão e reprodutibilidade, atendendo a demandas de pesquisa analítica, monitoramento ambiental e controle de qualidade.',
            ),
            array(
                'image'       => 'deionizadorhorizontal.jpeg',
                'alt'         => 'Sistema de Purificação de Água Ultrapura',
                'name'        => 'Sistema de Purificação de Água Ultrapura',
                'description' => 'Fornece água de grau analítico essencial para o preparo de soluções-padrão, fases móveis cromatográficas e protocolos experimentais de alta sensibilidade, garantindo confiabilidade e rastreabilidade aos resultados analíticos.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Desenvolvimento de tecnologias analíticas para detecção de contaminantes em matrizes ambientais',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Estratégias sustentáveis de preparo de amostras aplicadas à química analítica ambiental',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Validação de metodologias cromatográficas de alta precisão para monitoramento de compostos orgânicos',
            ),
        ),
        'coordinator'         => array(
            'name'         => 'Jhonyson Arruda Carvalho Guedes',
            'photo'        => 'jhony.jpg',
            'role'         => 'Coordenador do Laboratório de Tecnologias Analíticas (LTA) — Departamento de Química Analítica e Físico-Química (DQAFQ/UFC).',
            'bio'          => 'Graduado em Química pela Universidade Estadual do Ceará (UECE), mestre e doutor em Química Analítica pela Universidade Federal do Ceará (UFC). Atualmente é professor do Departamento de Química Analítica e Físico-Química da UFC e docente permanente do Programa de Pós-Graduação em Química. Desenvolve pesquisas voltadas à Química Analítica, com ênfase no desenvolvimento e validação de metodologias analíticas, técnicas de preparo de amostras, cromatografia e química analítica ambiental.',
            'email'        => '',
            'lattes'       => 'https://lattes.cnpq.br/2704350967341344',
            'orcid'        => 'https://orcid.org/0000-0002-8317-9338',
            'researchgate' => 'https://www.researchgate.net/profile/Jhonyson-Guedes',
        ),
    )
);

get_footer();
