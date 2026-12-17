<?php get_header(); ?>

  <main id="conteudo-principal">
    <section class="editorial-article-wrap error-404-wrap">
      <div class="editorial-reading-container error-404-center">
        <span class="eyebrow-label">Erro 404</span>
        <p class="error-404-serif" aria-hidden="true">404</p>
        <h1 class="editorial-article-title">Página não encontrada</h1>
        <p class="editorial-page-lead">
          O endereço acessado não existe ou foi movido. Utilize o menu superior ou volte para a página inicial.
        </p>
        <div class="error-404-actions">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-brand">Voltar ao Início →</a>
          <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-brand-outline">Ver Notícias</a>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
