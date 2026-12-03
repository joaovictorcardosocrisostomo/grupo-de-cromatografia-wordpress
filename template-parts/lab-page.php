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

$lab_code_label = trim( $hero_highlight, '()' );
?>

  <main class="shell-main">
    <div class="shell-container">

      <!-- Hero Split Frame -->
      <section id="hero" class="frame-block hero-frame">
        <div class="hero-split">
          <div class="hero-left-cell">
            <div class="cell-meta-bar">
              <nav class="mono-breadcrumb" aria-label="Navegação estrutural">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">INÍCIO</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>">LABORATÓRIOS</a>
                <?php if ( ! empty( $lab_code_label ) ) : ?>
                  <span aria-hidden="true">/</span>
                  <span class="mono-code-accent"><?php echo esc_html( strtoupper( $lab_code_label ) ); ?></span>
                <?php endif; ?>
              </nav>
              <span class="mono-code">DQAFQ · UFC</span>
            </div>

            <div class="hero-body">
              <h1 class="hero-title">
                <?php echo wp_kses( $hero_title, $allowed_inline_html ); ?>
                <?php if ( ! empty( $hero_highlight ) ) : ?>
                  <span class="accent-word"><?php echo esc_html( $hero_highlight ); ?></span>
                <?php endif; ?>
              </h1>

              <p class="hero-desc">
                <?php echo esc_html( $hero_description ); ?>
              </p>

              <div class="hero-btn-row">
                <a href="#research-section" class="btn-solid">LINHAS DE PESQUISA</a>
                <a href="#equipamentos" class="btn-ghost">EQUIPAMENTOS (<?php echo esc_html( count( $equipments ) ); ?>)</a>
              </div>
            </div>
          </div>

          <?php if ( ! empty( $hero_image ) ) : ?>
            <div class="hero-right-cell">
              <div class="cell-meta-bar">
                <span class="mono-code">LABORATÓRIO · <?php echo esc_html( strtoupper( $lab_code_label ?: $lab_slug ) ); ?></span>
                <span class="mono-code-accent">EM OPERAÇÃO</span>
              </div>
              <div class="hero-media">
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $hero_image ); ?>"
                  alt="<?php echo esc_attr( $hero_image_alt ); ?>"
                />
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- Linhas de Pesquisa -->
      <section id="research-section" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">LINHAS DE PESQUISA & ÁREAS DE ATUAÇÃO</span>
          </div>
          <div class="toolbar-right">
            <span class="mono-code"><?php echo esc_html( count( $highlights ) ); ?> FRENTES ATIVAS</span>
          </div>
        </div>

        <div class="research-frame">
          <div class="research-text-cell">
            <?php foreach ( $research_texts as $paragraph ) : ?>
              <p><?php echo wp_kses( $paragraph, $allowed_inline_html ); ?></p>
            <?php endforeach; ?>
          </div>

          <div class="highlights-subgrid">
            <?php foreach ( $highlights as $idx => $item ) : ?>
              <div class="highlight-cell">
                <span class="mono-code-accent"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
                <h4><?php echo esc_html( $item['title'] ); ?></h4>
                <p><?php echo esc_html( $item['description'] ); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Equipamentos -->
      <section id="equipamentos" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">EQUIPAMENTOS (<?php echo esc_html( count( $equipments ) ); ?>)</span>
          </div>
          <div class="toolbar-right">
            <span class="mono-code">INFRAESTRUTURA ANALÍTICA</span>
          </div>
        </div>

        <div class="equip-grid">
          <?php foreach ( $equipments as $idx => $eq ) : ?>
            <article class="suite-cell equip-cell">
              <div class="cell-meta-bar">
                <span class="mono-code">EQUIPAMENTO <?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
                <span class="mono-code-accent"><?php echo esc_html( strtoupper( $lab_code_label ?: $lab_slug ) ); ?></span>
              </div>

              <div class="equip-split">
                <div class="equip-media">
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
                <div class="equip-body">
                  <h3><?php echo esc_html( $eq['name'] ); ?></h3>
                  <p><?php echo esc_html( $eq['description'] ); ?></p>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Publicações -->
      <section id="timeline" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">PUBLICAÇÕES DO LABORATÓRIO (<?php echo esc_html( count( $publications ) ); ?>)</span>
          </div>
          <div class="toolbar-right">
            <span class="mono-code">PRODUÇÃO CIENTÍFICA</span>
          </div>
        </div>

        <ul class="pub-index-list">
          <?php foreach ( $publications as $pub ) : ?>
            <li class="pub-index-row">
              <span class="pub-year"><?php echo esc_html( $pub['year'] ); ?></span>
              <span class="amber-tag pub-type"><?php echo esc_html( strtoupper( $pub['type'] ) ); ?></span>
              <div class="pub-title">
                <?php if ( ! empty( $pub['url'] ) ) : ?>
                  <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html( $pub['title'] ); ?>
                  </a>
                <?php else : ?>
                  <?php echo esc_html( $pub['title'] ); ?>
                <?php endif; ?>
              </div>
              <div class="pub-action">
                <?php if ( ! empty( $pub['url'] ) ) : ?>
                  <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mono-link">DOI / LINK ↗</a>
                <?php else : ?>
                  <span class="mono-code">—</span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <?php
      $coordinator_args = ( isset( $lab['coordinator'] ) && is_array( $lab['coordinator'] ) ) ? $lab['coordinator'] : array();
      get_template_part( 'template-parts/section-coordenacao', null, $coordinator_args );
      ?>

    </div>
  </main>
