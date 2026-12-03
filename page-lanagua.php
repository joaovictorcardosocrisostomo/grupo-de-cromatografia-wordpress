<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'lanagua',
        'hero_title'          => 'Laboratório de Análise<br />de Água',
        'hero_highlight'      => '(Lanagua)',
        'hero_description'    => 'Análises químicas de alta precisão para monitoramento e qualidade de água',
        'hero_image'          => 'uvvishorizontal.jpeg',
        'hero_image_alt'      => 'Espectrofotômetro UV-Vis do Laboratório Lanagua',
        'research_paragraphs' => array(
            'O Laboratório de Análises de Água (Lanagua) desenvolve pesquisas voltadas ao estudo de <strong>processos de adsorção aplicados à remoção de contaminantes, bem como à investigação da poluição atmosférica</strong> e seus impactos ambientais. As atividades incluem a avaliação de diferentes materiais adsorventes e sua eficiência em sistemas aquosos e ambientais.',
            'O laboratório também atua na <strong>análise de íons inorgânicos e orgânicos por Cromatografia de Íons</strong>, aplicando metodologias analíticas precisas para a caracterização da qualidade ambiental em diferentes matrizes. As pesquisas visam o monitoramento ambiental e o desenvolvimento de soluções para o controle e mitigação da poluição, em conformidade com normas e padrões de qualidade.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Processos de Adsorção',
                'description' => 'Estudo e aplicação de materiais adsorventes para remoção de contaminantes.',
            ),
            array(
                'title'       => 'Poluição Atmosférica',
                'description' => 'Avaliação e monitoramento de poluentes no ar e seus impactos ambientais.',
            ),
            array(
                'title'       => 'Cromatografia de Íons',
                'description' => 'Análise de íons inorgânicos e orgânicos em diferentes matrizes.',
            ),
            array(
                'title'       => 'Monitoramento Ambiental',
                'description' => 'Caracterização da qualidade da água e do ambiente.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'cromaionshorizontal.jpeg',
                'alt'         => 'Cromatógrafo de Íons do Laboratório Lanagua',
                'name'        => 'Cromatógrafo de Íons',
                'description' => 'É utilizado na identificação e quantificação de íons inorgânicos e orgânicos em diferentes matrizes ambientais. A técnica apresenta alta sensibilidade e seletividade, sendo fundamental para a avaliação da qualidade da água, monitoramento ambiental e estudos voltados ao controle e mitigação da poluição, em conformidade com normas e padrões de qualidade.',
            ),
            array(
                'image'       => 'absorlanhorizontal.jpeg',
                'alt'         => 'Espectrômetro de Absorção Atômica em Chama (FAAS) do Laboratório Lanagua',
                'name'        => 'Espectrômetro de Absorção Atômica em Chama (FAAS)',
                'description' => 'É empregado na determinação de metais pesados em amostras ambientais, como água, solo e sedimentos. A técnica apresenta boa sensibilidade e reprodutibilidade, sendo amplamente utilizada em estudos de contaminação ambiental, controle ambiental e avaliação da presença de metais em níveis de traços.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Metodologia HPLC para monitoramento de qualidade de água potável',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Determinação de pesticidas em amostras de água por GC-FID',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Análise de traços de poluentes emergentes em águas superficiais',
            ),
        ),
    )
);

get_footer();
