<?php get_header(); ?>

<main class="wp-default-page">
  <div class="wp-page-container">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class( 'wp-entry' ); ?>>
          <h1 class="wp-page-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </h1>
          <div class="wp-entry-content">
            <?php the_excerpt(); ?>
          </div>
        </article>
      <?php endwhile; ?>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <h1 class="wp-page-title">Nenhum conteúdo encontrado</h1>
      <p>Não há itens publicados nesta seção no momento.</p>
      <p class="wp-back-link">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">← Voltar para a página inicial</a>
      </p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
