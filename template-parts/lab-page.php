<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$lab       = is_array( $args ) ? $args : array();
$theme_uri = get_template_directory_uri();

$lab_slug         = $lab['slug'] ?? '';
$hero_title       = $lab['hero_title'] ?? '';
$hero_highlight   = $lab['hero_highlight'] ?? '';
$hero_description = $lab['hero_description'] ?? '';
$hero_image       = $lab['hero_image'] ?? '';
$hero_image_alt   = $lab['hero_image_alt'] ?? '';
$research_texts   = $lab['research_paragraphs'] ?? array();
$highlights       = $lab['highlights'] ?? array();

$equipments   = cromatografia_get_equipamentos( $lab_slug, $lab['equipments'] ?? array() );
$publications = cromatografia_get_publicacoes( $lab_slug, $lab['publications'] ?? array() );

$allowed_inline_html = array(
    'strong' => array(),
    'em'     => array(),
    'br'     => array(),
);
?>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <div class="hero-container">
        <div class="hero-content">
          <nav class="breadcrumb" aria-label="Navegação estrutural">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
            <span aria-hidden="true">/</span>
            <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>">Laboratórios</a>
            <?php if ( ! empty( $hero_highlight ) ) : ?>
              <span aria-hidden="true">/</span>
              <span class="breadcrumb-current"><?php echo esc_html( trim( $hero_highlight, '()' ) ); ?></span>
            <?php endif; ?>
          </nav>

          <span class="hero-badge">
            <span class="hero-badge-dot" aria-hidden="true"></span>
            Grupo de Cromatografia • UFC
          </span>

          <h1 class="hero-title">
            <?php echo wp_kses( $hero_title, $allowed_inline_html ); ?>
            <?php if ( ! empty( $hero_highlight ) ) : ?>
              <span class="hero-highlight"><?php echo esc_html( $hero_highlight ); ?></span>
            <?php endif; ?>
          </h1>

          <p class="ptext">
            <?php echo esc_html( $hero_description ); ?>
          </p>

          <div class="hero-actions">
            <a href="#research-section" class="btn-primary">
              Linhas de Pesquisa <span aria-hidden="true">↓</span>
            </a>
            <a href="#equipamentos" class="btn-outline">
              Ver Equipamentos
            </a>
          </div>
        </div>

        <?php if ( ! empty( $hero_image ) ) : ?>
          <div class="hero-img">
            <div class="hero-img-frame">
              <img
                src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $hero_image ); ?>"
                alt="<?php echo esc_attr( $hero_image_alt ); ?>"
              />
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Seção de Linhas de Pesquisa -->
    <section id="research-section" class="section-block section-alt reveal">
      <div id="research-container" class="section-container">
        <div class="section-header">
          <span class="section-eyebrow">Pesquisa & Desenvolvimento</span>
          <h2 class="titulo-contato">Linhas de Pesquisa</h2>
        </div>

        <div class="research-content">
          <div class="research-text">
            <?php foreach ( $research_texts as $paragraph ) : ?>
              <p><?php echo wp_kses( $paragraph, $allowed_inline_html ); ?></p>
            <?php endforeach; ?>
          </div>

          <div class="research-highlights">
            <h3>Áreas de Atuação</h3>
            <div class="highlights-grid">
              <?php foreach ( $highlights as $idx => $item ) : ?>
                <div class="highlight-card">
                  <span class="highlight-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
                  <h4><?php echo esc_html( $item['title'] ); ?></h4>
                  <p><?php echo esc_html( $item['description'] ); ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção de Equipamentos -->
    <section id="equipamentos" class="section-block reveal">
      <div class="section-container">
        <div class="section-header">
          <span class="section-eyebrow">Infraestrutura Analítica</span>
          <h2 class="titulo-equipamentos">Equipamentos</h2>
        </div>

        <div class="lista-equipamentos">
          <?php foreach ( $equipments as $eq ) : ?>
            <article class="card-equipamentos">
              <div class="imagem-equipamento">
                <?php
                if ( ! empty( $eq['attachment_id'] ) ) {
                    echo wp_get_attachment_image(
                        (int) $eq['attachment_id'],
                        'large',
                        false,
                        array(
                            'loading' => 'lazy',
                            'alt'     => $eq['alt'] ?? $eq['name'],
                        )
                    );
                } elseif ( ! empty( $eq['image'] ) ) {
                    ?>
                    <img
                      src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $eq['image'] ); ?>"
                      alt="<?php echo esc_attr( $eq['alt'] ?? $eq['name'] ); ?>"
                      loading="lazy"
                    />
                    <?php
                }
                ?>
              </div>
              <div class="texto-equipamento">
                <h3><?php echo esc_html( $eq['name'] ); ?></h3>
                <p><?php echo esc_html( $eq['description'] ); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Seção de Publicações -->
    <section class="timeline-publi reveal" id="timeline">
      <div class="section-container timeline-wrapper">
        <div class="timeline-header">
          <div>
            <span class="section-eyebrow section-eyebrow-light">Produção Científica</span>
            <h2 class="titulo-pesquisas-timeline">Publicações em Destaque</h2>
          </div>
          <div class="timeline-controls" aria-label="Navegar pelas publicações">
            <button type="button" class="timeline-nav-btn timeline-prev" aria-label="Publicações anteriores">←</button>
            <button type="button" class="timeline-nav-btn timeline-next" aria-label="Próximas publicações">→</button>
          </div>
        </div>

        <div class="timeline-track-scroll">
          <ul class="timeline-cards">
            <?php foreach ( $publications as $pub ) : ?>
              <li class="timeline-card" data-date="<?php echo esc_attr( $pub['year'] ); ?>">
                <div class="timeline-card-meta">
                  <span class="timeline-year-badge"><?php echo esc_html( $pub['year'] ); ?></span>
                  <span class="timeline-type-pill"><?php echo esc_html( $pub['type'] ); ?></span>
                </div>
                <p class="timeline-card-title">
                  <?php if ( ! empty( $pub['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                      <?php echo esc_html( $pub['title'] ); ?>
                    </a>
                  <?php else : ?>
                    <?php echo esc_html( $pub['title'] ); ?>
                  <?php endif; ?>
                </p>
                <?php if ( ! empty( $pub['url'] ) ) : ?>
                  <a class="timeline-card-link" href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                    Acessar publicação <span aria-hidden="true">↗</span>
                  </a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </section>

    <?php
    $coordinator_args = ( isset( $lab['coordinator'] ) && is_array( $lab['coordinator'] ) ) ? $lab['coordinator'] : array();
    get_template_part( 'template-parts/section-coordenacao', null, $coordinator_args );
    ?>
