<?php
$brand_uri = get_template_directory_uri() . '/assets/img/brand/';
?>
    <footer class="status-footer">
      <div class="shell-container">
        <div class="footer-grid-bar">
          <div class="footer-meta-left">
            <span class="mono-status">GRUPO DE CROMATOGRAFIA · DQAFQ · UFC</span>
            <span class="mono-sep" aria-hidden="true">·</span>
            <span class="mono-status-muted">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> FORTALEZA-CE</span>
          </div>

          <div class="footer-logos-inline">
            <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="footer-icon-link" title="LabCroma" aria-label="LabCroma">
              <img src="<?php echo esc_url( $brand_uri . 'logo-labcroma-branco.svg' ); ?>" alt="LabCroma" loading="lazy" />
            </a>
            <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="footer-icon-link" title="LabPOA" aria-label="LabPOA">
              <img src="<?php echo esc_url( $brand_uri . 'logo-labpoa-branco.svg' ); ?>" alt="LabPOA" loading="lazy" />
            </a>
            <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="footer-icon-link" title="LAT" aria-label="LAT">
              <img src="<?php echo esc_url( $brand_uri . 'logo-lat-branco.svg' ); ?>" alt="LAT" loading="lazy" />
            </a>
            <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="footer-icon-link" title="Lanagua" aria-label="Lanagua">
              <img src="<?php echo esc_url( $brand_uri . 'logo-lanagua-branco.svg' ); ?>" alt="Lanagua" loading="lazy" />
            </a>
            <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="footer-icon-link" title="LabItech" aria-label="LabItech">
              <img src="<?php echo esc_url( $brand_uri . 'logo-labitech-branco.svg' ); ?>" alt="LabItech" loading="lazy" />
            </a>
            <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="footer-icon-link" title="LTA" aria-label="LTA">
              <img src="<?php echo esc_url( $brand_uri . 'logo-lta-branco.png' ); ?>" alt="LTA" loading="lazy" />
            </a>
            <span class="footer-divider" aria-hidden="true"></span>
            <img
              src="<?php echo esc_url( $brand_uri . 'ufc-logo.svg' ); ?>"
              alt="Universidade Federal do Ceará (UFC)"
              class="logo-ufc"
              loading="lazy"
            />
          </div>
        </div>
      </div>
    </footer>

    <a href="#top" class="devolta" aria-label="Retornar ao topo" title="Topo">↑</a>

    <?php wp_footer(); ?>
  </body>
</html>
