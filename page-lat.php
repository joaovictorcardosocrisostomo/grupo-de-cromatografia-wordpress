<?php
get_header();

get_template_part(
    'template-parts/lab-page',
    null,
    array(
        'slug'                => 'lat',
        'hero_title'          => 'Laboratório de<br />Análise de Traços',
        'hero_highlight'      => '(LAT)',
        'hero_description'    => 'Detecção de contaminantes em níveis ultrabaixos com tecnologias especializadas',
        'hero_image'          => 'absorlathorizontal.jpeg',
        'hero_image_alt'      => 'Espectrômetro de Absorção Atômica em Chama (FAAS) do Laboratório LAT',
        'research_paragraphs' => array(
            'O Laboratório de Análises de Traços (LAT) dedica-se à <strong>análise de contaminantes emergentes em níveis de traços</strong>, com ênfase na determinação de pesticidas, hidrocarbonetos policíclicos aromáticos (HPAs), metais pesados e outros compostos de interesse ambiental. As análises são realizadas em diferentes matrizes utilizando técnicas analíticas de alta sensibilidade.',
            'O laboratório desenvolve e aplica metodologias baseadas em Cromatografia Líquida de Alta Eficiência (HPLC) e Espectrometria de Absorção Atômica em Chama (FAAS), voltadas ao <strong>monitoramento ambiental, avaliação de impactos antrópicos e estudos de contaminação em níveis de traços</strong>. As pesquisas incluem aplicações em controle ambiental, monitoramento da poluição e investigação da presença e do comportamento de contaminantes emergentes em diferentes sistemas.',
        ),
        'highlights'          => array(
            array(
                'title'       => 'Análise de Contaminantes Emergentes',
                'description' => 'Pesticidas, HPAs, metais pesados e outros contaminantes em níveis de traços.',
            ),
            array(
                'title'       => 'Cromatografia Líquida (HPLC)',
                'description' => 'Análise de compostos orgânicos em diferentes matrizes.',
            ),
            array(
                'title'       => 'Análise de Metais (FAAS)',
                'description' => 'Determinação de metais pesados em amostras ambientais.',
            ),
            array(
                'title'       => 'Monitoramento Ambiental',
                'description' => 'Avaliação da contaminação em água, solo e sedimentos.',
            ),
        ),
        'equipments'          => array(
            array(
                'image'       => 'hplchorizontal.jpeg',
                'alt'         => 'Cromatógrafo Líquido de Alta Eficiência (HPLC) do Laboratório LAT',
                'name'        => 'Cromatógrafo Líquido de Alta Eficiência (HPLC)',
                'description' => 'É utilizado na identificação e quantificação de contaminantes emergentes em níveis de traços, como pesticidas, HPAs e outros compostos orgânicos de interesse ambiental. A técnica permite a análise de diferentes matrizes ambientais com alta sensibilidade, precisão e seletividade, sendo fundamental em estudos de monitoramento e avaliação de impactos antrópicos.',
            ),
            array(
                'image'       => 'absorlathorizontal.jpeg',
                'alt'         => 'Espectrômetro de Absorção Atômica em Chama (FAAS) do Laboratório LAT',
                'name'        => 'Espectrômetro de Absorção Atômica em Chama (FAAS)',
                'description' => 'É empregado na determinação de metais pesados em amostras ambientais, como água, solo e sedimentos. A técnica apresenta boa sensibilidade e reprodutibilidade, sendo amplamente utilizada em estudos de contaminação ambiental, controle ambiental e avaliação da presença de metais em níveis de traços.',
            ),
        ),
        'publications'        => array(
            array(
                'year'  => '2025',
                'type'  => 'Artigo de Periódico',
                'title' => 'Emissões veiculares: determinação rápida de H₂, CO, CH₄ e CO₂ por GC-BID e de BTEX por SPME-GC-BID',
                'url'   => 'https://repositorio.ufc.br/handle/riufc/79780',
            ),
            array(
                'year'  => '2024',
                'type'  => 'Artigo de Periódico',
                'title' => 'Análise de BTEX em amostras ambientais por SPME-GC-BID',
            ),
            array(
                'year'  => '2023',
                'type'  => 'Artigo de Periódico',
                'title' => 'Monitoramento de qualidade do ar: detecção de contaminantes traços',
            ),
        ),
    )
);

get_footer();
