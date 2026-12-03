<?php get_header(); ?>

    <main>
      <section id="noticia-aberta" class="noticia-aberta">
        <div class="noticia-aberta-container">
          <nav class="breadcrumb" aria-label="Navegação estrutural">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
            <span aria-hidden="true">/</span>
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Notícias</a>
            <span aria-hidden="true">/</span>
            <span class="breadcrumb-current"><?php the_title(); ?></span>
          </nav>

          <?php
          if ( have_posts() ) :
              while ( have_posts() ) :
                  the_post();
                  $palavras       = str_word_count( wp_strip_all_tags( get_the_content() ) );
                  $tempo_leitura  = max( 1, (int) ceil( $palavras / 200 ) );
                  ?>
                  <article <?php post_class( 'single-article' ); ?>>
                    <h1 class="noticia-aberta-titulo"><?php the_title(); ?></h1>

                    <div class="meta-noticia">
                      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        Publicado em <strong><?php echo esc_html( get_the_date() ); ?></strong>
                      </time>
                      <span class="meta-dot" aria-hidden="true">•</span>
                      <span><?php echo esc_html( sprintf( '%d min de leitura', $tempo_leitura ) ); ?></span>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                      <div class="imagem-destacada">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'imagem-destacada-img' ) ); ?>
                      </div>
                    <?php endif; ?>

                    <div class="conteudo-noticia">
                      <?php the_content(); ?>
                    </div>
                  </article>
                  <?php
              endwhile;
          endif;
          ?>

          <div class="noticia-voltar">
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-outline btn-sm">
              ← Voltar para todas as notícias
            </a>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
