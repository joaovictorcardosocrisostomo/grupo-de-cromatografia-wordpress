<?php get_header(); ?>

    <main>
      <section id="noticias" class="noticias-page-section">
        <div class="noticias-container">
          <?php
          $busca_noticias = new WP_Query(
              array(
                  'post_type'      => 'post',
                  'post_status'    => 'publish',
                  'posts_per_page' => 100,
                  'no_found_rows'  => true,
              )
          );

          // Coleta os anos existentes diretamente dos posts carregados (evita query SQL extra)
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

          <div class="noticias-header-bar">
            <h1 class="titulo-noticias">Notícias</h1>

            <?php if ( ! empty( $anos_publicados ) ) : ?>
              <div id="filtro-data">
                <ul class="menu filtro-data-menu">
                  <li class="dropdown-pai">
                    <button
                      type="button"
                      class="filtro-data-toggle"
                      aria-haspopup="true"
                      aria-expanded="false"
                    >
                      Filtrar por Ano ▾
                    </button>
                    <ul class="dropdown-gaveta filtro-data-dropdown" id="ano-filter-dropdown">
                      <li>
                        <button type="button" class="filter-btn" data-filter="all">Todos</button>
                      </li>
                      <?php foreach ( $anos_publicados as $ano_filtro ) : ?>
                        <li>
                          <button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $ano_filtro ); ?>">
                            <?php echo esc_html( $ano_filtro ); ?>
                          </button>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </li>
                </ul>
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
                    <div class="noticia-imagem">
                      <?php
                      if ( has_post_thumbnail() ) {
                          the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                      }
                      ?>
                    </div>

                    <h3><?php the_title(); ?></h3>
                    <?php the_excerpt(); ?>
                    <a href="<?php the_permalink(); ?>">Leia mais</a>
                  </article>
                  <?php
              endwhile;

              echo '</div>';
              wp_reset_postdata();
          else :
              ?>
              <div class="noticias-content">
                <p>Nenhuma notícia encontrada.</p>
              </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
