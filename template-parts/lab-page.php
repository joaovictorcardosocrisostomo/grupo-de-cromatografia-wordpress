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

// Puxa do painel WordPress (CPTs); se ainda não houver itens cadastrados para o lab, mantém o fallback.
$equipments   = cromatografia_get_equipamentos( $lab_slug, $lab['equipments'] ?? array() );
$publications = cromatografia_get_publicacoes( $lab_slug, $lab['publications'] ?? array() );

$allowed_inline_html = array(
    'strong' => array(),
    'em'     => array(),
    'br'     => array(),
);
?>

    <!-- Hero Section -->
    <section id="hero">
      <div class="hero-container">
        <div class="hero-content">
          <h1 class="hero-title">
            <?php echo wp_kses( $hero_title, $allowed_inline_html ); ?>
            <?php if ( ! empty( $hero_highlight ) ) : ?>
              <span class="hero-highlight"><?php echo esc_html( $hero_highlight ); ?></span>
            <?php endif; ?>
          </h1>
          <p class="ptext">
            <?php echo esc_html( $hero_description ); ?>
          </p>
          <a href="#research-section" class="arrow-link" aria-label="Ver linhas de pesquisa">
            <img src="<?php echo esc_url( $theme_uri . '/assets/img/icons/arrow-down.svg' ); ?>" alt="" role="presentation" class="arrow-scroll" />
            <span class="arrow-link-label">Saiba mais</span>
          </a>
        </div>
        <?php if ( ! empty( $hero_image ) ) : ?>
          <div class="hero-img">
            <img
              src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $hero_image ); ?>"
              alt="<?php echo esc_attr( $hero_image_alt ); ?>"
            />
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Seção de Linhas de Pesquisa -->
    <section id="research-section">
      <div id="research-container">
        <h2 class="titulo-contato">Linhas de Pesquisa</h2>
        <div class="research-content">
          <div class="research-text">
            <?php foreach ( $research_texts as $paragraph ) : ?>
              <p><?php echo wp_kses( $paragraph, $allowed_inline_html ); ?></p>
            <?php endforeach; ?>
          </div>

          <div class="research-highlights">
            <h3>Áreas de Atuação</h3>
            <div class="highlights-grid">
              <?php foreach ( $highlights as $item ) : ?>
                <div class="highlight-card">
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
    <section id="equipamentos">
      <h2 class="titulo-equipamentos">Equipamentos</h2>
      <div class="lista-equipamentos">
        <?php foreach ( $equipments as $eq ) : ?>
          <div class="card-equipamentos">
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
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Seção de Publicações -->
    <section class="timeline-publi" id="timeline">
      <h2 class="titulo-pesquisas">Publicações</h2>
      <ul class="timeline">
        <?php foreach ( $publications as $pub ) : ?>
          <li data-date="<?php echo esc_attr( $pub['year'] ); ?>">
            <span class="timeline-dot" aria-hidden="true"></span>
            <div class="title"><?php echo esc_html( $pub['type'] ); ?></div>
            <div class="data">
              <h3><?php echo esc_html( $pub['year'] ); ?></h3>
              <p>
                <?php if ( ! empty( $pub['url'] ) ) : ?>
                  <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html( $pub['title'] ); ?>
                  </a>
                <?php else : ?>
                  <?php echo esc_html( $pub['title'] ); ?>
                <?php endif; ?>
              </p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <div id="timeline-arrow" aria-hidden="true">
        <div></div>
        <div></div>
        <div></div>
      </div>
    </section>

    <?php
    $coordinator_args = ( isset( $lab['coordinator'] ) && is_array( $lab['coordinator'] ) ) ? $lab['coordinator'] : array();
    get_template_part( 'template-parts/section-coordenacao', null, $coordinator_args );
    ?>
