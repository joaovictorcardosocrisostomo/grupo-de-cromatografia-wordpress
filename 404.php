<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
      <section class="suite-section">
        <div class="article-frame error-404-frame">
          <div class="cell-meta-bar">
            <span class="mono-code">STATUS · HTTP 404</span>
            <span class="mono-code-accent">NÃO ENCONTRADO</span>
          </div>

          <div class="error-404-body">
            <p class="error-404-code" aria-hidden="true">404</p>
            <h1 class="noticia-aberta-titulo">Página não encontrada</h1>
            <p class="error-404-text">
              O endereço acessado não existe ou foi movido. Utilize o menu superior ou volte para a página inicial.
            </p>
            <div class="error-404-actions">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-solid">VOLTAR AO INÍCIO</a>
              <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-ghost">VER NOTÍCIAS</a>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
