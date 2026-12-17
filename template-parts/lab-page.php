<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$lab       = is_array( $args ) ? $args : array();
$theme_uri = get_template_directory_uri();
$page_ctx  = cromatografia_get_page_context();

$lab_slug         = $lab['slug'] ?? '';
$hero_title       = $lab['hero_title'] ?? '';
$hero_highlight   = $lab['hero_highlight'] ?? '';
$hero_description = $lab['hero_description'] ?? '';
$hero_image       = $lab['hero_image'] ?? '';
$hero_image_alt   = $lab['hero_image_alt'] ?? '';
$research_texts   = $lab['research_paragraphs'] ?? array();
$highlights       = $lab['highlights'] ?? array();

$equipments   = cromatografia_get_equipamentos( $lab_slug, $lab['equipments'] ?? array() );
$publications = cromatografia_get_publicacoes( $lab_slug, $lab['publications'] ?? array(), 4 );

$allowed_inline_html = array(
    'strong' => array(),
    'em'     => array(),
    'br'     => array(),
);

$lab_code_label = trim( $hero_highlight, '()' );
$first_eq       = ! empty( $equipments ) ? $equipments[0] : null;
?>

  <main id="conteudo-principal">
    <!-- 1. HERO DO LABORATÓRIO COM CARTÃO BRANCO FLUTUANTE (Referência: Unicamp) -->
    <section id="hero" class="hero-editorial">
      <?php if ( ! empty( $hero_image ) ) : ?>
        <div class="hero-backdrop">
          <img
            src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $hero_image ); ?>"
            alt="<?php echo esc_attr( $hero_image_alt ); ?>"
            fetchpriority="high"
            decoding="async"
          />
          <div class="hero-scrim" aria-hidden="true"></div>
        </div>
      <?php endif; ?>

      <div class="site-container hero-overlay-container">
        <div class="hero-floating-card">
          <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
            <span aria-hidden="true">/</span>
            <a href="<?php echo esc_url( home_url( '/#linhasPesquisa' ) ); ?>">Laboratórios</a>
            <?php if ( ! empty( $lab_code_label ) ) : ?>
              <span aria-hidden="true">/</span>
              <span class="breadcrumb-active"><?php echo esc_html( $lab_code_label ); ?></span>
            <?php endif; ?>
          </nav>

          <h1 class="hero-serif-title">
            <?php echo wp_kses( $hero_title, $allowed_inline_html ); ?>
            <?php if ( ! empty( $hero_highlight ) ) : ?>
              <span class="hero-highlight-inline"><?php echo esc_html( $hero_highlight ); ?></span>
            <?php endif; ?>
          </h1>

          <p class="hero-lead">
            <?php echo esc_html( $hero_description ); ?>
          </p>

          <a href="#research-section" class="btn-brand">
            Linhas de Pesquisa <span aria-hidden="true">→</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 2. LINHAS DE PESQUISA — FAIXA COLORIDA + FOTO SOBREPOSTA + WATERMARK (Referência: Unipix) -->
    <section id="research-section" class="brand-story-band">
      <div class="brand-band-top">
        <div class="site-container">
          <div class="brand-band-grid">
            <div class="brand-band-left">
              <span class="eyebrow-label eyebrow-on-brand">Pesquisa &amp; Desenvolvimento</span>
              <h2 class="section-serif-title title-on-brand">Linhas de Pesquisa</h2>
              <a href="#equipamentos" class="brand-band-link">
                Ver Equipamentos <span aria-hidden="true">→</span>
              </a>
            </div>

            <div class="brand-band-right">
              <?php foreach ( $research_texts as $paragraph ) : ?>
                <p><?php echo wp_kses( $paragraph, $allowed_inline_html ); ?></p>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="brand-overlap-media">
            <?php
            if ( $first_eq && ! empty( $first_eq['attachment_id'] ) ) {
                echo wp_get_attachment_image(
                    (int) $first_eq['attachment_id'],
                    'large',
                    false,
                    array(
                        'loading'  => 'lazy',
                        'decoding' => 'async',
                        'alt'      => $first_eq['alt'] ?? $first_eq['name'],
                    )
                );
            } elseif ( $first_eq && ! empty( $first_eq['image'] ) ) {
                ?>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $first_eq['image'] ); ?>"
                  alt="<?php echo esc_attr( $first_eq['alt'] ?? $first_eq['name'] ); ?>"
                  loading="lazy"
                  decoding="async"
                />
                <?php
            } elseif ( ! empty( $hero_image ) ) {
                ?>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $hero_image ); ?>"
                  alt="<?php echo esc_attr( $hero_image_alt ); ?>"
                  loading="lazy"
                  decoding="async"
                />
                <?php
            }
            ?>
          </div>
        </div>
      </div>

      <div class="brand-band-watermark-wrap" aria-hidden="true">
        <div class="site-container">
          <p class="watermark-outline"><?php echo esc_html( $page_ctx['watermark'] ); ?></p>
        </div>
      </div>
    </section>

    <!-- 3. ÁREAS DE ATUAÇÃO & PUBLICAÇÕES — 2 CARTÕES CONTRASTANTES (Referência: Unipix) -->
    <section id="timeline" class="section-editorial section-white">
      <div class="site-container">
        <div class="contrast-cards-layout">
          <div class="contrast-intro">
            <span class="eyebrow-label">Frentes Científicas</span>
            <h2 class="section-serif-title">Áreas de Atuação &amp; Publicações</h2>
            <p>
              Principais linhas experimentais desenvolvidas pelo <?php echo esc_html( $lab_code_label ?: 'laboratório' ); ?> e publicações associadas ao grupo.
            </p>
            <a href="#equipamentos" class="btn-brand">
              Ver Equipamentos <span aria-hidden="true">→</span>
            </a>
          </div>

          <div class="contrast-card contrast-card-solid">
            <h3>Áreas de Atuação</h3>
            <ul class="contrast-highlights-list">
              <?php foreach ( $highlights as $item ) : ?>
                <li>
                  <strong><?php echo esc_html( $item['title'] ); ?></strong>
                  <span><?php echo esc_html( $item['description'] ); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="contrast-card contrast-card-soft">
            <h3>Publicações do Laboratório</h3>
            <ul class="contrast-pub-list">
              <?php foreach ( $publications as $pub ) : ?>
                <li>
                  <div class="contrast-pub-meta">
                    <span><?php echo esc_html( $pub['year'] ); ?></span>
                    <span>·</span>
                    <span><?php echo esc_html( $pub['type'] ); ?></span>
                  </div>
                  <?php if ( ! empty( $pub['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                      <?php echo esc_html( $pub['title'] ); ?> ↗
                    </a>
                  <?php else : ?>
                    <span><?php echo esc_html( $pub['title'] ); ?></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="contrast-card-footer">
              <a
                href="<?php echo esc_url( add_query_arg( 'lab', $lab_slug, home_url( '/publicacoes' ) ) ); ?>"
                class="square-arrow-link square-arrow-link-sm"
              >
                <span class="square-arrow-box" aria-hidden="true">→</span>
                <span>Ver todas as publicações</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. EQUIPAMENTOS EM FAIXA ESCURA EDITORIAL (Referência: Unipix / Buriver) -->
    <section id="equipamentos" class="dark-editorial-band">
      <div class="site-container">
        <div class="dark-band-header">
          <span class="dark-tag-outline">Infraestrutura Analítica</span>
          <h2 class="section-serif-title title-on-dark">Equipamentos em Operação</h2>
        </div>

        <div class="dark-equip-list">
          <?php foreach ( $equipments as $eq ) : ?>
            <article class="dark-equip-card">
              <div class="dark-equip-media">
                <?php
                if ( ! empty( $eq['attachment_id'] ) ) {
                    echo wp_get_attachment_image(
                        (int) $eq['attachment_id'],
                        'large',
                        false,
                        array(
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                            'alt'      => $eq['alt'] ?? $eq['name'],
                        )
                    );
                } elseif ( ! empty( $eq['image'] ) ) {
                    ?>
                    <img
                      src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $eq['image'] ); ?>"
                      alt="<?php echo esc_attr( $eq['alt'] ?? $eq['name'] ); ?>"
                      loading="lazy"
                      decoding="async"
                    />
                    <?php
                }
                ?>
              </div>
              <div class="dark-equip-body">
                <h3><?php echo esc_html( $eq['name'] ); ?></h3>
                <p><?php echo esc_html( $eq['description'] ); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 5. COORDENAÇÃO DO LABORATÓRIO -->
    <?php
    $coordinator_args = ( isset( $lab['coordinator'] ) && is_array( $lab['coordinator'] ) ) ? $lab['coordinator'] : array();
    get_template_part( 'template-parts/section-coordenacao', null, $coordinator_args );
    ?>
  </main>
