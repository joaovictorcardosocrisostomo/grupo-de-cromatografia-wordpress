<?php get_header(); ?>

  <main id="conteudo-principal">
    <article id="noticia-aberta" class="editorial-article-wrap">
      <div class="editorial-reading-container">
        <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
          <span aria-hidden="true">/</span>
          <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Notícias</a>
          <span aria-hidden="true">/</span>
          <span class="breadcrumb-active"><?php the_title(); ?></span>
        </nav>

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                $palavras      = str_word_count( wp_strip_all_tags( get_the_content() ) );
                $tempo_leitura = max( 1, (int) ceil( $palavras / 200 ) );
                ?>
                <div <?php post_class( 'editorial-article-inner' ); ?>>
                  <div class="news-meta-line">
                    <span class="news-meta-cat">Notícia</span>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                      <?php echo esc_html( get_the_date( 'd M Y' ) ); ?>
                    </time>
                    <span aria-hidden="true">·</span>
                    <span><?php echo esc_html( sprintf( '%d min de leitura', $tempo_leitura ) ); ?></span>
                  </div>

                  <h1 class="editorial-article-title"><?php the_title(); ?></h1>

                  <?php if ( has_post_thumbnail() ) : ?>
                    <div class="editorial-featured-image">
                      <?php the_post_thumbnail( 'large', array( 'class' => 'imagem-destacada-img' ) ); ?>
                    </div>
                  <?php endif; ?>

                  <div class="editorial-prose">
                    <?php the_content(); ?>
                  </div>
                </div>
                <?php
            endwhile;
        endif;
        ?>

        <div class="editorial-article-footer">
          <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="square-arrow-link">
            <span class="square-arrow-box" aria-hidden="true">←</span>
            <span>Voltar para todas as notícias</span>
          </a>
        </div>
      </div>
    </article>
  </main>

<?php get_footer(); ?>
