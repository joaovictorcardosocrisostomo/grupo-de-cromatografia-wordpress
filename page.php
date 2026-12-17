<?php get_header(); ?>

  <main id="conteudo-principal">
    <article class="editorial-article-wrap">
      <div class="editorial-reading-container">
        <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
          <span aria-hidden="true">/</span>
          <span class="breadcrumb-active"><?php the_title(); ?></span>
        </nav>

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <div <?php post_class( 'editorial-article-inner' ); ?>>
                  <h1 class="editorial-article-title"><?php the_title(); ?></h1>
                  <div class="editorial-prose">
                    <?php the_content(); ?>
                  </div>
                </div>
                <?php
            endwhile;
        endif;
        ?>
      </div>
    </article>
  </main>

<?php get_footer(); ?>
