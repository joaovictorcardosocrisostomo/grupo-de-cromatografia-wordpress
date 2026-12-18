<?php
// Impede acesso direto ao arquivo fora do WordPress
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Retorna a versão de um asset local baseada na data de modificação (cache busting).
 */
function cromatografia_asset_version( $relative_path ) {
    $full_path = get_template_directory() . '/' . ltrim( $relative_path, '/' );
    return file_exists( $full_path ) ? (string) filemtime( $full_path ) : '1.0';
}

/**
 * Carrega estilos e scripts do tema.
 */
function carregar_scripts_cromatografia() {
    // 1. Fontes Google (Plus Jakarta Sans nos títulos + DM Sans para leitura)
    wp_enqueue_style(
        'cromatografia-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap',
        array(),
        null
    );

    // 2. Estilos principais
    wp_enqueue_style(
        'temas-style',
        get_template_directory_uri() . '/assets/css/temas.css',
        array( 'cromatografia-fonts' ),
        cromatografia_asset_version( 'assets/css/temas.css' )
    );
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array( 'temas-style' ),
        cromatografia_asset_version( 'assets/css/style.css' )
    );

    // 3. Script global (menu, busca, filtros e scroll UX) carregado com defer no rodapé
    wp_enqueue_script(
        'menu-script',
        get_template_directory_uri() . '/assets/js/script-menu.js',
        array(),
        cromatografia_asset_version( 'assets/js/script-menu.js' ),
        array(
            'in_footer' => true,
            'strategy'  => 'defer',
        )
    );
}
add_action( 'wp_enqueue_scripts', 'carregar_scripts_cromatografia' );

/**
 * Remove scripts de emojis e metadados legados do cabeçalho do WordPress.
 */
function cromatografia_otimizar_wp_head() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'emoji_svg_url', '__return_false' );

    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'rel_canonical' );
}
add_action( 'init', 'cromatografia_otimizar_wp_head' );

/**
 * Remove CSS inline de blocos Gutenberg nas páginas de template customizado do tema,
 * preservando-o em posts individuais e páginas genéricas editáveis no editor.
 */
function cromatografia_limpar_estilos_blocos() {
    $is_custom_template = is_front_page()
        || is_page( array( 'croma', 'labpoa', 'lat', 'lanagua', 'labitech', 'lta', 'noticias', 'publicacoes', 'equipe' ) )
        || is_404();

    if ( ! $is_custom_template ) {
        return;
    }

    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'classic-theme-styles' );
    wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'cromatografia_limpar_estilos_blocos', 100 );

/**
 * Habilita recursos essenciais do WordPress.
 */
function cromatografia_config() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support(
        'html5',
        array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
    );

    register_nav_menus(
        array(
            'primary' => 'Menu Principal',
        )
    );
}
add_action( 'after_setup_theme', 'cromatografia_config' );

/**
 * Centraliza tema visual, logos, metadados SEO e título do cabeçalho/rodapé conforme a rota atual.
 */
function cromatografia_get_page_context() {
    $assets_uri    = get_template_directory_uri() . '/assets/img/';
    $default_title = 'Grupo de Cromatografia — UFC | Cromatografia e Pesquisa Ambiental';

    $context = array(
        'theme'       => 'dark-blue',
        'logo_header' => '',
        'logo_footer' => '',
        'logo_alt'    => 'Grupo de Cromatografia',
        'title'       => 'Grupo de Cromatografia',
        'subtitle'    => 'UFC · DQAFQ',
        'watermark'   => 'Grupo de Cromatografia',
        'description' => 'Grupo de Cromatografia da UFC: metodologias analíticas avançadas, tratamento de águas e efluentes, produção científica aberta e formação acadêmica.',
        'seo_title'       => is_front_page() ? $default_title : '',
        'og_image'        => $assets_uri . 'brand/og-grupo-cromatografia.jpg',
        'og_image_width'  => 1200,
        'og_image_height' => 630,
        'og_image_alt'    => 'Grupo de Cromatografia — Universidade Federal do Ceará (UFC)',
        'favicon'         => 'favicon.svg',
        'lab_full_name'   => '',
        'is_lab'          => false,
    );

    if ( is_page( 'croma' ) ) {
        $context['theme']           = 'orange';
        $context['logo_header']     = 'logo-labcroma-colorido.svg';
        $context['logo_footer']     = 'logotipo-labcroma-branco.svg';
        $context['logo_alt']        = 'Logo LabCroma';
        $context['title']           = 'LabCroma';
        $context['subtitle']        = 'Laboratório de Cromatografia';
        $context['watermark']       = 'LabCroma · UFC';
        $context['description']     = 'LabCroma (UFC): pesquisa e desenvolvimento de métodos por cromatografia gasosa (CG-MS, CG-BID e CG-FID) e preparo de amostras ambientais.';
        $context['seo_title']       = 'LabCroma — Laboratório de Cromatografia | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/gc-ms.jpg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Equipamento GC-MS do LabCroma (UFC)';
        $context['favicon']         = 'logo-labcroma-colorido.svg';
        $context['lab_full_name']   = 'LabCroma — Laboratório de Cromatografia';
        $context['is_lab']          = true;
    } elseif ( is_page( 'labitech' ) ) {
        $context['theme']           = 'green';
        $context['logo_header']     = 'logo-labitech-colorido.svg';
        $context['logo_footer']     = 'logotipo-labitech-branco.svg';
        $context['logo_alt']        = 'Logo LabItech';
        $context['title']           = 'LabItech';
        $context['subtitle']        = 'Tecnologias Renováveis';
        $context['watermark']       = 'LabItech · UFC';
        $context['description']     = 'LabItech (UFC): inovação em protótipos eletrolíticos, automação de processos, energias renováveis e geração de hidrogênio de baixa emissão.';
        $context['seo_title']       = 'LabItech — Tecnologias Renováveis | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/impressorhorizontal.jpeg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Impressora 3D e prototipagem do LabItech (UFC)';
        $context['favicon']         = 'logo-labitech-colorido.svg';
        $context['lab_full_name']   = 'LabItech — Laboratório de Inovação em Tecnologias Renováveis';
        $context['is_lab']          = true;
    } elseif ( is_page( 'lanagua' ) ) {
        $context['theme']           = 'light-blue';
        $context['logo_header']     = 'logo-lanagua-colorido.svg';
        $context['logo_footer']     = 'logotipo-lanagua-branco.svg';
        $context['logo_alt']        = 'Logo Lanagua';
        $context['title']           = 'Lanagua';
        $context['subtitle']        = 'Análise de Água';
        $context['watermark']       = 'Lanagua · UFC';
        $context['description']     = 'Lanagua (UFC): processos de adsorção, cromatografia de íons e monitoramento químico de qualidade da água e poluição atmosférica.';
        $context['seo_title']       = 'Lanagua — Laboratório de Análise de Água | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/uvvishorizontal.jpeg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Espectrofotômetro UV-Vis do Lanagua (UFC)';
        $context['favicon']         = 'logo-lanagua-colorido.svg';
        $context['lab_full_name']   = 'Lanagua — Laboratório de Análise de Água';
        $context['is_lab']          = true;
    } elseif ( is_page( 'lat' ) ) {
        $context['theme']           = 'red';
        $context['logo_header']     = 'logo-lat-colorido.svg';
        $context['logo_footer']     = 'logotipo-lat-branco.svg';
        $context['logo_alt']        = 'Logo LAT';
        $context['title']           = 'LAT';
        $context['subtitle']        = 'Análise de Traços';
        $context['watermark']       = 'LAT · UFC';
        $context['description']     = 'LAT (UFC): detecção de contaminantes emergentes, pesticidas, HPAs e metais pesados em níveis ultrabaixos por HPLC e FAAS.';
        $context['seo_title']       = 'LAT — Laboratório de Análise de Traços | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/absorlathorizontal.jpeg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Espectrômetro FAAS do LAT (UFC)';
        $context['favicon']         = 'logo-lat-colorido.svg';
        $context['lab_full_name']   = 'LAT — Laboratório de Análise de Traços';
        $context['is_lab']          = true;
    } elseif ( is_page( 'labpoa' ) ) {
        $context['theme']           = 'dark-blue';
        $context['logo_header']     = 'logotipo-labpoa-colorido.svg';
        $context['logo_footer']     = 'logotipo-labpoa-branco.svg';
        $context['logo_alt']        = 'Logo LabPOA';
        $context['title']           = '';
        $context['subtitle']        = 'Processos Oxidativos Avançados';
        $context['watermark']       = 'LabPOA · UFC';
        $context['description']     = 'LabPOA (UFC): processos oxidativos avançados e técnicas eletroquímicas para tratamento de efluentes e produção de hidrogênio livre de carbono.';
        $context['seo_title']       = 'LabPOA — Processos Oxidativos Avançados | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/toc.jpg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Analisador de Carbono Orgânico Total do LabPOA (UFC)';
        $context['favicon']         = 'logo-labpoa-colorido.svg';
        $context['lab_full_name']   = 'LabPOA — Laboratório de Processos Oxidativos Avançados';
        $context['is_lab']          = true;
    } elseif ( is_page( 'lta' ) ) {
        $context['theme']           = 'teal';
        $context['logo_header']     = 'logotipo-lta-colorido.png';
        $context['logo_footer']     = 'logotipo-lta-branco.png';
        $context['logo_alt']        = 'Logo LTA — Laboratório de Tecnologias Analíticas';
        $context['title']           = '';
        $context['subtitle']        = 'Tecnologias Analíticas';
        $context['watermark']       = 'LTA · UFC';
        $context['description']     = 'LTA (UFC): desenvolvimento e validação de metodologias analíticas sustentáveis por HPLC-DAD e técnicas modernas de preparo de amostras.';
        $context['seo_title']       = 'LTA — Laboratório de Tecnologias Analíticas | Grupo de Cromatografia (UFC)';
        $context['og_image']        = $assets_uri . 'labs/lta-lab.jpg';
        $context['og_image_width']  = 0;
        $context['og_image_height'] = 0;
        $context['og_image_alt']    = 'Bancada do Laboratório de Tecnologias Analíticas (LTA — UFC)';
        $context['favicon']         = 'favicon-lta.png';
        $context['lab_full_name']   = 'LTA — Laboratório de Tecnologias Analíticas';
        $context['is_lab']          = true;
    } elseif ( is_singular( 'post' ) ) {
        $post_id                = get_queried_object_id();
        $context['title']       = 'Notícias';
        $context['watermark']   = 'Divulgação Científica';
        $context['seo_title']   = get_the_title( $post_id ) . ' | Grupo de Cromatografia (UFC)';
        $resumo                 = has_excerpt( $post_id )
            ? wp_strip_all_tags( get_post_field( 'post_excerpt', $post_id ) )
            : wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
        if ( ! empty( $resumo ) ) {
            $context['description'] = wp_trim_words( $resumo, 26, '...' );
        }
        $thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
        if ( ! empty( $thumb_url ) ) {
            $context['og_image']        = $thumb_url;
            $context['og_image_width']  = 0;
            $context['og_image_height'] = 0;
            $context['og_image_alt']    = get_the_title( $post_id );
        }
    } elseif ( is_page( 'noticias' ) ) {
        $context['title']       = 'Notícias';
        $context['watermark']   = 'Divulgação Científica';
        $context['description'] = 'Notícias, divulgação científica, defesas e eventos acadêmicos do Grupo de Cromatografia da UFC.';
        $context['seo_title']   = 'Notícias | Grupo de Cromatografia (UFC)';
    } elseif ( is_page( 'publicacoes' ) ) {
        $context['title']       = 'Publicações';
        $context['watermark']   = 'Produção Científica';
        $context['description'] = 'Acervo completo de artigos científicos, teses, dissertações e livros publicados pelo Grupo de Cromatografia da UFC.';
        $context['seo_title']   = 'Publicações Científicas | Grupo de Cromatografia (UFC)';
    } elseif ( is_page( 'equipe' ) ) {
        $context['title']       = 'Equipe';
        $context['watermark']   = 'Pesquisadores · UFC';
        $context['description'] = 'Coordenadores, pesquisadores, doutorandos, mestrandos, estudantes de iniciação científica e egressos do Grupo de Cromatografia da UFC.';
        $context['seo_title']   = 'Equipe e Pesquisadores | Grupo de Cromatografia (UFC)';
    } elseif ( is_404() ) {
        $context['seo_title']   = 'Página não encontrada | Grupo de Cromatografia (UFC)';
    }

    return $context;
}

/**
 * Aplica títulos de documento otimizados para SEO nas rotas próprias do tema.
 */
function cromatografia_document_title( $title ) {
    $page_ctx = cromatografia_get_page_context();
    if ( ! empty( $page_ctx['seo_title'] ) ) {
        return $page_ctx['seo_title'];
    }
    return $title;
}
add_filter( 'pre_get_document_title', 'cromatografia_document_title', 20 );

/**
 * Retorna a URL canônica da página atual.
 */
function cromatografia_get_canonical_url() {
    if ( is_front_page() ) {
        return home_url( '/' );
    }
    if ( is_singular() ) {
        $permalink = get_permalink( get_queried_object_id() );
        if ( ! empty( $permalink ) ) {
            return $permalink;
        }
    }
    global $wp;
    $request = isset( $wp->request ) ? $wp->request : '';
    return home_url( user_trailingslashit( $request ) );
}

/**
 * Emite dados estruturados JSON-LD (Schema.org WebSite, ResearchOrganization e NewsArticle).
 */
function cromatografia_render_json_ld() {
    if ( is_404() ) {
        return;
    }

    $page_ctx      = cromatografia_get_page_context();
    $site_url      = trailingslashit( home_url( '/' ) );
    $website_id    = $site_url . '#website';
    $org_id        = $site_url . '#organization';
    $canonical_url = cromatografia_get_canonical_url();
    $logo_url      = get_template_directory_uri() . '/assets/img/brand/logotipo-labpoa-colorido.svg';

    $graph = array(
        array(
            '@type'         => 'WebSite',
            '@id'           => $website_id,
            'url'           => $site_url,
            'name'          => 'Grupo de Cromatografia — UFC',
            'alternateName' => array(
                'Grupo de Cromatografia',
                'Grupo de Cromatografia UFC',
            ),
            'inLanguage'    => 'pt-BR',
            'publisher'     => array( '@id' => $org_id ),
        ),
        array(
            '@type'              => 'ResearchOrganization',
            '@id'                => $org_id,
            'name'               => 'Grupo de Cromatografia — Universidade Federal do Ceará (UFC)',
            'alternateName'      => 'Grupo de Cromatografia UFC',
            'url'                => $site_url,
            'logo'               => $logo_url,
            'email'              => 'laboratoriopoaufc@ufc.com.br',
            'parentOrganization' => array(
                '@type' => 'CollegeOrUniversity',
                'name'  => 'Universidade Federal do Ceará (UFC)',
                'url'   => 'https://www.ufc.br/',
            ),
            'address'            => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Campus do Pici, Bloco 939 — Departamento de Química Analítica e Físico-Química',
                'addressLocality' => 'Fortaleza',
                'addressRegion'   => 'CE',
                'postalCode'      => '60440-900',
                'addressCountry'  => 'BR',
            ),
            'department'         => array(
                array( '@type' => 'ResearchOrganization', 'name' => 'LabCroma — Laboratório de Cromatografia', 'url' => home_url( '/croma/' ) ),
                array( '@type' => 'ResearchOrganization', 'name' => 'LabPOA — Laboratório de Processos Oxidativos Avançados', 'url' => home_url( '/labpoa/' ) ),
                array( '@type' => 'ResearchOrganization', 'name' => 'LAT — Laboratório de Análise de Traços', 'url' => home_url( '/lat/' ) ),
                array( '@type' => 'ResearchOrganization', 'name' => 'Lanagua — Laboratório de Análise de Água', 'url' => home_url( '/lanagua/' ) ),
                array( '@type' => 'ResearchOrganization', 'name' => 'LabItech — Laboratório de Inovação em Tecnologias Renováveis', 'url' => home_url( '/labitech/' ) ),
                array( '@type' => 'ResearchOrganization', 'name' => 'LTA — Laboratório de Tecnologias Analíticas', 'url' => home_url( '/lta/' ) ),
            ),
        ),
    );

    if ( ! empty( $page_ctx['is_lab'] ) && ! empty( $page_ctx['lab_full_name'] ) ) {
        $lab_logo_file = ! empty( $page_ctx['logo_header'] ) ? $page_ctx['logo_header'] : $page_ctx['favicon'];
        $lab_logo_url  = get_template_directory_uri() . '/assets/img/brand/' . $lab_logo_file;
        $graph[]       = array(
            '@type'       => 'WebPage',
            '@id'         => $canonical_url . '#webpage',
            'url'         => $canonical_url,
            'name'        => $page_ctx['seo_title'],
            'description' => $page_ctx['description'],
            'inLanguage'  => 'pt-BR',
            'isPartOf'    => array( '@id' => $website_id ),
            'about'       => array(
                '@type'              => 'ResearchOrganization',
                'name'               => $page_ctx['lab_full_name'],
                'alternateName'      => $page_ctx['watermark'],
                'url'                => $canonical_url,
                'logo'               => $lab_logo_url,
                'image'              => $page_ctx['og_image'],
                'parentOrganization' => array( '@id' => $org_id ),
            ),
        );
    }

    if ( is_singular( 'post' ) ) {
        $post_id = get_queried_object_id();
        $graph[] = array(
            '@type'            => 'NewsArticle',
            'headline'         => get_the_title( $post_id ),
            'description'      => $page_ctx['description'],
            'datePublished'    => get_the_date( DATE_W3C, $post_id ),
            'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
            'image'            => array( $page_ctx['og_image'] ),
            'mainEntityOfPage' => $canonical_url,
            'publisher'        => array( '@id' => $org_id ),
        );
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'cromatografia_render_json_ld', 20 );

/**
 * Retorna a URL da imagem de fallback para cards de notícias sem imagem destacada.
 */
function cromatografia_news_fallback_image() {
    return get_template_directory_uri() . '/assets/img/brand/logotipo-labpoa-colorido.svg';
}

// Módulos de Custom Post Types (Membros, Livros, Publicações e Equipamentos)
require_once get_template_directory() . '/inc/cpt-membros.php';
require_once get_template_directory() . '/inc/cpt-conteudo.php';

// A importação em massa de membros fica em tools/importação.php (fora do tema carregado pelo WP).
