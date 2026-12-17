<?php get_header(); ?>

  <main id="conteudo-principal">
    <section class="editorial-article-wrap">
      <div class="editorial-reading-container">
        <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'editorial-archive-item' ); ?>>
              <div class="news-meta-line">
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                  <?php echo esc_html( get_the_date( 'd M Y' ) ); ?>
                </time>
              </div>
              <h2 class="editorial-archive-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <div class="editorial-prose">
                <?php the_excerpt(); ?>
              </div>
            </article>
          <?php endwhile; ?>
          <?php the_posts_pagination(); ?>
        <?php else : ?>
          <h1 class="editorial-article-title">Nenhum conteúdo encontrado</h1>
          <p class="editorial-page-lead">Não há itens publicados nesta seção no momento.</p>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-brand">Voltar ao Início →</a>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
