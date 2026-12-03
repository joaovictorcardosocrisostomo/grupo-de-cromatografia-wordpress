<?php get_header(); ?>

    <main>
      <section id="noticia-aberta" class="noticia-aberta">
        <div class="noticia-aberta-container">
          <?php
          if ( have_posts() ) :
              while ( have_posts() ) :
                  the_post();
                  ?>
                  <article <?php post_class(); ?>>
                    <h1 class="noticia-aberta-titulo"><?php the_title(); ?></h1>

                    <div class="meta-noticia">
                      Publicado em:
                      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <strong><?php echo esc_html( get_the_date() ); ?></strong>
                      </time>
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
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="noticia-voltar-link">
              ← Voltar para todas as notícias
            </a>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
