<?php
$page_ctx  = cromatografia_get_page_context();
$brand_uri = get_template_directory_uri() . '/assets/img/brand/';

$footer_news = new WP_Query(
    array(
        'post_type'              => 'post',
        'post_status'            => 'publish',
        'posts_per_page'         => 2,
        'no_found_rows'          => true,
        'update_post_term_cache' => false,
        'ignore_sticky_posts'    => true,
    )
);
?>
    <!-- Faixa 1: Emblemas dos 6 laboratórios -->
    <section class="lab-emblems-strip" aria-label="Laboratórios do Grupo de Cromatografia">
      <div class="site-container">
        <div class="lab-emblems-grid">
          <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="lab-emblem-item" title="LabCroma">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labcroma-colorido.svg' ); ?>" alt="Logo LabCroma" loading="lazy" decoding="async" />
          </a>
          <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="lab-emblem-item" title="LabPOA">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labpoa-colorido.svg' ); ?>" alt="Logo LabPOA" loading="lazy" decoding="async" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="lab-emblem-item" title="LAT">
            <img src="<?php echo esc_url( $brand_uri . 'logo-lat-colorido.svg' ); ?>" alt="Logo LAT" loading="lazy" decoding="async" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="lab-emblem-item" title="Lanagua">
            <img src="<?php echo esc_url( $brand_uri . 'logo-lanagua-colorido.svg' ); ?>" alt="Logo Lanagua" loading="lazy" decoding="async" />
          </a>
          <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="lab-emblem-item" title="LabItech">
            <img src="<?php echo esc_url( $brand_uri . 'logo-labitech-colorido.svg' ); ?>" alt="Logo LabItech" loading="lazy" decoding="async" />
          </a>
          <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="lab-emblem-item" title="LTA">
            <img src="<?php echo esc_url( $brand_uri . 'logotipo-lta-colorido.png' ); ?>" alt="Logo LTA" loading="lazy" decoding="async" />
          </a>
        </div>
      </div>
    </section>

    <!-- Faixa 2: Banner de Contato sobrepondo o topo do rodapé -->
    <div id="contato-index" class="footer-cta-wrap">
      <div class="site-container">
        <div class="footer-cta-band">
          <div class="footer-cta-copy">
            <h2>Entre em Contato</h2>
            <p>
              Departamento de Química Analítica e Físico-Química · Campus do Pici, Bloco 939, CEP 60440-900, Fortaleza-CE ·
              <a href="mailto:laboratoriopoaufc@ufc.com.br">laboratoriopoaufc@ufc.com.br</a>
            </p>
          </div>
          <a
            href="https://maps.app.goo.gl/mKpCmsMdut5kbHBh7"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-white"
          >
            Abrir no Google Maps <span aria-hidden="true">→</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Faixa 3: Rodapé Escuro 4 Colunas -->
    <footer class="site-footer">
      <div class="site-container">
        <div class="footer-columns">
          <div class="footer-col footer-col-brand">
            <?php if ( ! empty( $page_ctx['logo_footer'] ) ) : ?>
              <img
                src="<?php echo esc_url( $brand_uri . $page_ctx['logo_footer'] ); ?>"
                alt="<?php echo esc_attr( $page_ctx['logo_alt'] ); ?>"
                class="footer-brand-logo"
                loading="lazy"
                decoding="async"
              />
            <?php else : ?>
              <p class="footer-brand-heading">Grupo de Cromatografia</p>
            <?php endif; ?>
            <p class="footer-brand-text">
              Centro de pesquisa dedicado ao desenvolvimento de metodologias cromatográficas, análise de traços e tecnologias ambientais sustentáveis na UFC.
            </p>
            <img
              src="<?php echo esc_url( $brand_uri . 'ufc-logo.svg' ); ?>"
              alt="Universidade Federal do Ceará (UFC)"
              class="logo-ufc"
              loading="lazy"
              decoding="async"
            />
          </div>

          <div class="footer-col">
            <h3 class="footer-col-heading">Laboratórios</h3>
            <ul class="footer-nav-list">
              <li><a href="<?php echo esc_url( home_url( '/croma' ) ); ?>">LabCroma</a></li>
              <li><a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>">LabPOA</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lat' ) ); ?>">LAT</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>">Lanagua</a></li>
              <li><a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>">LabItech</a></li>
              <li><a href="<?php echo esc_url( home_url( '/lta' ) ); ?>">LTA</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h3 class="footer-col-heading">Navegação</h3>
            <ul class="footer-nav-list">
              <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a></li>
              <li><a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Notícias</a></li>
              <li><a href="<?php echo esc_url( home_url( '/publicacoes' ) ); ?>">Publicações</a></li>
              <li><a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>">Equipe e Alumni</a></li>
              <li><a href="<?php echo esc_url( home_url( '/#publicacoes' ) ); ?>">Biblioteca de Livros</a></li>
              <li><a href="https://repositorio.ufc.br/" target="_blank" rel="noopener noreferrer">Repositório UFC ↗</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h3 class="footer-col-heading">Notícias Recentes</h3>
            <div class="footer-recent-posts">
              <?php
              if ( $footer_news->have_posts() ) :
                  while ( $footer_news->have_posts() ) :
                      $footer_news->the_post();
                      ?>
                      <a href="<?php the_permalink(); ?>" class="footer-post-item">
                        <span class="footer-post-thumb">
                          <?php
                          if ( has_post_thumbnail() ) {
                              the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
                          } else {
                              echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="" loading="lazy" decoding="async" />';
                          }
                          ?>
                        </span>
                        <span class="footer-post-info">
                          <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                            <?php echo esc_html( get_the_date( 'd M Y' ) ); ?>
                          </time>
                          <strong><?php the_title(); ?></strong>
                        </span>
                      </a>
                      <?php
                  endwhile;
                  wp_reset_postdata();
              else :
                  ?>
                  <p class="footer-empty-note">Nenhuma notícia recente.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="footer-bottom-bar">
          <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Grupo de Cromatografia — Universidade Federal do Ceará (UFC). Todos os direitos reservados.</p>
        </div>
      </div>
    </footer>

    <a href="#top" class="devolta" aria-label="Retornar ao topo" title="Voltar ao topo">↑</a>

    <?php wp_footer(); ?>
  </body>
</html>
