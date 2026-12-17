<?php get_header(); ?>

<?php
$labs_map          = cromatografia_get_labs_map();
$todas_publicacoes = cromatografia_get_todas_publicacoes();
$total_pubs        = count( $todas_publicacoes );

$anos_disponiveis = array();
$labs_presentes   = array();

foreach ( $todas_publicacoes as $pub ) {
    $ano = (string) ( $pub['year'] ?? '' );
    if ( $ano !== '' && ! in_array( $ano, $anos_disponiveis, true ) ) {
        $anos_disponiveis[] = $ano;
    }

    $pub_labs = ! empty( $pub['labs'] ) && is_array( $pub['labs'] ) ? $pub['labs'] : array( 'geral' );
    foreach ( $pub_labs as $slug ) {
        $labs_presentes[ $slug ] = true;
    }
}

rsort( $anos_disponiveis, SORT_NUMERIC );

$labs_ordenados = array();
foreach ( $labs_map as $slug => $label ) {
    if ( isset( $labs_presentes[ $slug ] ) ) {
        $labs_ordenados[ $slug ] = $label;
    }
}
foreach ( array_keys( $labs_presentes ) as $slug ) {
    if ( ! isset( $labs_ordenados[ $slug ] ) ) {
        $labs_ordenados[ $slug ] = ucfirst( $slug );
    }
}
?>

  <main id="conteudo-principal">
    <section id="publicacoes-acervo" class="editorial-page-header">
      <div class="site-container">
        <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
          <span aria-hidden="true">/</span>
          <span class="breadcrumb-active">Publicações</span>
        </nav>

        <h1 class="section-serif-title">Publicações</h1>
        <p class="editorial-page-lead">
          Acervo completo de artigos em periódicos internacionais, teses, dissertações, livros e trabalhos apresentados pelo Grupo de Cromatografia e seus laboratórios.
          <a
            href="https://repositorio.ufc.br/"
            target="_blank"
            rel="noopener noreferrer"
            class="pub-repo-inline-link"
          >
            Repositório Institucional UFC ↗
          </a>
        </p>

        <div class="pub-toolbar">
          <div class="pub-filter-row">
            <span class="pub-filter-label">Laboratório</span>
            <div class="editorial-filter-group" role="group" aria-label="Filtrar publicações por laboratório">
              <button type="button" class="filter-btn pub-lab-btn active" data-pub-lab="all" aria-pressed="true">Todos</button>
              <?php foreach ( $labs_ordenados as $slug => $label ) : ?>
                <button type="button" class="filter-btn pub-lab-btn" data-pub-lab="<?php echo esc_attr( $slug ); ?>" aria-pressed="false">
                  <?php echo esc_html( $label ); ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="pub-filter-row">
            <span class="pub-filter-label">Ano</span>
            <div class="editorial-filter-group" role="group" aria-label="Filtrar publicações por ano">
              <button type="button" class="filter-btn pub-year-btn active" data-pub-year="all" aria-pressed="true">Todos os anos</button>
              <?php foreach ( $anos_disponiveis as $ano_filtro ) : ?>
                <button type="button" class="filter-btn pub-year-btn" data-pub-year="<?php echo esc_attr( $ano_filtro ); ?>" aria-pressed="false">
                  <?php echo esc_html( $ano_filtro ); ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="pub-search-row">
            <div class="editorial-search-wrap">
              <label for="pub-search" class="sr-only">Buscar publicações</label>
              <input
                id="pub-search"
                type="search"
                class="editorial-search-input"
                placeholder="Buscar por título, tipo ou laboratório..."
                autocomplete="off"
              />
            </div>

            <p id="pub-count" class="pub-results-count" aria-live="polite">
              <?php
              printf(
                  'Exibindo %d %s',
                  $total_pubs,
                  $total_pubs === 1 ? 'publicação' : 'publicações'
              );
              ?>
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="section-editorial section-white">
      <div class="site-container">
        <?php if ( ! empty( $todas_publicacoes ) ) : ?>
          <?php
          $ano_atual = '';
          foreach ( $todas_publicacoes as $pub ) :
              $ano_pub  = (string) ( $pub['year'] ?? '' );
              $tipo_pub = (string) ( $pub['type'] ?? 'Artigo de Periódico' );
              $tit_pub  = (string) ( $pub['title'] ?? '' );
              $url_pub  = (string) ( $pub['url'] ?? '' );
              $labs_pub = ! empty( $pub['labs'] ) && is_array( $pub['labs'] ) ? $pub['labs'] : array( 'geral' );

              $labs_nomes = array();
              foreach ( $labs_pub as $slug ) {
                  $labs_nomes[] = $labs_map[ $slug ] ?? ucfirst( $slug );
              }

              $search_blob = mb_strtolower( $tit_pub . ' ' . $tipo_pub . ' ' . $ano_pub . ' ' . implode( ' ', $labs_nomes ) );

              if ( $ano_pub !== $ano_atual ) :
                  if ( $ano_atual !== '' ) {
                      echo '</ul>';
                  }
                  $ano_atual = $ano_pub;
                  ?>
                  <h2 class="editorial-year-heading pub-year-section" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                    <?php echo esc_html( $ano_atual ); ?>
                  </h2>
                  <ul class="pub-archive-list pub-year-group" data-year="<?php echo esc_attr( $ano_atual ); ?>">
                  <?php
              endif;
              ?>

              <li
                class="pub-archive-item"
                data-year="<?php echo esc_attr( $ano_pub ); ?>"
                data-labs="<?php echo esc_attr( implode( ' ', $labs_pub ) ); ?>"
                data-search="<?php echo esc_attr( $search_blob ); ?>"
              >
                <div class="pub-archive-content">
                  <div class="pub-archive-meta">
                    <span class="pub-type-tag"><?php echo esc_html( $tipo_pub ); ?></span>
                    <?php foreach ( $labs_nomes as $lab_nome ) : ?>
                      <span class="pub-lab-badge"><?php echo esc_html( $lab_nome ); ?></span>
                    <?php endforeach; ?>
                  </div>

                  <h3 class="pub-archive-title">
                    <?php if ( ! empty( $url_pub ) ) : ?>
                      <a href="<?php echo esc_url( $url_pub ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html( $tit_pub ); ?>
                      </a>
                    <?php else : ?>
                      <?php echo esc_html( $tit_pub ); ?>
                    <?php endif; ?>
                  </h3>
                </div>

                <?php if ( ! empty( $url_pub ) ) : ?>
                  <a
                    href="<?php echo esc_url( $url_pub ); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="pub-archive-action"
                  >
                    Acessar <span aria-hidden="true">↗</span>
                  </a>
                <?php endif; ?>
              </li>
          <?php endforeach; ?>
          </ul>

          <p id="pub-empty-state" class="empty-editorial-note" hidden>
            Nenhuma publicação encontrada para os filtros selecionados.
          </p>
        <?php else : ?>
          <p class="empty-editorial-note">Nenhuma publicação cadastrada no momento.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
