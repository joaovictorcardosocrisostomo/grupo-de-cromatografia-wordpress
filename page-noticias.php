<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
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

      <section id="noticias" class="suite-section">
        <div class="page-head-frame">
          <div class="cell-meta-bar">
            <nav class="mono-breadcrumb" aria-label="Navegação estrutural">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">INÍCIO</a>
              <span aria-hidden="true">/</span>
              <span class="mono-code-accent">NOTÍCIAS</span>
            </nav>
            <span class="mono-code"><?php echo esc_html( count( $busca_noticias->posts ) ); ?> REGISTROS</span>
          </div>
          <div class="page-head-body">
            <h1>Notícias</h1>
            <p>Divulgação científica, publicações recentes, defesas e eventos do Grupo de Cromatografia da UFC.</p>
          </div>
        </div>

        <div class="toolbar-row">
          <div class="toolbar-left toolbar-filters" role="group" aria-label="Filtrar notícias por ano">
            <button type="button" class="filter-btn active" data-filter="all">TODOS</button>
            <?php foreach ( $anos_publicados as $ano_filtro ) : ?>
              <button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $ano_filtro ); ?>">
                <?php echo esc_html( $ano_filtro ); ?>
              </button>
            <?php endforeach; ?>
          </div>
          <div class="toolbar-right">
            <label for="news-search" class="sr-only">Buscar notícias</label>
            <input
              id="news-search"
              type="search"
              class="toolbar-input"
              placeholder="Buscar notícias..."
              autocomplete="off"
            />
          </div>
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
                    <h2 class="year-bar noticia-year-section" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                      <span class="mono-code-accent">// <?php echo esc_html( $ano_atual ); ?></span>
                    </h2>
                    <div class="suite-grid noticias-content" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                    <?php
                }
                ?>

                <article
                  class="suite-cell news-cell noticia-card"
                  data-year="<?php echo esc_attr( $ano_atual ); ?>"
                  data-search="<?php echo esc_attr( mb_strtolower( get_the_title() . ' ' . wp_strip_all_tags( get_the_excerpt() ) ) ); ?>"
                >
                  <div class="cell-meta-bar">
                    <time class="mono-code" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                      <?php echo esc_html( strtoupper( get_the_date( 'd M Y' ) ) ); ?>
                    </time>
                    <a href="<?php the_permalink(); ?>" class="mono-link">ARTIGO ↗</a>
                  </div>

                  <a href="<?php the_permalink(); ?>" class="news-thumb">
                    <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                    } else {
                        echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                    }
                    ?>
                  </a>

                  <div class="suite-cell-body">
                    <h3 class="news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="suite-desc news-excerpt"><?php the_excerpt(); ?></div>
                    <div class="suite-actions">
                      <a href="<?php the_permalink(); ?>" class="btn-solid btn-block btn-compact">LER NOTÍCIA</a>
                    </div>
                  </div>
                </article>
                <?php
            endwhile;

            echo '</div>';
            wp_reset_postdata();
        else :
            ?>
            <div class="empty-cell">Nenhuma notícia encontrada.</div>
        <?php endif; ?>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
