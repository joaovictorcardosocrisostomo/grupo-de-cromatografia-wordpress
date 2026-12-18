<?php
$page_ctx      = cromatografia_get_page_context();
$brand_uri     = get_template_directory_uri() . '/assets/img/brand/';
$canonical_url = cromatografia_get_canonical_url();
$og_title      = ! empty( $page_ctx['seo_title'] ) ? $page_ctx['seo_title'] : wp_get_document_title();
$og_type       = is_singular( 'post' ) ? 'article' : 'website';
$favicon_file  = ! empty( $page_ctx['favicon'] ) ? $page_ctx['favicon'] : 'favicon.svg';
$favicon_type  = substr( $favicon_file, -4 ) === '.png' ? 'image/png' : 'image/svg+xml';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?php echo esc_attr( $page_ctx['theme'] ); ?>">
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="google-site-verification" content="mHvQtxtFezjT8CuXZ8GHTAW-gB1FkMJ_qD6Hijg1Ymk" />
    <meta name="description" content="<?php echo esc_attr( $page_ctx['description'] ); ?>" />
    <?php if ( ! is_404() && ! empty( $canonical_url ) ) : ?>
      <link rel="canonical" href="<?php echo esc_url( $canonical_url ); ?>" />
      <meta property="og:url" content="<?php echo esc_url( $canonical_url ); ?>" />
    <?php endif; ?>
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>" />
    <meta property="og:site_name" content="Grupo de Cromatografia — UFC" />
    <meta property="og:title" content="<?php echo esc_attr( $og_title ); ?>" />
    <meta property="og:description" content="<?php echo esc_attr( $page_ctx['description'] ); ?>" />
    <meta property="og:image" content="<?php echo esc_url( $page_ctx['og_image'] ); ?>" />
    <?php if ( ! empty( $page_ctx['og_image_width'] ) && ! empty( $page_ctx['og_image_height'] ) ) : ?>
      <meta property="og:image:type" content="image/jpeg" />
      <meta property="og:image:width" content="<?php echo esc_attr( (string) $page_ctx['og_image_width'] ); ?>" />
      <meta property="og:image:height" content="<?php echo esc_attr( (string) $page_ctx['og_image_height'] ); ?>" />
    <?php endif; ?>
    <?php if ( ! empty( $page_ctx['og_image_alt'] ) ) : ?>
      <meta property="og:image:alt" content="<?php echo esc_attr( $page_ctx['og_image_alt'] ); ?>" />
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo esc_attr( $og_title ); ?>" />
    <meta name="twitter:description" content="<?php echo esc_attr( $page_ctx['description'] ); ?>" />
    <meta name="twitter:image" content="<?php echo esc_url( $page_ctx['og_image'] ); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" type="<?php echo esc_attr( $favicon_type ); ?>" href="<?php echo esc_url( $brand_uri . $favicon_file ); ?>" />
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?> id="top">
    <?php wp_body_open(); ?>
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo principal</a>

    <header id="header-div" class="site-header">
      <div class="site-container site-header-inner">
        <nav id="menuHeader" class="header-nav" aria-label="Menu principal">
          <?php
          if ( has_nav_menu( 'primary' ) ) {
              wp_nav_menu(
                  array(
                      'theme_location' => 'primary',
                      'container'      => false,
                      'menu_class'     => 'menu',
                      'depth'          => 2,
                  )
              );
          } else {
              ?>
              <ul class="menu">
                <li>
                  <a
                    href="<?php echo esc_url( home_url( '/' ) ); ?>"
                    class="<?php echo is_front_page() ? 'is-active' : ''; ?>"
                    <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>
                  >Início</a>
                </li>

                <li class="dropdown-pai">
                  <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>" aria-haspopup="true" class="<?php echo ! empty( $page_ctx['is_lab'] ) ? 'is-active' : ''; ?>">
                    Laboratórios <span class="nav-chevron" aria-hidden="true">▾</span>
                  </a>
                  <ul class="dropdown-gaveta">
                    <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" <?php echo is_page( 'croma' ) ? 'aria-current="page"' : ''; ?>>LabCroma</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" <?php echo is_page( 'labpoa' ) ? 'aria-current="page"' : ''; ?>>LabPOA</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" <?php echo is_page( 'lat' ) ? 'aria-current="page"' : ''; ?>>LAT</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" <?php echo is_page( 'lanagua' ) ? 'aria-current="page"' : ''; ?>>Lanagua</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" <?php echo is_page( 'labitech' ) ? 'aria-current="page"' : ''; ?>>LabItech</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" <?php echo is_page( 'lta' ) ? 'aria-current="page"' : ''; ?>>LTA</a></li>
                  </ul>
                </li>

                <li>
                  <a
                    href="<?php echo esc_url( home_url( '/noticias' ) ); ?>"
                    class="<?php echo ( is_page( 'noticias' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>"
                    <?php echo is_page( 'noticias' ) ? 'aria-current="page"' : ''; ?>
                  >Notícias</a>
                </li>
                <li>
                  <a
                    href="<?php echo esc_url( home_url( '/publicacoes' ) ); ?>"
                    class="<?php echo is_page( 'publicacoes' ) ? 'is-active' : ''; ?>"
                    <?php echo is_page( 'publicacoes' ) ? 'aria-current="page"' : ''; ?>
                  >Publicações</a>
                </li>
                <li>
                  <a
                    href="<?php echo esc_url( home_url( '/equipe' ) ); ?>"
                    class="<?php echo is_page( 'equipe' ) ? 'is-active' : ''; ?>"
                    <?php echo is_page( 'equipe' ) ? 'aria-current="page"' : ''; ?>
                  >Equipe</a>
                </li>
              </ul>
              <?php
          }
          ?>
        </nav>

        <div id="logoHeader" class="header-brand">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-brand-link">
            <?php if ( ! empty( $page_ctx['logo_header'] ) ) : ?>
              <img
                src="<?php echo esc_url( $brand_uri . $page_ctx['logo_header'] ); ?>"
                alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                class="logo"
              />
            <?php endif; ?>

            <?php if ( ! empty( $page_ctx['title'] ) ) : ?>
              <span class="brand-text-stack">
                <span class="site-header-title"><?php echo esc_html( $page_ctx['title'] ); ?></span>
                <?php if ( empty( $page_ctx['logo_header'] ) ) : ?>
                  <span class="site-header-subtitle"><?php echo esc_html( $page_ctx['subtitle'] ); ?></span>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          </a>
        </div>

        <div class="header-utils">
          <a
            href="https://repositorio.ufc.br/"
            target="_blank"
            rel="noopener noreferrer"
            class="header-util-link"
          >
            Repositório UFC ↗
          </a>
          <a href="<?php echo esc_url( home_url( '/#contato-index' ) ); ?>" class="header-util-cta">
            Contato
          </a>

          <button
            type="button"
            class="mobile-menu-btn"
            aria-label="Abrir menu de navegação"
            aria-expanded="false"
            aria-controls="menuHeader"
          >
            <span class="hamburger-lines" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
            </span>
          </button>
        </div>
      </div>
    </header>
