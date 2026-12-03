<?php
$page_ctx = cromatografia_get_page_context();
$brand_uri = get_template_directory_uri() . '/assets/img/brand/';
?>
    <footer>
      <div id="footer-div">
        <?php if ( ! empty( $page_ctx['logo_footer'] ) ) : ?>
          <div class="footer-container">
            <img
              src="<?php echo esc_url( $brand_uri . $page_ctx['logo_footer'] ); ?>"
              alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
              loading="lazy"
            />
          </div>
        <?php else : ?>
          <div class="footer-logos">
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-labitech-branco.svg' ); ?>" alt="Logo LabItech" loading="lazy" /></div>
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-lanagua-branco.svg' ); ?>" alt="Logo Lanagua" loading="lazy" /></div>
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-labpoa-branco.svg' ); ?>" alt="Logo LabPOA" loading="lazy" /></div>
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-labcroma-branco.svg' ); ?>" alt="Logo LabCroma" loading="lazy" /></div>
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-lat-branco.svg' ); ?>" alt="Logo LAT" loading="lazy" /></div>
            <div class="logo"><img src="<?php echo esc_url( $brand_uri . 'logo-lta-branco.png' ); ?>" alt="Logo LTA" loading="lazy" /></div>
          </div>
        <?php endif; ?>

        <div class="footer-container">
          <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Grupo de Cromatografia — UFC. Todos os direitos reservados.</p>
        </div>

        <div class="footer-container">
          <img
            src="<?php echo esc_url( $brand_uri . 'ufc-logo.svg' ); ?>"
            alt="Universidade Federal do Ceará (UFC)"
            class="logo-ufc"
            loading="lazy"
          />
        </div>
      </div>
    </footer>

    <div>
      <a href="#top" class="devolta" aria-label="Retornar ao topo">
        <img
          src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/icons/arrow-down.svg' ); ?>"
          alt=""
          role="presentation"
        />
      </a>
    </div>

    <?php wp_footer(); ?>
  </body>
</html>
