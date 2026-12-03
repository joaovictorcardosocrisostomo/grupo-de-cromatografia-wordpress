<?php get_header(); ?>

    <main>
      <section id="noticias" class="noticias-page-section">
        <div class="noticias-container section-container">
          <?php
          $busca_noticias = new WP_Query(
              array(
                  'post_type'      => 'post',
                  'post_status'    => 'publish',
                  'posts_per_page' => 100,
                  'no_found_rows'  => true,
              )
          );

          $anos_publicados = array();
          if ( ! empty( $busca_noticias->posts ) ) {
              foreach ( $busca_noticias->posts as $post_item ) {
                  $ano = mysql2date( 'Y', $post_item->post_date );
                  if ( $ano && ! in_array( $ano, $anos_publicados, true ) ) {
                      $anos_publicados[] = $ano;
                  }
              }
          }
          ?>

          <div class="page-hero-header">
            <span class="section-eyebrow">Divulgação Científica</span>
            <h1 class="titulo-noticias">Notícias</h1>
            <p class="section-subtitle">Acompanhe novidades, publicações de destaque, eventos e conquistas do Grupo de Cromatografia da UFC.</p>

            <?php if ( ! empty( $anos_publicados ) ) : ?>
              <div class="filter-pills" role="group" aria-label="Filtrar notícias por ano">
                <button type="button" class="filter-btn active" data-filter="all">Todos</button>
                <?php foreach ( $anos_publicados as $ano_filtro ) : ?>
                  <button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $ano_filtro ); ?>">
                    <?php echo esc_html( $ano_filtro ); ?>
                  </button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <?php
          if ( $busca_noticias->have_posts() ) :
              $ano_atual = '';

              while ( $busca_noticias->have_posts() ) :
                  $busca_noticias->the_post();
                  $ano_da_noticia = get_the_date( 'Y' );

                  if ( $ano_da_noticia !== $ano_atual ) {
                      if ( $ano_atual !== '' ) {
                          echo '</div>';
                      }
                      $ano_atual = $ano_da_noticia;
                      ?>
                      <h2 class="noticia-year-section" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                        <?php echo esc_html( $ano_atual ); ?>
                      </h2>
                      <div class="noticias-content" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                      <?php
                  }
                  ?>

                  <article class="noticia-card" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                    <a href="<?php the_permalink(); ?>" class="noticia-imagem">
                      <?php
                      if ( has_post_thumbnail() ) {
                          the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                      }
                      ?>
                    </a>

                    <div class="noticia-body">
                      <time class="noticia-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date() ); ?>
                      </time>
                      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                      <div class="noticia-excerpt"><?php the_excerpt(); ?></div>
                      <a href="<?php the_permalink(); ?>" class="noticia-read-more">
                        Ler notícia <span aria-hidden="true">→</span>
                      </a>
                    </div>
                  </article>
                  <?php
              endwhile;

              echo '</div>';
              wp_reset_postdata();
          else :
              ?>
              <div class="noticias-content">
                <p class="empty-state">Nenhuma notícia encontrada.</p>
              </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
