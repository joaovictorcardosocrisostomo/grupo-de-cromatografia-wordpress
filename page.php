<?php get_header(); ?>

<main class="wp-default-page">
  <div class="wp-page-container">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article <?php post_class( 'wp-entry' ); ?>>
              <h1 class="wp-page-title"><?php the_title(); ?></h1>
              <div class="conteudo-noticia">
                <?php the_content(); ?>
              </div>
            </article>
            <?php
        endwhile;
    endif;
    ?>
  </div>
</main>

<?php get_footer(); ?>
