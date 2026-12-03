<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
      <section id="noticia-aberta" class="suite-section">
        <div class="article-frame">
          <div class="cell-meta-bar">
            <nav class="mono-breadcrumb" aria-label="Navegação estrutural">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">INÍCIO</a>
              <span aria-hidden="true">/</span>
              <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">NOTÍCIAS</a>
              <span aria-hidden="true">/</span>
              <span class="mono-code-accent">ARTIGO</span>
            </nav>
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="mono-link">← TODAS</a>
          </div>

          <?php
          if ( have_posts() ) :
              while ( have_posts() ) :
                  the_post();
                  $palavras      = str_word_count( wp_strip_all_tags( get_the_content() ) );
                  $tempo_leitura = max( 1, (int) ceil( $palavras / 200 ) );
                  ?>
                  <article <?php post_class( 'single-article-body' ); ?>>
                    <div class="article-meta-line">
                      <time class="mono-code" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( strtoupper( get_the_date( 'd M Y' ) ) ); ?>
                      </time>
                      <span class="mono-code">·</span>
                      <span class="mono-code"><?php echo esc_html( sprintf( '%d MIN DE LEITURA', $tempo_leitura ) ); ?></span>
                    </div>

                    <h1 class="noticia-aberta-titulo"><?php the_title(); ?></h1>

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

          <div class="article-footer-bar">
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-ghost btn-compact">← VOLTAR PARA NOTÍCIAS</a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mono-link">INÍCIO ↗</a>
          </div>
        </div>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
