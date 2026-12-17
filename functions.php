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

    // 3. Script global (menu, busca, filtro de notícias, scroll UX)
    wp_enqueue_script(
        'menu-script',
        get_template_directory_uri() . '/assets/js/script-menu.js',
        array(),
        cromatografia_asset_version( 'assets/js/script-menu.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'carregar_scripts_cromatografia' );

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
 * Centraliza tema visual, logos e título do cabeçalho/rodapé conforme a rota atual.
 */
function cromatografia_get_page_context() {
    $context = array(
        'theme'       => 'dark-blue',
        'logo_header' => '',
        'logo_footer' => '',
        'logo_alt'    => 'Grupo de Cromatografia',
        'title'       => 'Grupo de Cromatografia',
        'subtitle'    => 'UFC · DQAFQ',
        'watermark'   => 'Grupo de Cromatografia',
        'is_lab'      => false,
    );

    if ( is_page( 'croma' ) ) {
        $context['theme']       = 'orange';
        $context['logo_header'] = 'logo-labcroma-colorido.svg';
        $context['logo_footer'] = 'logotipo-labcroma-branco.svg';
        $context['logo_alt']    = 'Logo LabCroma';
        $context['title']       = 'LabCroma';
        $context['subtitle']    = 'Laboratório de Cromatografia';
        $context['watermark']   = 'LabCroma · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'labitech' ) ) {
        $context['theme']       = 'green';
        $context['logo_header'] = 'logo-labitech-colorido.svg';
        $context['logo_footer'] = 'logotipo-labitech-branco.svg';
        $context['logo_alt']    = 'Logo LabItech';
        $context['title']       = 'LabItech';
        $context['subtitle']    = 'Tecnologias Renováveis';
        $context['watermark']   = 'LabItech · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'lanagua' ) ) {
        $context['theme']       = 'light-blue';
        $context['logo_header'] = 'logo-lanagua-colorido.svg';
        $context['logo_footer'] = 'logotipo-lanagua-branco.svg';
        $context['logo_alt']    = 'Logo Lanagua';
        $context['title']       = 'Lanagua';
        $context['subtitle']    = 'Análise de Água';
        $context['watermark']   = 'Lanagua · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'lat' ) ) {
        $context['theme']       = 'red';
        $context['logo_header'] = 'logo-lat-colorido.svg';
        $context['logo_footer'] = 'logotipo-lat-branco.svg';
        $context['logo_alt']    = 'Logo LAT';
        $context['title']       = 'LAT';
        $context['subtitle']    = 'Análise de Traços';
        $context['watermark']   = 'LAT · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'labpoa' ) ) {
        $context['theme']       = 'dark-blue';
        $context['logo_header'] = 'logotipo-labpoa-colorido.svg';
        $context['logo_footer'] = 'logotipo-labpoa-branco.svg';
        $context['logo_alt']    = 'Logo LabPOA';
        $context['title']       = '';
        $context['subtitle']    = 'Processos Oxidativos Avançados';
        $context['watermark']   = 'LabPOA · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'lta' ) ) {
        $context['theme']       = 'teal';
        $context['logo_header'] = 'logotipo-lta-colorido.png';
        $context['logo_footer'] = 'logotipo-lta-branco.png';
        $context['logo_alt']    = 'Logo LTA — Laboratório de Tecnologias Analíticas';
        $context['title']       = '';
        $context['subtitle']    = 'Tecnologias Analíticas';
        $context['watermark']   = 'LTA · UFC';
        $context['is_lab']      = true;
    } elseif ( is_page( 'noticias' ) || is_singular( 'post' ) ) {
        $context['title']     = 'Notícias';
        $context['watermark'] = 'Divulgação Científica';
    } elseif ( is_page( 'publicacoes' ) ) {
        $context['title']     = 'Publicações';
        $context['watermark'] = 'Produção Científica';
    } elseif ( is_page( 'equipe' ) ) {
        $context['title']     = 'Equipe';
        $context['watermark'] = 'Pesquisadores · UFC';
    }

    return $context;
}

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
