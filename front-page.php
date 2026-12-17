<?php
get_header();
$theme_uri = get_template_directory_uri();
?>

  <main id="conteudo-principal">
    <!-- 1. HERO COM CARTÃO EDITORIAL FLUTUANTE (Referência: Unicamp) -->
    <section id="hero" class="hero-editorial">
      <div class="hero-backdrop">
        <img
          src="<?php echo esc_url( $theme_uri . '/assets/img/labs/gc-bid.jpg' ); ?>"
          alt="Equipamento de cromatografia gasosa GC-BID do Grupo de Cromatografia da UFC"
          fetchpriority="high"
          decoding="async"
        />
        <div class="hero-scrim" aria-hidden="true"></div>
      </div>

      <div class="site-container hero-overlay-container">
        <div class="hero-floating-card">
          <span class="eyebrow-label">Grupo de Cromatografia · UFC</span>
          <h1 class="hero-serif-title">
            Excelência em Cromatografia &amp; Pesquisa Ambiental
          </h1>
          <p class="hero-lead">
            +10 anos desenvolvendo metodologias analíticas de alta precisão, tratamento de águas e efluentes e formação científica no DQAFQ-UFC.
          </p>
          <a href="#linhasPesquisa" class="btn-brand">
            Explorar Laboratórios <span aria-hidden="true">→</span>
          </a>
        </div>
      </div>
    </section>

    <!-- 2. FAIXA DE 3 PILARES INSTITUCIONAIS (Referência: Unicamp) -->
    <section class="pillars-strip" aria-label="Pilares de atuação">
      <div class="site-container">
        <div class="pillars-grid">
          <div class="pillar-item">
            <span class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M9 3h6M10 3v5l-5.2 9.1A2 2 0 0 0 6.5 20h11a2 2 0 0 0 1.7-2.9L14 8V3" />
                <path d="M7.5 15h9" />
              </svg>
            </span>
            <div>
              <h2>Cromatografia &amp; Traços</h2>
              <p>Métodos avançados em GC-MS, GC-BID, GC-FID, HPLC e cromatografia de íons.</p>
            </div>
          </div>

          <div class="pillar-item">
            <span class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
              </svg>
            </span>
            <div>
              <h2>Água &amp; Processos Oxidativos</h2>
              <p>Remoção de poluentes por adsorção e geração de hidrogênio de baixa emissão.</p>
            </div>
          </div>

          <div class="pillar-item">
            <span class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
              </svg>
            </span>
            <div>
              <h2>Produção Científica Aberta</h2>
              <p>Livros gratuitos, artigos em periódicos internacionais e formação de pesquisadores.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. SOBRE NÓS EM 2 COLUNAS (Referência: Unicamp) -->
    <section id="sobre-nos" class="section-editorial section-white">
      <div class="site-container">
        <div class="about-two-col">
          <div class="about-col-left">
            <span class="eyebrow-label">Sobre Nós</span>
            <h2 class="section-serif-title">
              Mais de uma década de rigor analítico e impacto ambiental no Ceará
            </h2>
          </div>

          <div class="about-col-right">
            <p>
              Fundado sob a liderança do Prof. Dr. Ronaldo Ferreira do Nascimento, o Grupo de Cromatografia da UFC consolidou-se como uma referência nacional no desenvolvimento de métodos analíticos de alta precisão. Com origem no Departamento de Química Analítica e Físico-Química, o grupo nasceu da necessidade de aplicar técnicas cromatográficas avançadas para solucionar desafios ambientais e industriais complexos. Ao longo das décadas, o laboratório evoluiu de uma unidade de pesquisa acadêmica para um centro de excelência, formando mestres e doutores que hoje ocupam posições de destaque na ciência e na indústria brasileira.
            </p>
            <p>
              Nossa expertise está centrada no uso estratégico da Cromatografia Gasosa (GC) e Líquida (HPLC), aliada ao desenvolvimento de novos materiais adsorventes para o tratamento de águas e efluentes. O grupo destaca-se pela produção científica robusta, incluindo a publicação de livros fundamentais para a área e o desenvolvimento de metodologias para a detecção de contaminantes em níveis de traços. Buscamos constantemente a inovação tecnológica, integrando a química analítica fundamental com aplicações práticas que visam a sustentabilidade e a preservação dos recursos hídricos, especialmente no contexto do semiárido nordestino.
            </p>
            <p>
              O compromisso com a excelência acadêmica e a colaboração interdisciplinar define a nossa identidade. Além de manter parcerias com programas de pós-graduação em Química e Engenharia Civil, o grupo atua na interface entre a pesquisa básica e a prestação de serviços tecnológicos. Nossa infraestrutura e corpo técnico estão dedicados a transformar o conhecimento científico em soluções reais, promovendo avanços significativos na monitoração de poluentes e na purificação de matrizes ambientais, sempre pautados pela ética e pelo rigor metodológico que são marcas registradas da UFC.
            </p>

            <a href="#coordenacao" class="btn-brand">
              Conheça a Coordenação <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. NOSSOS LABORATÓRIOS — MOSAICO ESCALONADO (Referência: Unipix) -->
    <?php
    $labs_mosaic = array(
        array(
            'slug'  => 'croma',
            'name'  => 'LabCroma',
            'sub'   => 'Cromatografia Gasosa',
            'image' => 'gc-ms.jpg',
            'color' => 'var(--lab-croma)',
        ),
        array(
            'slug'  => 'labpoa',
            'name'  => 'LabPOA',
            'sub'   => 'Processos Oxidativos',
            'image' => 'toc.jpg',
            'color' => 'var(--lab-labpoa)',
        ),
        array(
            'slug'  => 'lat',
            'name'  => 'LAT',
            'sub'   => 'Análise de Traços',
            'image' => 'absorlathorizontal.jpeg',
            'color' => 'var(--lab-lat)',
        ),
        array(
            'slug'  => 'lanagua',
            'name'  => 'Lanagua',
            'sub'   => 'Análise de Água',
            'image' => 'uvvishorizontal.jpeg',
            'color' => 'var(--lab-lanagua)',
        ),
        array(
            'slug'  => 'labitech',
            'name'  => 'LabItech',
            'sub'   => 'Tecnologias Renováveis',
            'image' => 'impressorhorizontal.jpeg',
            'color' => 'var(--lab-labitech)',
        ),
        array(
            'slug'  => 'lta',
            'name'  => 'LTA',
            'sub'   => 'Tecnologias Analíticas',
            'image' => 'lta-lab.jpg',
            'color' => 'var(--lab-lta)',
        ),
    );
    ?>
    <section id="linhasPesquisa" class="section-editorial section-ivory">
      <div class="site-container">
        <div class="mosaic-split">
          <div class="mosaic-intro">
            <span class="eyebrow-label">Estrutura Integrada</span>
            <h2 class="section-serif-title">Nossos Laboratórios</h2>
            <p>
              Seis unidades especializadas atuam de forma integrada no Campus do Pici, reunindo instrumentação de ponta em cromatografia, espectrometria, adsorção e processos eletroquímicos.
            </p>

            <svg class="curved-arrow-svg" viewBox="0 0 120 90" fill="none" aria-hidden="true">
              <path d="M12 10 C 16 56, 56 76, 108 72" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
              <path d="M98 64 L 110 72 L 99 81" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

            <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="btn-brand">
              Conheça a Equipe <span aria-hidden="true">→</span>
            </a>
          </div>

          <div class="mosaic-grid">
            <?php foreach ( $labs_mosaic as $lab ) : ?>
              <a
                href="<?php echo esc_url( home_url( '/' . $lab['slug'] ) ); ?>"
                class="mosaic-card"
                style="--lab-accent: <?php echo esc_attr( $lab['color'] ); ?>;"
              >
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/' . $lab['image'] ); ?>"
                  alt="<?php echo esc_attr( $lab['name'] . ' — ' . $lab['sub'] ); ?>"
                  loading="lazy"
                  decoding="async"
                />
                <div class="mosaic-card-overlay" aria-hidden="true"></div>
                <div class="mosaic-card-caption">
                  <span class="mosaic-card-sub"><?php echo esc_html( $lab['sub'] ); ?></span>
                  <h3><?php echo esc_html( $lab['name'] ); ?></h3>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. NOTÍCIAS EM LAYOUT ASSIMÉTRICO COM LINHA VERTICAL (Referência: Buriver) -->
    <?php
    $busca_noticias_home = new WP_Query(
        array(
            'post_type'              => 'post',
            'post_status'            => 'publish',
            'posts_per_page'         => 5,
            'no_found_rows'          => true,
            'update_post_term_cache' => false,
            'ignore_sticky_posts'    => true,
        )
    );
    $noticias_posts = ! empty( $busca_noticias_home->posts ) ? $busca_noticias_home->posts : array();
    ?>
    <section id="noticias" class="section-editorial section-white">
      <div class="site-container">
        <div class="section-head-inline">
          <div class="section-head-title-group">
            <h2 class="section-serif-title">Notícias</h2>
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="square-arrow-link">
              <span class="square-arrow-box" aria-hidden="true">→</span>
              <span>Ver todas as notícias</span>
            </a>
          </div>
        </div>

        <?php if ( ! empty( $noticias_posts ) ) : ?>
          <?php
          $featured_post  = $noticias_posts[0];
          $secondary_posts = array_slice( $noticias_posts, 1, 4 );
          ?>
          <div class="news-buriver-grid <?php echo empty( $secondary_posts ) ? 'is-single' : ''; ?>">
            <article class="news-featured-card">
              <a href="<?php echo esc_url( get_permalink( $featured_post ) ); ?>" class="news-featured-thumb">
                <?php
                if ( has_post_thumbnail( $featured_post ) ) {
                    echo get_the_post_thumbnail( $featured_post, 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
                } else {
                    echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title( $featured_post ) ) . '" class="noticia-imagem-fallback" loading="lazy" decoding="async" />';
                }
                ?>
              </a>

              <div class="news-accent-body">
                <div class="news-meta-line">
                  <span class="news-meta-cat">Destaque</span>
                  <time datetime="<?php echo esc_attr( get_the_date( 'c', $featured_post ) ); ?>">
                    <?php echo esc_html( get_the_date( 'd M Y', $featured_post ) ); ?>
                  </time>
                </div>
                <h3>
                  <a href="<?php echo esc_url( get_permalink( $featured_post ) ); ?>">
                    <?php echo esc_html( get_the_title( $featured_post ) ); ?>
                  </a>
                </h3>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt( $featured_post ), 28 ) ); ?></p>
              </div>
            </article>

            <?php if ( ! empty( $secondary_posts ) ) : ?>
              <div class="news-secondary-grid">
                <?php foreach ( $secondary_posts as $post_item ) : ?>
                  <article class="news-compact-card">
                    <a href="<?php echo esc_url( get_permalink( $post_item ) ); ?>" class="news-compact-thumb">
                      <?php
                      if ( has_post_thumbnail( $post_item ) ) {
                          echo get_the_post_thumbnail( $post_item, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title( $post_item ) ) . '" class="noticia-imagem-fallback" loading="lazy" decoding="async" />';
                      }
                      ?>
                    </a>

                    <div class="news-accent-body news-accent-body-sm">
                      <div class="news-meta-line">
                        <span class="news-meta-cat">Notícia</span>
                        <time datetime="<?php echo esc_attr( get_the_date( 'c', $post_item ) ); ?>">
                          <?php echo esc_html( get_the_date( 'd M Y', $post_item ) ); ?>
                        </time>
                      </div>
                      <h3>
                        <a href="<?php echo esc_url( get_permalink( $post_item ) ); ?>">
                          <?php echo esc_html( get_the_title( $post_item ) ); ?>
                        </a>
                      </h3>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php else : ?>
          <p class="empty-editorial-note">Nenhuma notícia publicada no momento.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- 6. PUBLICAÇÕES EM 2 CARTÕES CONTRASTANTES (Referência: Unipix) -->
    <?php
    $fallback_publicacoes_home = array(
        array(
            'year'  => '2025',
            'type'  => 'Tese',
            'title' => 'Emissões veiculares: uma abordagem rápida e eficiente para a determinação de H2, CO, CH4 e CO2 por GC-BID e de BTEX por SPME-GC-BID',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/79780',
        ),
        array(
            'year'  => '2024',
            'type'  => 'Artigo de Periódico',
            'title' => 'The impact of chronic and acute problems on sea turtles: The consequences of the oil spill and ingestion of anthropogenic debris on the tropical semi-arid coast of Ceará, Brazil',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/77466',
        ),
        array(
            'year'  => '2023',
            'type'  => 'Artigo de Periódico',
            'title' => 'Climatic regionalization and rainfed agricultural production in the state of Maranhão, Brazil',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/74377',
        ),
        array(
            'year'  => '2022',
            'type'  => 'Artigo de Periódico',
            'title' => 'A physical study to explain response differences between the BID and FID detectors for PAHs and pesticides',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/69386',
        ),
        array(
            'year'  => '2021',
            'type'  => 'Artigo de Periódico',
            'title' => 'Integrated UPLC-HRMS, chemometric tools, and metabolomic analysis of forage palm (Opuntia spp. and Nopalea spp.) to define biomarkers associated with non-susceptibility to Carmine Cochineal (Dactylopius opuntiae)',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/69388',
        ),
        array(
            'year'  => '2020',
            'type'  => 'Livro',
            'title' => 'Adsorção: aspectos teóricos e aplicações ambientais',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/10267',
        ),
        array(
            'year'  => '2019',
            'type'  => 'Artigo de Periódico',
            'title' => 'Zinc ferrite nanoparticles via coprecipitation modified method: glycerol as structure directing and stabilizing agent',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/66846',
        ),
        array(
            'year'  => '2018',
            'type'  => 'Artigo de Evento',
            'title' => 'Remoção de metais tóxicos através dos resíduos de cinzas de lodo de fossa séptica',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/54740',
        ),
        array(
            'year'  => '2017',
            'type'  => 'Artigo de Periódico',
            'title' => 'Strategy for correction of matrix effect on the determination of pesticides in water bodies using SPME-GC-FID',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/61477',
        ),
        array(
            'year'  => '2016',
            'type'  => 'Artigo de Evento',
            'title' => 'Desenvolvimento e validação de metodologia para determinação de interferentes endócrinos em águas superficiais',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/54095',
        ),
        array(
            'year'  => '2015',
            'type'  => 'Artigo de Periódico',
            'title' => 'Carbonyl compounds from urban activities and their associated cancer risks: The influence of seasonality on air quality (Fortaleza-Ce, Brazil)',
            'url'   => 'https://repositorio.ufc.br/handle/riufc/72049',
        ),
    );
    $publicacoes_home = cromatografia_get_publicacoes( 'geral', $fallback_publicacoes_home, 6 );
    $split_index      = (int) ceil( count( $publicacoes_home ) / 2 );
    $pubs_recentes    = array_slice( $publicacoes_home, 0, $split_index );
    $pubs_acervo      = array_slice( $publicacoes_home, $split_index );
    ?>
    <section id="timeline" class="section-editorial section-ivory">
      <div class="site-container">
        <div class="contrast-cards-layout">
          <div class="contrast-intro">
            <span class="eyebrow-label">Produção Científica</span>
            <h2 class="section-serif-title">Publicações Científicas</h2>
            <p>
              Artigos em periódicos internacionais, teses, livros e trabalhos apresentados em eventos sobre cromatografia, monitoramento ambiental e tratamento de efluentes.
            </p>
            <div class="contrast-actions">
              <a
                href="<?php echo esc_url( home_url( '/publicacoes' ) ); ?>"
                class="btn-brand"
              >
                Ver todas as publicações <span aria-hidden="true">→</span>
              </a>
              <a
                href="https://repositorio.ufc.br/"
                target="_blank"
                rel="noopener noreferrer"
                class="contrast-secondary-link"
              >
                Repositório Institucional UFC <span aria-hidden="true">↗</span>
              </a>
            </div>
          </div>

          <div class="contrast-card contrast-card-solid">
            <h3>Publicações Recentes</h3>
            <ul class="contrast-pub-list">
              <?php foreach ( $pubs_recentes as $pub ) : ?>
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
          </div>

          <div class="contrast-card contrast-card-soft">
            <h3>Acervo Selecionado</h3>
            <?php if ( ! empty( $pubs_acervo ) ) : ?>
              <ul class="contrast-pub-list">
                <?php foreach ( $pubs_acervo as $pub ) : ?>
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
            <?php else : ?>
              <p class="contrast-empty-note">
                Explore o histórico completo de artigos, teses, dissertações e capítulos publicados pelo grupo e pelos seis laboratórios.
              </p>
              <div class="contrast-card-footer">
                <a href="<?php echo esc_url( home_url( '/publicacoes' ) ); ?>" class="square-arrow-link square-arrow-link-sm">
                  <span class="square-arrow-box" aria-hidden="true">→</span>
                  <span>Explorar acervo completo</span>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. NOSSOS LIVROS — CARDS VERTICAIS LIMPOS (Referência: Elysian) -->
    <?php
    $fallback_livros = array(
        array(
            'title' => 'Processos Oxidativos Avançados: Fundamentos e Aplicações',
            'year'  => '2017',
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/32127/1/2017_liv_rfnascimento.pdf',
            'image' => 'poas.jpg',
            'alt'   => 'Livro sobre Processos Oxidativos Avançados (POAs)',
        ),
        array(
            'title' => 'Cromatografia: Princípios Básicos e Aplicações',
            'year'  => '2018',
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/39260/1/2018_liv_rfnascimento.pdf',
            'image' => 'cromatografia.png',
            'alt'   => 'Livro sobre Cromatografia',
        ),
        array(
            'title' => 'Adsorção: Aspectos Teóricos e Aplicações Ambientais',
            'year'  => '2020',
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/53271/1/2020_liv_rfnascimento.pdf',
            'image' => 'adsorcao.jpg',
            'alt'   => 'Livro sobre Adsorção',
        ),
        array(
            'title' => 'Processos Eletrolíticos Aplicados ao Tratamento de Água',
            'year'  => '2021',
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/58652/1/2021_liv_rfnascimento.pdf',
            'image' => 'processos-eletroliticos.jpg',
            'alt'   => 'Livro sobre Processos Eletrolíticos',
        ),
        array(
            'title' => 'Uso de Bioadsorventes na Remoção de Poluentes',
            'year'  => '2014',
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/19569/1/2014-liv_rfnascimento.pdf',
            'image' => 'bioadsorventes-capa.jpg',
            'alt'   => 'Livro sobre Uso de Bioadsorventes',
        ),
    );
    $livros_home = cromatografia_get_livros( $fallback_livros );
    ?>
    <section id="publicacoes" class="section-editorial section-white">
      <div class="site-container">
        <div class="books-header-center">
          <span class="eyebrow-label">Biblioteca Aberta</span>
          <h2 class="section-serif-title">Nossos Livros</h2>
          <p>Obras técnicas publicadas pelo grupo e disponibilizadas em acesso aberto pelo Repositório Institucional da UFC.</p>
        </div>

        <div class="elysian-books-grid">
          <?php foreach ( $livros_home as $livro ) : ?>
            <article class="elysian-book-card">
              <div class="elysian-book-cover">
                <?php if ( ! empty( $livro['url'] ) ) : ?>
                  <a href="<?php echo esc_url( $livro['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                <?php endif; ?>

                <?php
                if ( ! empty( $livro['attachment_id'] ) ) {
                    echo wp_get_attachment_image(
                        (int) $livro['attachment_id'],
                        'medium_large',
                        false,
                        array(
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                            'alt'      => $livro['alt'] ?? '',
                        )
                    );
                } elseif ( ! empty( $livro['image'] ) ) {
                    ?>
                    <img
                      src="<?php echo esc_url( $theme_uri . '/assets/img/books/' . $livro['image'] ); ?>"
                      alt="<?php echo esc_attr( $livro['alt'] ?? '' ); ?>"
                      loading="lazy"
                      decoding="async"
                    />
                    <?php
                }
                ?>

                <?php if ( ! empty( $livro['url'] ) ) : ?>
                  </a>
                <?php endif; ?>
              </div>

              <div class="elysian-book-body">
                <h3>
                  <?php if ( ! empty( $livro['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $livro['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                      <?php echo esc_html( $livro['title'] ?? 'Publicação UFC' ); ?>
                    </a>
                  <?php else : ?>
                    <?php echo esc_html( $livro['title'] ?? 'Publicação UFC' ); ?>
                  <?php endif; ?>
                </h3>

                <div class="elysian-book-footer">
                  <span class="book-repo-label">
                    Repositório UFC <?php echo ! empty( $livro['year'] ) ? '· ' . esc_html( $livro['year'] ) : ''; ?>
                  </span>
                  <?php if ( ! empty( $livro['url'] ) ) : ?>
                    <a
                      href="<?php echo esc_url( $livro['url'] ); ?>"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="book-free-tag"
                    >
                      Gratuito ↗
                    </a>
                  <?php else : ?>
                    <span class="book-free-tag">Gratuito</span>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 8. COORDENAÇÃO (Referência: Buriver) -->
    <?php get_template_part( 'template-parts/section-coordenacao' ); ?>
  </main>

<?php get_footer(); ?>
