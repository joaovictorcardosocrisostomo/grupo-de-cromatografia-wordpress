<?php get_header(); ?>

  <main id="conteudo-principal">
    <section id="noticias" class="editorial-page-header">
      <div class="site-container">
        <?php
        $busca_noticias = new WP_Query(
            array(
                'post_type'              => 'post',
                'post_status'            => 'publish',
                'posts_per_page'         => -1,
                'no_found_rows'          => true,
                'update_post_term_cache' => false,
                'ignore_sticky_posts'    => true,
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

        <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
          <span aria-hidden="true">/</span>
          <span class="breadcrumb-active">Notícias</span>
        </nav>

        <h1 class="section-serif-title">Notícias</h1>
        <p class="editorial-page-lead">
          Divulgação científica, publicações recentes, defesas e eventos do Grupo de Cromatografia da UFC.
        </p>

        <div class="editorial-toolbar">
          <div class="editorial-filter-group" role="group" aria-label="Filtrar notícias por ano">
            <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Todos</button>
            <?php foreach ( $anos_publicados as $ano_filtro ) : ?>
              <button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $ano_filtro ); ?>" aria-pressed="false">
                <?php echo esc_html( $ano_filtro ); ?>
              </button>
            <?php endforeach; ?>
          </div>

          <div class="editorial-search-wrap">
            <label for="news-search" class="sr-only">Buscar notícias</label>
            <input
              id="news-search"
              type="search"
              class="editorial-search-input"
              placeholder="Buscar notícias..."
              autocomplete="off"
            />
          </div>
        </div>
      </div>
    </section>

    <section class="section-editorial section-white">
      <div class="site-container">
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
                    <h2 class="editorial-year-heading noticia-year-section" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                      <?php echo esc_html( $ano_atual ); ?>
                    </h2>
                    <div class="news-archive-grid noticias-content" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                    <?php
                }
                ?>

                <article
                  class="news-compact-card noticia-card"
                  data-year="<?php echo esc_attr( $ano_atual ); ?>"
                  data-search="<?php echo esc_attr( mb_strtolower( get_the_title() . ' ' . wp_strip_all_tags( get_the_excerpt() ) ) ); ?>"
                >
                  <a href="<?php the_permalink(); ?>" class="news-compact-thumb">
                    <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
                    } else {
                        echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" decoding="async" />';
                    }
                    ?>
                  </a>

                  <div class="news-accent-body">
                    <div class="news-meta-line">
                      <span class="news-meta-cat">Notícia</span>
                      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date( 'd M Y' ) ); ?>
                      </time>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="news-archive-excerpt"><?php the_excerpt(); ?></div>
                    <a href="<?php the_permalink(); ?>" class="square-arrow-link square-arrow-link-sm">
                      <span class="square-arrow-box" aria-hidden="true">→</span>
                      <span>Ler notícia</span>
                    </a>
                  </div>
                </article>
                <?php
            endwhile;

            echo '</div>';
            wp_reset_postdata();
            ?>
            <p id="news-empty-state" class="empty-editorial-note" hidden>
              Nenhuma notícia encontrada para os filtros selecionados.
            </p>
            <?php
        else :
            ?>
            <p class="empty-editorial-note">Nenhuma notícia encontrada.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
