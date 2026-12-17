<?php
// Impede acesso direto ao arquivo fora do WordPress
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra os CPTs de conteúdo (Livros, Publicações, Equipamentos)
 * e a taxonomia compartilhada 'laboratorio'.
 */
function cromatografia_registrar_cpts_conteudo() {
    // 1. CPT Livros
    register_post_type(
        'livro',
        array(
            'labels'       => array(
                'name'          => 'Livros',
                'singular_name' => 'Livro',
                'add_new'       => 'Adicionar Novo Livro',
                'add_new_item'  => 'Adicionar Novo Livro',
                'edit_item'     => 'Editar Livro',
                'search_items'  => 'Buscar Livros',
            ),
            'public'       => true,
            'has_archive'  => false,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-book-alt',
            'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
        )
    );

    // 2. CPT Publicações (Timeline da Home e dos Laboratórios)
    register_post_type(
        'publicacao',
        array(
            'labels'       => array(
                'name'          => 'Publicações',
                'singular_name' => 'Publicação',
                'add_new'       => 'Adicionar Nova Publicação',
                'add_new_item'  => 'Adicionar Nova Publicação',
                'edit_item'     => 'Editar Publicação',
                'search_items'  => 'Buscar Publicações',
            ),
            'public'       => true,
            'has_archive'  => false,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-media-document',
            'supports'     => array( 'title' ),
        )
    );

    // 3. CPT Equipamentos (por Laboratório)
    register_post_type(
        'equipamento',
        array(
            'labels'       => array(
                'name'          => 'Equipamentos',
                'singular_name' => 'Equipamento',
                'add_new'       => 'Adicionar Novo Equipamento',
                'add_new_item'  => 'Adicionar Novo Equipamento',
                'edit_item'     => 'Editar Equipamento',
                'search_items'  => 'Buscar Equipamentos',
            ),
            'public'       => true,
            'has_archive'  => false,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-admin-tools',
            'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
        )
    );

    // 4. Taxonomia compartilhada: Laboratório (vinculada a Publicações e Equipamentos)
    register_taxonomy(
        'laboratorio',
        array( 'publicacao', 'equipamento' ),
        array(
            'labels'            => array(
                'name'          => 'Laboratórios',
                'singular_name' => 'Laboratório',
                'all_items'     => 'Todos os Laboratórios',
                'edit_item'     => 'Editar Laboratório',
                'add_new_item'  => 'Adicionar Novo Laboratório',
            ),
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
        )
    );
}
add_action( 'init', 'cromatografia_registrar_cpts_conteudo' );

/**
 * Garante que os termos padrão da taxonomia 'laboratorio' existam no painel admin.
 */
function cromatografia_garantir_termos_laboratorios() {
    if ( ! taxonomy_exists( 'laboratorio' ) ) {
        return;
    }

    $termos_padrao = array(
        'geral'    => 'Geral (Página Inicial)',
        'labpoa'   => 'LabPOA',
        'croma'    => 'LabCroma',
        'lat'      => 'LAT',
        'lanagua'  => 'Lanagua',
        'labitech' => 'LabItech',
        'lta'      => 'LTA',
    );

    foreach ( $termos_padrao as $slug => $nome ) {
        if ( ! term_exists( $slug, 'laboratorio' ) ) {
            wp_insert_term(
                $nome,
                'laboratorio',
                array( 'slug' => $slug )
            );
        }
    }
}
add_action( 'admin_init', 'cromatografia_garantir_termos_laboratorios' );
add_action( 'after_switch_theme', 'cromatografia_garantir_termos_laboratorios' );

/* ============================================================================
   METABOXES DO PAINEL ADMIN
   ============================================================================ */

function cromatografia_adicionar_metaboxes_conteudo() {
    add_meta_box(
        'dados_livro',
        'Informações do Livro',
        'cromatografia_render_metabox_livro',
        'livro',
        'normal',
        'high'
    );

    add_meta_box(
        'dados_publicacao',
        'Informações da Publicação',
        'cromatografia_render_metabox_publicacao',
        'publicacao',
        'normal',
        'high'
    );

    add_meta_box(
        'dados_equipamento',
        'Descrição do Equipamento',
        'cromatografia_render_metabox_equipamento',
        'equipamento',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'cromatografia_adicionar_metaboxes_conteudo' );

/**
 * Metabox: Livro
 */
function cromatografia_render_metabox_livro( $post ) {
    wp_nonce_field( 'salvar_dados_livro', 'livro_nonce' );

    $url = get_post_meta( $post->ID, 'livro_url', true );
    $ano = get_post_meta( $post->ID, 'livro_ano', true );

    echo '<div style="display: flex; flex-direction: column; gap: 14px; margin-top: 8px;">';
    echo '<p class="description">Use o campo <strong>Imagem destacada</strong> na barra lateral para enviar a capa do livro e o campo <strong>Ordem</strong> (Atributos) para definir a posição no carrossel.</p>';

    echo '<div>';
    echo '<label for="livro_url" style="font-weight: bold; display: block; margin-bottom: 5px;">Link para download / Repositório (PDF ou página)</label>';
    echo '<input id="livro_url" type="url" name="livro_url" value="' . esc_attr( $url ) . '" style="width: 100%;" placeholder="https://repositorio.ufc.br/..." />';
    echo '</div>';

    echo '<div>';
    echo '<label for="livro_ano" style="font-weight: bold; display: block; margin-bottom: 5px;">Ano de publicação (opcional)</label>';
    echo '<input id="livro_ano" type="number" min="1980" max="2100" name="livro_ano" value="' . esc_attr( $ano ) . '" style="width: 160px;" placeholder="2025" />';
    echo '</div>';

    echo '</div>';
}

/**
 * Metabox: Publicação
 */
function cromatografia_render_metabox_publicacao( $post ) {
    wp_nonce_field( 'salvar_dados_publicacao', 'publicacao_nonce' );

    $ano  = get_post_meta( $post->ID, 'publicacao_ano', true );
    $tipo = get_post_meta( $post->ID, 'publicacao_tipo', true );
    $url  = get_post_meta( $post->ID, 'publicacao_url', true );

    if ( empty( $ano ) ) {
        $ano = date_i18n( 'Y' );
    }
    if ( empty( $tipo ) ) {
        $tipo = 'Artigo de Periódico';
    }

    $tipos_permitidos = array(
        'Artigo de Periódico',
        'Tese',
        'Dissertação',
        'Livro',
        'Capítulo de Livro',
        'Artigo de Evento',
        'Patente',
    );

    echo '<div style="display: flex; flex-direction: column; gap: 14px; margin-top: 8px;">';
    echo '<p class="description">Na barra lateral em <strong>Laboratórios</strong>, marque em qual(is) laboratório(s) e/ou em <strong>Geral (Página Inicial)</strong> esta publicação deve aparecer.</p>';

    echo '<div style="display: flex; gap: 20px; flex-wrap: wrap;">';
    echo '<div>';
    echo '<label for="publicacao_ano" style="font-weight: bold; display: block; margin-bottom: 5px;">Ano</label>';
    echo '<input id="publicacao_ano" type="number" min="1980" max="2100" name="publicacao_ano" value="' . esc_attr( $ano ) . '" style="width: 140px;" required />';
    echo '</div>';

    echo '<div style="flex: 1; min-width: 220px;">';
    echo '<label for="publicacao_tipo" style="font-weight: bold; display: block; margin-bottom: 5px;">Tipo de publicação</label>';
    echo '<select id="publicacao_tipo" name="publicacao_tipo" style="width: 100%; max-width: 320px;">';
    foreach ( $tipos_permitidos as $opcao ) {
        echo '<option value="' . esc_attr( $opcao ) . '" ' . selected( $tipo, $opcao, false ) . '>' . esc_html( $opcao ) . '</option>';
    }
    echo '</select>';
    echo '</div>';
    echo '</div>';

    echo '<div>';
    echo '<label for="publicacao_url" style="font-weight: bold; display: block; margin-bottom: 5px;">Link (DOI ou Repositório UFC — opcional)</label>';
    echo '<input id="publicacao_url" type="url" name="publicacao_url" value="' . esc_attr( $url ) . '" style="width: 100%;" placeholder="https://doi.org/... ou https://repositorio.ufc.br/..." />';
    echo '</div>';

    echo '</div>';
}

/**
 * Metabox: Equipamento
 */
function cromatografia_render_metabox_equipamento( $post ) {
    wp_nonce_field( 'salvar_dados_equipamento', 'equipamento_nonce' );

    $descricao = $post->post_excerpt;

    echo '<div style="display: flex; flex-direction: column; gap: 12px; margin-top: 8px;">';
    echo '<p class="description">Envie a foto em <strong>Imagem destacada</strong> e selecione o laboratório correspondente na caixa <strong>Laboratórios</strong> na barra lateral.</p>';

    echo '<div>';
    echo '<label for="equipamento_descricao" style="font-weight: bold; display: block; margin-bottom: 5px;">Descrição técnica / aplicações</label>';
    echo '<textarea id="equipamento_descricao" name="equipamento_descricao" rows="5" style="width: 100%;">' . esc_textarea( $descricao ) . '</textarea>';
    echo '</div>';

    echo '</div>';
}

/* ============================================================================
   SALVAMENTO SEGURO DOS METABOXES
   ============================================================================ */

function cromatografia_salvar_dados_livro( $post_id ) {
    if ( ! isset( $_POST['livro_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['livro_nonce'] ) ), 'salvar_dados_livro' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( wp_is_post_revision( $post_id ) || get_post_type( $post_id ) !== 'livro' ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['livro_url'] ) ) {
        update_post_meta( $post_id, 'livro_url', esc_url_raw( wp_unslash( $_POST['livro_url'] ) ) );
    }
    if ( isset( $_POST['livro_ano'] ) ) {
        $ano = absint( wp_unslash( $_POST['livro_ano'] ) );
        update_post_meta( $post_id, 'livro_ano', $ano > 0 ? (string) $ano : '' );
    }
}
add_action( 'save_post', 'cromatografia_salvar_dados_livro' );

function cromatografia_salvar_dados_publicacao( $post_id ) {
    if ( ! isset( $_POST['publicacao_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['publicacao_nonce'] ) ), 'salvar_dados_publicacao' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( wp_is_post_revision( $post_id ) || get_post_type( $post_id ) !== 'publicacao' ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['publicacao_ano'] ) ) {
        $ano = absint( wp_unslash( $_POST['publicacao_ano'] ) );
        update_post_meta( $post_id, 'publicacao_ano', $ano > 0 ? (string) $ano : date_i18n( 'Y' ) );
    }
    if ( isset( $_POST['publicacao_tipo'] ) ) {
        $tipos_validos = array(
            'Artigo de Periódico',
            'Tese',
            'Dissertação',
            'Livro',
            'Capítulo de Livro',
            'Artigo de Evento',
            'Patente',
        );
        $tipo = sanitize_text_field( wp_unslash( $_POST['publicacao_tipo'] ) );
        if ( ! in_array( $tipo, $tipos_validos, true ) ) {
            $tipo = 'Artigo de Periódico';
        }
        update_post_meta( $post_id, 'publicacao_tipo', $tipo );
    }
    if ( isset( $_POST['publicacao_url'] ) ) {
        update_post_meta( $post_id, 'publicacao_url', esc_url_raw( wp_unslash( $_POST['publicacao_url'] ) ) );
    }
}
add_action( 'save_post', 'cromatografia_salvar_dados_publicacao' );

function cromatografia_salvar_dados_equipamento( $post_id ) {
    if ( ! isset( $_POST['equipamento_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['equipamento_nonce'] ) ), 'salvar_dados_equipamento' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( wp_is_post_revision( $post_id ) || get_post_type( $post_id ) !== 'equipamento' ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['equipamento_descricao'] ) ) {
        remove_action( 'save_post', 'cromatografia_salvar_dados_equipamento' );
        wp_update_post(
            array(
                'ID'           => $post_id,
                'post_excerpt' => sanitize_textarea_field( wp_unslash( $_POST['equipamento_descricao'] ) ),
            )
        );
        add_action( 'save_post', 'cromatografia_salvar_dados_equipamento' );
    }
}
add_action( 'save_post', 'cromatografia_salvar_dados_equipamento' );

/* ============================================================================
   COLUNAS AUXILIARES NO PAINEL ADMIN
   ============================================================================ */

add_filter(
    'manage_publicacao_posts_columns',
    function ( $columns ) {
        $nova = array();
        foreach ( $columns as $key => $label ) {
            $nova[ $key ] = $label;
            if ( $key === 'title' ) {
                $nova['publicacao_ano']  = 'Ano';
                $nova['publicacao_tipo'] = 'Tipo';
            }
        }
        return $nova;
    }
);

add_action(
    'manage_publicacao_posts_custom_column',
    function ( $column, $post_id ) {
        if ( $column === 'publicacao_ano' ) {
            echo esc_html( get_post_meta( $post_id, 'publicacao_ano', true ) ?: '—' );
        } elseif ( $column === 'publicacao_tipo' ) {
            echo esc_html( get_post_meta( $post_id, 'publicacao_tipo', true ) ?: '—' );
        }
    },
    10,
    2
);

add_filter(
    'manage_livro_posts_columns',
    function ( $columns ) {
        $nova = array();
        foreach ( $columns as $key => $label ) {
            $nova[ $key ] = $label;
            if ( $key === 'title' ) {
                $nova['livro_ano'] = 'Ano';
                $nova['livro_url'] = 'Link';
            }
        }
        return $nova;
    }
);

add_action(
    'manage_livro_posts_custom_column',
    function ( $column, $post_id ) {
        if ( $column === 'livro_ano' ) {
            echo esc_html( get_post_meta( $post_id, 'livro_ano', true ) ?: '—' );
        } elseif ( $column === 'livro_url' ) {
            $url = get_post_meta( $post_id, 'livro_url', true );
            if ( ! empty( $url ) ) {
                echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">Abrir</a>';
            } else {
                echo '—';
            }
        }
    },
    10,
    2
);

/* ============================================================================
   HELPERS DE CONSULTA COM FALLBACK AUTOMÁTICO
   (Exibe dados do painel WP assim que cadastrados; se vazio, mantém os padrão)
   ============================================================================ */

/**
 * Retorna livros cadastrados no CPT 'livro' ou o array de fallback.
 */
function cromatografia_get_livros( $fallback = array() ) {
    $query = new WP_Query(
        array(
            'post_type'      => 'livro',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => array(
                'menu_order' => 'ASC',
                'date'       => 'DESC',
            ),
            'no_found_rows'  => true,
        )
    );

    if ( ! $query->have_posts() ) {
        return $fallback;
    }

    $itens = array();
    while ( $query->have_posts() ) {
        $query->the_post();
        $thumb_id = get_post_thumbnail_id();
        $itens[]  = array(
            'title'         => get_the_title(),
            'url'           => get_post_meta( get_the_ID(), 'livro_url', true ),
            'attachment_id' => $thumb_id ? (int) $thumb_id : 0,
            'alt'           => get_the_title(),
        );
    }
    wp_reset_postdata();

    return $itens;
}

/**
 * Retorna o mapa ordenado de slugs da taxonomia 'laboratorio' para nomes de exibição.
 */
function cromatografia_get_labs_map() {
    return array(
        'geral'    => 'Geral',
        'croma'    => 'LabCroma',
        'labpoa'   => 'LabPOA',
        'lat'      => 'LAT',
        'lanagua'  => 'Lanagua',
        'labitech' => 'LabItech',
        'lta'      => 'LTA',
    );
}

/**
 * Retorna publicações cadastradas no CPT 'publicacao' para um laboratório (ou 'geral'),
 * ordenadas do ano mais recente para o mais antigo, ou o array de fallback.
 */
function cromatografia_get_publicacoes( $lab_slug, $fallback = array(), $limit = 0 ) {
    $limit = (int) $limit;

    if ( empty( $lab_slug ) ) {
        return $limit > 0 ? array_slice( $fallback, 0, $limit ) : $fallback;
    }

    $query = new WP_Query(
        array(
            'post_type'      => 'publicacao',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'laboratorio',
                    'field'    => 'slug',
                    'terms'    => $lab_slug,
                ),
            ),
            'no_found_rows'  => true,
        )
    );

    if ( ! $query->have_posts() ) {
        return $limit > 0 ? array_slice( $fallback, 0, $limit ) : $fallback;
    }

    $itens = array();
    while ( $query->have_posts() ) {
        $query->the_post();
        $itens[] = array(
            'year'  => get_post_meta( get_the_ID(), 'publicacao_ano', true ) ?: get_the_date( 'Y' ),
            'type'  => get_post_meta( get_the_ID(), 'publicacao_tipo', true ) ?: 'Artigo de Periódico',
            'title' => get_the_title(),
            'url'   => get_post_meta( get_the_ID(), 'publicacao_url', true ),
        );
    }
    wp_reset_postdata();

    usort(
        $itens,
        function ( $a, $b ) {
            return (int) $b['year'] <=> (int) $a['year'];
        }
    );

    return $limit > 0 ? array_slice( $itens, 0, $limit ) : $itens;
}

/**
 * Retorna a lista consolidada de publicações padrão de todos os laboratórios e do grupo.
 */
function cromatografia_get_fallback_publicacoes_consolidadas() {
    $itens = array(
        // Geral (Home) + LAT compartilhada (2025)
        array(
            'year'  => '2025',
            'type'  => 'Tese',
            'title' => 'Emissões veiculares: uma abordagem rápida e eficiente para a determinação de H2, CO, CH4 e CO2 por GC-BID e de BTEX por SPME-GC-BID',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/79780',
            'labs'  => array( 'geral', 'lat' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'The impact of chronic and acute problems on sea turtles: The consequences of the oil spill and ingestion of anthropogenic debris on the tropical semi-arid coast of Ceará, Brazil',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/77466',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Climatic regionalization and rainfed agricultural production in the state of Maranhão, Brazil',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/74377',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2022',
            'type'  => 'Artigo de Periódico',
            'title' => 'A physical study to explain response differences between the BID and FID detectors for PAHs and pesticides',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/69386',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2021',
            'type'  => 'Artigo de Periódico',
            'title' => 'Integrated UPLC-HRMS, chemometric tools, and metabolomic analysis of forage palm (Opuntia spp. and Nopalea spp.) to define biomarkers associated with non-susceptibility to Carmine Cochineal (Dactylopius opuntiae)',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/69388',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2020',
            'type'  => 'Livro',
            'title' => 'Adsorção: aspectos teóricos e aplicações ambientais',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/10267',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2019',
            'type'  => 'Artigo de Periódico',
            'title' => 'Zinc ferrite nanoparticles via coprecipitation modified method: glycerol as structure directing and stabilizing agent',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/66846',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2018',
            'type'  => 'Artigo de Evento',
            'title' => 'Remoção de metais tóxicos através dos resíduos de cinzas de lodo de fossa séptica',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/54740',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2017',
            'type'  => 'Artigo de Periódico',
            'title' => 'Strategy for correction of matrix effect on the determination of pesticides in water bodies using SPME-GC-FID',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/61477',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2016',
            'type'  => 'Artigo de Evento',
            'title' => 'Desenvolvimento e validação de metodologia para determinação de interferentes endócrinos em águas superficiais',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/54095',
            'labs'  => array( 'geral' ),
        ),
        array(
            'year'  => '2015',
            'type'  => 'Artigo de Periódico',
            'title' => 'Carbonyl compounds from urban activities and their associated cancer risks: The influence of seasonality on air quality (Fortaleza-Ce, Brazil)',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/72049',
            'labs'  => array( 'geral' ),
        ),
        // LabCroma
        array(
            'year'  => '2025',
            'type'  => 'Artigo de Periódico',
            'title' => 'Metodologia cromatográfica para análise de compostos emergentes em matrizes ambientais',
            'url'   => '',
            'labs'  => array( 'croma' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Desenvolvimento de novo método HPLC-MS para análise de produtos naturais',
            'url'   => '',
            'labs'  => array( 'croma' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Validação de método cromatográfico conforme protocolos internacionais',
            'url'   => '',
            'labs'  => array( 'croma' ),
        ),
        // LabPOA
        array(
            'year'  => '2025',
            'type'  => 'Artigo de Periódico',
            'title' => 'Role of electrode material and current type in the electrochemical conversion of WWTP effluent into carbon-free hydrogen',
            'url'   => 'https://doi.org/10.1016/j.ijhydene.2025.151668',
            'labs'  => array( 'labpoa' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Electrocoagulation cell for the production of hydrogen without carbon emission and simultaneous treatment of textile wastewater',
            'url'   => 'https://doi.org/10.1016/j.ijhydene.2024.03.310',
            'labs'  => array( 'labpoa' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Evaluation of the toxicity of textile effluent treated by electrocoagulation',
            'url'   => 'https://doi.org/10.2166/wpt.2023.049',
            'labs'  => array( 'labpoa' ),
        ),
        array(
            'year'  => '2021',
            'type'  => 'Artigo de Periódico',
            'title' => 'Electrocoagulation/oxidation/flotation by direct pulsed current applied to the removal of antibiotics from Brazilian WWTP effluents',
            'url'   => 'https://doi.org/10.1016/j.electacta.2021.138499',
            'labs'  => array( 'labpoa' ),
        ),
        array(
            'year'  => '2020',
            'type'  => 'Artigo de Periódico',
            'title' => 'Removal of natural organic matter from aqueous solutions using electrocoagulation pulsed current',
            'url'   => 'https://doi.org/10.2166/wst.2020.323',
            'labs'  => array( 'labpoa' ),
        ),
        // LAT
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Análise de BTEX em amostras ambientais por SPME-GC-BID',
            'url'   => '',
            'labs'  => array( 'lat' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Monitoramento de qualidade do ar: detecção de contaminantes traços',
            'url'   => '',
            'labs'  => array( 'lat' ),
        ),
        // Lanagua
        array(
            'year'  => '2025',
            'type'  => 'Artigo de Periódico',
            'title' => 'Metodologia HPLC para monitoramento de qualidade de água potável',
            'url'   => '',
            'labs'  => array( 'lanagua' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Determinação de pesticidas em amostras de água por GC-FID',
            'url'   => '',
            'labs'  => array( 'lanagua' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Análise de traços de poluentes emergentes em águas superficiais',
            'url'   => '',
            'labs'  => array( 'lanagua' ),
        ),
        // LabItech
        array(
            'year'  => '2025',
            'type'  => 'Artigo de Periódico',
            'title' => 'Células eletroquímicas para produção sustentável de hidrogênio',
            'url'   => '',
            'labs'  => array( 'labitech' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Reatores integrados: combinando biotecnologia e eletroquímica',
            'url'   => '',
            'labs'  => array( 'labitech' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Avaliação de sistemas de monitoramento para processos eletroquímicos',
            'url'   => '',
            'labs'  => array( 'labitech' ),
        ),
        // LTA
        array(
            'year'  => '2025',
            'type'  => 'Artigo de Periódico',
            'title' => 'Desenvolvimento de tecnologias analíticas para detecção de contaminantes em matrizes ambientais',
            'url'   => '',
            'labs'  => array( 'lta' ),
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'Estratégias sustentáveis de preparo de amostras aplicadas à química analítica ambiental',
            'url'   => '',
            'labs'  => array( 'lta' ),
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Validação de metodologias cromatográficas de alta precisão para monitoramento de compostos orgânicos',
            'url'   => '',
            'labs'  => array( 'lta' ),
        ),
    );

    usort(
        $itens,
        function ( $a, $b ) {
            return (int) $b['year'] <=> (int) $a['year'];
        }
    );

    return $itens;
}

/**
 * Retorna todas as publicações cadastradas no CPT 'publicacao' (com seus laboratórios),
 * ordenadas do ano mais recente para o mais antigo, ou a lista consolidada de fallback.
 */
function cromatografia_get_todas_publicacoes() {
    $query = new WP_Query(
        array(
            'post_type'      => 'publicacao',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        )
    );

    if ( ! $query->have_posts() ) {
        return cromatografia_get_fallback_publicacoes_consolidadas();
    }

    $itens = array();
    while ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
        $labs    = wp_get_post_terms( $post_id, 'laboratorio', array( 'fields' => 'slugs' ) );
        if ( is_wp_error( $labs ) || empty( $labs ) ) {
            $labs = array( 'geral' );
        }

        $itens[] = array(
            'year'  => get_post_meta( $post_id, 'publicacao_ano', true ) ?: get_the_date( 'Y' ),
            'type'  => get_post_meta( $post_id, 'publicacao_tipo', true ) ?: 'Artigo de Periódico',
            'title' => get_the_title(),
            'url'   => get_post_meta( $post_id, 'publicacao_url', true ) ?: '',
            'labs'  => array_values( $labs ),
        );
    }
    wp_reset_postdata();

    usort(
        $itens,
        function ( $a, $b ) {
            return (int) $b['year'] <=> (int) $a['year'];
        }
    );

    return $itens;
}

/**
 * Retorna equipamentos cadastrados no CPT 'equipamento' para um laboratório,
 * ou o array de fallback.
 */
function cromatografia_get_equipamentos( $lab_slug, $fallback = array() ) {
    if ( empty( $lab_slug ) ) {
        return $fallback;
    }

    $query = new WP_Query(
        array(
            'post_type'      => 'equipamento',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => array(
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ),
            'tax_query'      => array(
                array(
                    'taxonomy' => 'laboratorio',
                    'field'    => 'slug',
                    'terms'    => $lab_slug,
                ),
            ),
            'no_found_rows'  => true,
        )
    );

    if ( ! $query->have_posts() ) {
        return $fallback;
    }

    $itens = array();
    while ( $query->have_posts() ) {
        $query->the_post();
        $thumb_id = get_post_thumbnail_id();
        $itens[]  = array(
            'name'          => get_the_title(),
            'description'   => get_the_excerpt(),
            'attachment_id' => $thumb_id ? (int) $thumb_id : 0,
            'alt'           => get_the_title(),
        );
    }
    wp_reset_postdata();

    return $itens;
}
