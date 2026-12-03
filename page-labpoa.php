<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'labpoa',
        'hero_title'          => 'Laboratório de Processos<br />Oxidativos Avançados',
        'hero_highlight'      => '(LabPOA)',
        'hero_description'    => 'Soluções inovadoras em tratamento de efluentes e produção de hidrogênio de baixa emissão de carbono',
        'hero_image'          => 'toc.png',
        'hero_image_alt'      => 'Analisador de Carbono Orgânico Total (COT) do Laboratório LabPOA',
        'research_paragraphs' => array(
            'O Laboratório de Processos Oxidativos Avançados (LabPOA) desenvolve soluções inovadoras para o <strong>tratamento de efluentes</strong>. Com mais de 10 anos de atuação, o laboratório combina processos oxidativos avançados com técnicas eletroquímicas para resolver problemas críticos de contaminação hídrica.',
            'O foco principal é a remoção eficiente de contaminantes de efluentes (especialmente têxteis e de estações de tratamento de esgoto) <strong>simultaneamente à produção de hidrogênio com baixa emissão de carbono</strong>, eliminando a dependência de combustíveis fósseis. As pesquisas abrangem eletrocoagulação, eletro-oxidação e outros processos eletroquímicos inovadores aplicados ao tratamento de água.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Processos Oxidativos',
                'description' => 'Oxidação avançada para remoção de contaminantes.',
            ),
            array(
                'title'       => 'Produção de Hidrogênio',
                'description' => 'Produção com baixa emissão de carbono.',
            ),
            array(
                'title'       => 'Efluentes',
                'description' => 'Tratamento especializado de efluentes industriais e águas residuárias.',
            ),
            array(
                'title'       => 'Processos Eletrolíticos',
                'description' => 'Tecnologias de conversão eletroquímica.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'toc.png',
                'alt'         => 'Analisador de Carbono Orgânico Total (COT)',
                'name'        => 'Analisador de Carbono Orgânico Total (COT)',
                'description' => 'Equipamento utilizado para a determinação precisa de carbono orgânico total, carbono inorgânico e carbono total em amostras líquidas. Amplamente empregado em pesquisas laboratoriais, controle de qualidade e análises ambientais, destaca-se pela alta sensibilidade, confiabilidade dos resultados e facilidade de operação.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Role of electrode material and current type in the electrochemical conversion of WWTP effluent into carbon-free hydrogen',
                'url'   => 'https://doi.org/10.1016/j.ijhydene.2025.151668',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Electrocoagulation cell for the production of hydrogen without carbon emission and simultaneous treatment of textile wastewater',
                'url'   => 'https://doi.org/10.1016/j.ijhydene.2024.03.310',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Evaluation of the toxicity of textile effluent treated by electrocoagulation',
                'url'   => 'https://doi.org/10.2166/wpt.2023.049',
            ),
            array(
                'year'  => '2021',
                'type'  => 'Artigo de Periódico',
                'title' => 'Electrocoagulation/oxidation/flotation by direct pulsed current applied to the removal of antibiotics from Brazilian WWTP effluents',
                'url'   => 'https://doi.org/10.1016/j.electacta.2021.138499',
            ),
            array(
                'year'  => '2020',
                'type'  => 'Artigo de Periódico',
                'title' => 'Removal of natural organic matter from aqueous solutions using electrocoagulation pulsed current',
                'url'   => 'https://doi.org/10.2166/wst.2020.323',
            ),
        ),
    )
);

get_footer();
