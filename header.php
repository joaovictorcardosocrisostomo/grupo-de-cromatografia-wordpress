<?php
$page_ctx = cromatografia_get_page_context();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?php echo esc_attr( $page_ctx['theme'] ); ?>">
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/brand/favicon.svg' ); ?>" />
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?> id="top">
    <?php wp_body_open(); ?>

    <header id="header-div">
      <div class="container">
        <div class="header-content">
          <div id="logoHeader">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-brand-link">
              <?php if ( ! empty( $page_ctx['logo_header'] ) ) : ?>
                <img
                  src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/brand/' . $page_ctx['logo_header'] ); ?>"
                  alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                  class="logo"
                />
              <?php else : ?>
                <span class="brand-dot" aria-hidden="true"></span>
              <?php endif; ?>

              <?php if ( ! empty( $page_ctx['title'] ) ) : ?>
                <span class="site-header-title"><?php echo esc_html( $page_ctx['title'] ); ?></span>
              <?php endif; ?>
            </a>
          </div>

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

          <nav id="menuHeader" aria-label="Menu principal">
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
                    <a href="<?php echo esc_url( home_url( '/#noticias' ) ); ?>" aria-haspopup="true" class="<?php echo ( is_page( 'noticias' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">
                      Notícias <span class="nav-chevron" aria-hidden="true"></span>
                    </a>
                    <ul class="dropdown-gaveta">
                      <li><a href="<?php echo esc_url( home_url( '/#noticias' ) ); ?>">Recentes</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Todas as notícias</a></li>
                    </ul>
                  </li>

                  <li class="dropdown-pai">
                    <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>" aria-haspopup="true" class="<?php echo ! empty( $page_ctx['is_lab'] ) ? 'is-active' : ''; ?>">
                      Laboratórios <span class="nav-chevron" aria-hidden="true"></span>
                    </a>
                    <ul class="dropdown-gaveta">
                      <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>">LabPOA</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>">LAT</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>">Lanagua</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>">LabCroma</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>">LabItech</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>">LTA</a></li>
                    </ul>
                  </li>

                  <li><a href="<?php echo esc_url( home_url( '/#publicacoes' ) ); ?>">Publicações</a></li>

                  <li class="dropdown-pai">
                    <a href="<?php echo esc_url( home_url( '/#coordenacao' ) ); ?>" aria-haspopup="true" class="<?php echo is_page( 'equipe' ) ? 'is-active' : ''; ?>">
                      Equipe <span class="nav-chevron" aria-hidden="true"></span>
                    </a>
                    <ul class="dropdown-gaveta">
                      <li><a href="<?php echo esc_url( home_url( '/#coordenacao' ) ); ?>">Coordenação</a></li>
                      <li><a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>">Todos os membros</a></li>
                    </ul>
                  </li>
                </ul>
                <?php
            }
            ?>
          </nav>
        </div>
      </div>
    </header>
