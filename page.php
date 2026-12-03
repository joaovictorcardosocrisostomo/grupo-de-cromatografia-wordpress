<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
      <section class="suite-section">
        <div class="article-frame">
          <div class="cell-meta-bar">
            <nav class="mono-breadcrumb" aria-label="Navegação estrutural">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">INÍCIO</a>
              <span aria-hidden="true">/</span>
              <span class="mono-code-accent"><?php echo esc_html( strtoupper( get_the_title() ) ); ?></span>
            </nav>
            <span class="mono-code">PÁGINA</span>
          </div>

          <?php
          if ( have_posts() ) :
              while ( have_posts() ) :
                  the_post();
                  ?>
                  <article <?php post_class( 'single-article-body' ); ?>>
                    <h1 class="noticia-aberta-titulo"><?php the_title(); ?></h1>
                    <div class="conteudo-noticia">
                      <?php the_content(); ?>
                    </div>
                  </article>
                  <?php
              endwhile;
          endif;
          ?>
        </div>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
