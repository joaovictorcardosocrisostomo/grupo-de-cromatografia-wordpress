<?php
$page_ctx  = cromatografia_get_page_context();
$brand_uri = get_template_directory_uri() . '/assets/img/brand/';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?php echo esc_attr( $page_ctx['theme'] ); ?>">
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="<?php echo esc_url( $brand_uri . 'favicon.svg' ); ?>" />
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?> id="top">
    <?php wp_body_open(); ?>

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
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Início</a></li>

                <li class="dropdown-pai">
                  <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>" aria-haspopup="true" class="<?php echo ! empty( $page_ctx['is_lab'] ) ? 'is-active' : ''; ?>">
                    Laboratórios <span class="nav-chevron" aria-hidden="true">▾</span>
                  </a>
                  <ul class="dropdown-gaveta">
                    <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>">LabCroma</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>">LabPOA</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>">LAT</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>">Lanagua</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>">LabItech</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>">LTA</a></li>
                  </ul>
                </li>

                <li><a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="<?php echo ( is_page( 'noticias' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">Notícias</a></li>
                <li><a href="<?php echo esc_url( home_url( '/publicacoes' ) ); ?>" class="<?php echo is_page( 'publicacoes' ) ? 'is-active' : ''; ?>">Publicações</a></li>
                <li><a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="<?php echo is_page( 'equipe' ) ? 'is-active' : ''; ?>">Equipe</a></li>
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
