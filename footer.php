<?php
$page_ctx  = cromatografia_get_page_context();
$brand_uri = get_template_directory_uri() . '/assets/img/brand/';
?>
    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-top">
          <div class="footer-brand-col">
            <?php if ( ! empty( $page_ctx['logo_footer'] ) ) : ?>
              <img
                src="<?php echo esc_url( $brand_uri . $page_ctx['logo_footer'] ); ?>"
                alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                class="footer-main-logo"
                loading="lazy"
              />
            <?php else : ?>
              <p class="footer-brand-title">Grupo de Cromatografia</p>
            <?php endif; ?>
            <p class="footer-brand-desc">
              Departamento de Química Analítica e Físico-Química — Universidade Federal do Ceará (Campus do Pici, Bloco 939, Fortaleza-CE).
            </p>
          </div>

          <div class="footer-links-col">
            <h3 class="footer-col-title">Laboratórios</h3>
            <ul class="footer-links-list">
              <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>">LabPOA</a></li>
              <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>">LabCroma</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>">LAT</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>">Lanagua</a></li>
              <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>">LabItech</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>">LTA</a></li>
            </ul>
          </div>

          <div class="footer-links-col">
            <h3 class="footer-col-title">Navegação</h3>
            <ul class="footer-links-list">
              <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a></li>
              <li><a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Notícias</a></li>
              <li><a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>">Equipe e Alumni</a></li>
              <li><a href="<?php echo esc_url( home_url( '/#publicacoes' ) ); ?>">Livros e Publicações</a></li>
              <li><a href="https://repositorio.ufc.br/" target="_blank" rel="noopener noreferrer">Repositório UFC ↗</a></li>
            </ul>
          </div>

          <div class="footer-ufc-col">
            <img
              src="<?php echo esc_url( $brand_uri . 'ufc-logo.svg' ); ?>"
              alt="Universidade Federal do Ceará (UFC)"
              class="logo-ufc"
              loading="lazy"
            />
          </div>
        </div>

        <div class="footer-logos-bar">
          <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="footer-lab-badge" aria-label="LabItech">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labitech-branco.svg' ); ?>" alt="Logo LabItech" loading="lazy" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="footer-lab-badge" aria-label="Lanagua">
            <img src="<?php echo esc_url( $brand_uri . 'logo-lanagua-branco.svg' ); ?>" alt="Logo Lanagua" loading="lazy" />
          </a>
          <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="footer-lab-badge" aria-label="LabPOA">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labpoa-branco.svg' ); ?>" alt="Logo LabPOA" loading="lazy" />
          </a>
          <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="footer-lab-badge" aria-label="LabCroma">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labcroma-branco.svg' ); ?>" alt="Logo LabCroma" loading="lazy" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="footer-lab-badge" aria-label="LAT">
            <img src="<?php echo esc_url( $brand_uri . 'logo-lat-branco.svg' ); ?>" alt="Logo LAT" loading="lazy" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="footer-lab-badge" aria-label="LTA">
            <img src="<?php echo esc_url( $brand_uri . 'logo-lta-branco.png' ); ?>" alt="Logo LTA" loading="lazy" />
          </a>
        </div>

        <div class="footer-bottom">
          <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Grupo de Cromatografia — Universidade Federal do Ceará. Todos os direitos reservados.</p>
        </div>
      </div>
    </footer>

    <a href="#top" class="devolta" aria-label="Retornar ao topo">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"></polyline>
      </svg>
    </a>

    <?php wp_footer(); ?>
  </body>
</html>
