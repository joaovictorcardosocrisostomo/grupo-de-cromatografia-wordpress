<?php get_header(); ?>

<main class="wp-default-page page-404">
  <div class="wp-page-container">
    <p class="error-404-code" aria-hidden="true">404</p>
    <h1 class="wp-page-title">Página não encontrada</h1>
    <p class="error-404-text">
      O endereço acessado não existe ou foi movido. Utilize o menu acima ou retorne à página inicial.
    </p>
    <div class="error-404-actions">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-voltar-home">Voltar ao Início</a>
      <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-voltar-noticias">Ver Notícias</a>
    </div>
  </div>
</main>

<?php get_footer(); ?>
