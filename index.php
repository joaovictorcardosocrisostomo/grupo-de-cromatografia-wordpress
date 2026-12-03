<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
      <section class="suite-section">
        <div class="article-frame">
          <div class="cell-meta-bar">
            <span class="mono-code">ARQUIVO</span>
            <span class="mono-code">GRUPO DE CROMATOGRAFIA</span>
          </div>

          <div class="single-article-body">
            <?php if ( have_posts() ) : ?>
              <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'wp-entry' ); ?>>
                  <h2 class="wp-entry-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h2>
                  <div class="conteudo-noticia">
                    <?php the_excerpt(); ?>
                  </div>
                </article>
              <?php endwhile; ?>
              <?php the_posts_pagination(); ?>
            <?php else : ?>
              <h1 class="noticia-aberta-titulo">Nenhum conteúdo encontrado</h1>
              <p class="error-404-text">Não há itens publicados nesta seção no momento.</p>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-solid btn-compact">VOLTAR AO INÍCIO</a>
            <?php endif; ?>
          </div>
        </div>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
