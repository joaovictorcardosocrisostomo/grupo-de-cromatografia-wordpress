<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'croma',
        'hero_title'          => 'Laboratório de<br />Cromatografia',
        'hero_highlight'      => '(LabCroma)',
        'hero_description'    => 'Metodologias analíticas cromatográficas avançadas para aplicações ambientais, alimentares e produtos naturais',
        'hero_image'          => 'gc-ms.png',
        'hero_image_alt'      => 'Equipamento GC-MS do Laboratório LabCroma',
        'research_paragraphs' => array(
            'O Laboratório de Cromatografia desenvolve pesquisas voltadas ao <strong>desenvolvimento e aplicação de métodos cromatográficos</strong> para análise de gases e compostos orgânicos, com ênfase na avaliação da poluição atmosférica, veicular e ambiental. As atividades incluem a identificação e quantificação de compostos voláteis e semivoláteis em diferentes matrizes, com foco em monitoramento e controle ambiental.',
            'O laboratório utiliza técnicas avançadas de Cromatografia Gasosa acoplada à Espectrometria de Massas (CG-MS) e Cromatografia Gasosa com detectores BID e FID (CG-BID e CG-FID), além de <strong>desenvolver e validar métodos de preparo e extração de amostras</strong>. As metodologias seguem protocolos reconhecidos, garantindo sensibilidade, confiabilidade e qualidade analítica.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Análise de Gases',
                'description' => 'Monitoramento de gases e compostos orgânicos voláteis.',
            ),
            array(
                'title'       => 'Poluição Atmosférica e Veicular',
                'description' => 'Avaliação de emissões e contaminantes ambientais.',
            ),
            array(
                'title'       => 'Cromatografia Gasosa Avançada',
                'description' => 'Análises por CG-MS, CG-BID e CG-FID.',
            ),
            array(
                'title'       => 'Preparo e Extração de Amostras',
                'description' => 'Desenvolvimento de métodos para matrizes complexas.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'gc-ms.png',
                'alt'         => 'Cromatógrafo Gasoso acoplado à Espectrometria de Massas (CG-MS)',
                'name'        => 'Cromatógrafo Gasoso acoplado à Espectrometria de Massas (CG-MS)',
                'description' => 'É utilizado para a separação, identificação e quantificação de compostos orgânicos voláteis e semivoláteis em diferentes matrizes. A técnica combina alta eficiência cromatográfica e elevada seletividade, sendo essencial em estudos de poluição atmosférica, veicular e ambiental, bem como em aplicações ambientais, alimentares e de produtos naturais.',
            ),
            array(
                'image'       => 'gc-fid.jpg',
                'alt'         => 'Cromatógrafo Gasoso com Detector de Ionização de Chama (GC-FID)',
                'name'        => 'Cromatógrafo Gasoso com Detector de Ionização de Chama (GC-FID)',
                'description' => 'É utilizado na análise quantitativa de compostos orgânicos voláteis e semivoláteis, com excelente reprodutibilidade e sensibilidade. É uma técnica consolidada para aplicações em controle ambiental, avaliação da poluição atmosférica e veicular, e análises de produtos ambientais e naturais.',
            ),
            array(
                'image'       => 'gc-bid.png',
                'alt'         => 'Cromatógrafo Gasoso com Detector de Ionização por Descarga (GC-BID)',
                'name'        => 'Cromatógrafo Gasoso com Detector de Ionização por Descarga (GC-BID)',
                'description' => 'É empregado na detecção universal de compostos orgânicos e inorgânicos, apresentando alta sensibilidade e ampla faixa linear. É amplamente utilizado no monitoramento ambiental e na análise de gases, permitindo a quantificação confiável de compostos em baixos níveis de concentração.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Metodologia cromatográfica para análise de compostos emergentes em matrizes ambientais',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Desenvolvimento de novo método HPLC-MS para análise de produtos naturais',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Validação de método cromatográfico conforme protocolos internacionais',
            ),
        ),
    )
);

get_footer();
