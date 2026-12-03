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
    <script>
      (function(){try{var m=localStorage.getItem('cromatografia-mode');if(m==='light'){document.documentElement.setAttribute('data-mode','light');}}catch(e){}})();
    </script>
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?> id="top">
    <?php wp_body_open(); ?>

    <header id="header-div" class="top-bar">
      <div class="top-bar-inner">
        <div id="logoHeader" class="top-bar-brand">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-brand-link">
            <?php if ( ! empty( $page_ctx['logo_header'] ) ) : ?>
              <img
                src="<?php echo esc_url( $brand_uri . $page_ctx['logo_header'] ); ?>"
                alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                class="logo logo-on-light"
              />
              <img
                src="<?php echo esc_url( $brand_uri . ( ! empty( $page_ctx['logo_footer'] ) ? $page_ctx['logo_footer'] : $page_ctx['logo_header'] ) ); ?>"
                alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                class="logo logo-on-dark"
              />
            <?php endif; ?>

            <?php if ( ! empty( $page_ctx['title'] ) ) : ?>
              <span class="site-header-title"><?php echo esc_html( $page_ctx['title'] ); ?></span>
            <?php endif; ?>
          </a>
          <span class="top-bar-divider" aria-hidden="true"></span>
          <span class="top-bar-suite-label">DQAFQ · UFC</span>
        </div>

        <nav id="menuHeader" class="top-bar-nav" aria-label="Menu principal">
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
                    <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>">01 · LabCroma</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>">02 · LabPOA</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>">03 · LAT</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>">04 · Lanagua</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>">05 · LabItech</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>">06 · LTA</a></li>
                  </ul>
                </li>

                <li><a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="<?php echo ( is_page( 'noticias' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">Notícias</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#publicacoes' ) ); ?>">Livros</a></li>
                <li><a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="<?php echo is_page( 'equipe' ) ? 'is-active' : ''; ?>">Equipe</a></li>
              </ul>
              <?php
          }
          ?>
        </nav>

        <div class="top-bar-actions">
          <button
            type="button"
            class="theme-toggle-btn"
            id="theme-toggle"
            aria-label="Alternar tema claro/escuro"
            title="Alternar tema claro/escuro"
          >
            <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <circle cx="12" cy="12" r="4"></circle>
              <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
            </svg>
            <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
          </button>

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
