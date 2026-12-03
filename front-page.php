<?php
get_header();
$theme_uri = get_template_directory_uri();
$brand_uri = $theme_uri . '/assets/img/brand/';

// Puxa as notícias recentes (a 1ª alimenta o banner de destaque no topo, no estilo ArtCraft)
$busca_noticias_home = new WP_Query(
    array(
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'no_found_rows'  => true,
    )
);
$noticias_posts = ! empty( $busca_noticias_home->posts ) ? $busca_noticias_home->posts : array();
$ultima_noticia = ! empty( $noticias_posts ) ? $noticias_posts[0] : null;
?>

  <main class="shell-main">
    <div class="shell-container">

      <?php if ( $ultima_noticia ) : ?>
        <!-- Banner superior de destaque (referência ArtCraft) -->
        <div class="notice-banner" role="region" aria-label="Última notícia">
          <div class="notice-banner-left">
            <span class="notice-badge">NOTÍCIA</span>
            <span class="notice-text"><?php echo esc_html( get_the_title( $ultima_noticia ) ); ?></span>
          </div>
          <div class="notice-banner-right">
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="mono-link">TODAS ↗</a>
            <a href="<?php echo esc_url( get_permalink( $ultima_noticia ) ); ?>" class="btn-solid btn-compact">LER NOTÍCIA</a>
          </div>
        </div>
      <?php endif; ?>

      <!-- Hero Split Frame -->
      <section id="hero" class="frame-block hero-frame">
        <div class="hero-split">
          <div class="hero-left-cell">
            <div class="cell-meta-bar">
              <span class="mono-code">UFC · CAMPUS DO PICI · BLOCO 939</span>
              <span class="mono-code-accent">6 LABORATÓRIOS</span>
            </div>
            <div class="hero-body">
              <h1 class="hero-title">
                Análises em <span class="accent-word">cromatografia</span> e produção científica de alta precisão
              </h1>
              <p class="hero-desc">
                Mais de 10 anos desenvolvendo metodologias analíticas, tratamento avançado de águas e efluentes e formando pesquisadores no Departamento de Química Analítica e Físico-Química da UFC.
              </p>
              <div class="hero-btn-row">
                <a href="#linhasPesquisa" class="btn-solid">EXPLORAR LABORATÓRIOS</a>
                <a href="#sobre-nos" class="btn-ghost">SOBRE O GRUPO</a>
              </div>
            </div>
          </div>

          <div class="hero-right-cell">
            <div class="cell-meta-bar">
              <span class="mono-code">INSTRUMENTAÇÃO · GC-BID</span>
              <span class="mono-code">DQAFQ</span>
            </div>
            <div class="hero-media">
              <img
                src="<?php echo esc_url( $theme_uri . '/assets/img/labs/gc-bid.png' ); ?>"
                alt="Equipamento de cromatografia gasosa GC-BID do Grupo de Cromatografia"
              />
            </div>
          </div>
        </div>
      </section>

      <!-- SUÍTE DE LABORATÓRIOS (Grade arquitetural 3x2 — assinatura ArtCraft) -->
      <?php
      $labs_suite = array(
          array(
              'code'     => '01',
              'slug'     => 'croma',
              'prefix'   => 'Lab',
              'accent'   => 'Croma',
              'color'    => 'var(--lab-croma)',
              'logo'     => 'logo-labcroma-branco.svg',
              'subtitle' => 'Cromatografia gasosa e emissões',
              'tag'      => 'CG-MS · CG-BID · CG-FID',
              'desc'     => 'Desenvolvimento de métodos cromatográficos para gases, compostos orgânicos voláteis e monitoramento atmosférico.',
              'coord'    => 'Prof. Dr. Ronaldo F. do Nascimento',
              'keywords' => 'labcroma croma cromatografia gasosa gc-ms gc-bid gc-fid gases poluicao atmosferica',
          ),
          array(
              'code'     => '02',
              'slug'     => 'labpoa',
              'prefix'   => 'Lab',
              'accent'   => 'POA',
              'color'    => 'var(--lab-labpoa)',
              'logo'     => 'logo-labpoa-branco.svg',
              'subtitle' => 'Processos oxidativos avançados',
              'tag'      => 'POA · HIDROGÊNIO · EFLUENTES',
              'desc'     => 'Tratamento eletroquímico de efluentes industriais simultâneo à produção de hidrogênio de baixa emissão.',
              'coord'    => 'Prof. Dr. Ronaldo F. do Nascimento',
              'keywords' => 'labpoa poa oxidativos efluentes hidrogenio eletrocoagulacao cot toc',
          ),
          array(
              'code'     => '03',
              'slug'     => 'lat',
              'prefix'   => '',
              'accent'   => 'LAT',
              'color'    => 'var(--lab-lat)',
              'logo'     => 'logo-lat-branco.svg',
              'subtitle' => 'Análise de traços e contaminantes',
              'tag'      => 'HPLC · FAAS · TRAÇOS',
              'desc'     => 'Detecção em níveis ultrabaixos de pesticidas, HPAs, metais pesados e contaminantes emergentes.',
              'coord'    => 'Prof. Dr. Ronaldo F. do Nascimento',
              'keywords' => 'lat tracos hplc faas pesticidas hpas metais contaminantes emergentes',
          ),
          array(
              'code'     => '04',
              'slug'     => 'lanagua',
              'prefix'   => 'Lan',
              'accent'   => 'agua',
              'color'    => 'var(--lab-lanagua)',
              'logo'     => 'logo-lanagua-branco.svg',
              'subtitle' => 'Qualidade de água e adsorção',
              'tag'      => 'ADSORÇÃO · CROMATOGRAFIA DE ÍONS',
              'desc'     => 'Materiais adsorventes para remoção de poluentes e análise de íons inorgânicos e orgânicos em matrizes aquosas.',
              'coord'    => 'Prof. Dr. Ronaldo F. do Nascimento',
              'keywords' => 'lanagua agua adsorcao ions cromatografia monitoramento ambiental uv-vis',
          ),
          array(
              'code'     => '05',
              'slug'     => 'labitech',
              'prefix'   => 'Lab',
              'accent'   => 'Itech',
              'color'    => 'var(--lab-labitech)',
              'logo'     => 'logo-labitech-branco.svg',
              'subtitle' => 'Inovação em tecnologias renováveis',
              'tag'      => 'AUTOMAÇÃO · PROTOTIPAGEM · H2',
              'desc'     => 'Protótipos piloto de tratamento eletrolítico integrados à automação, energia limpa e economia circular.',
              'coord'    => 'Prof. Dr. Ronaldo F. do Nascimento',
              'keywords' => 'labitech renovaveis automacao prototipos impressora 3d hidrogenio economia circular',
          ),
          array(
              'code'     => '06',
              'slug'     => 'lta',
              'prefix'   => '',
              'accent'   => 'LTA',
              'color'    => 'var(--lab-lta)',
              'logo'     => 'logo-lta-branco.png',
              'subtitle' => 'Tecnologias analíticas',
              'tag'      => 'VALIDAÇÃO · PREPARO DE AMOSTRAS',
              'desc'     => 'Desenvolvimento e validação de metodologias analíticas inovadoras e química analítica ambiental.',
              'coord'    => 'Prof. Dr. Jhonyson A. C. Guedes',
              'keywords' => 'lta tecnologias analiticas jhonyson validacao preparo amostras quimica ambiental',
          ),
      );
      ?>
      <section id="linhasPesquisa" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">SUÍTE DE LABORATÓRIOS (6)</span>
          </div>
          <div class="toolbar-right">
            <label for="lab-search" class="sr-only">Buscar laboratório</label>
            <input
              id="lab-search"
              type="search"
              class="toolbar-input"
              placeholder="Buscar laboratório ou técnica..."
              autocomplete="off"
            />
            <div class="view-toggle" role="group" aria-label="Modo de visualização">
              <button type="button" class="view-btn is-active" data-view="grid" aria-label="Grade" title="Grade">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="1" y="1" width="6" height="6"/><rect x="9" y="1" width="6" height="6"/><rect x="1" y="9" width="6" height="6"/><rect x="9" y="9" width="6" height="6"/></svg>
              </button>
              <button type="button" class="view-btn" data-view="list" aria-label="Lista" title="Lista">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><rect x="1" y="2" width="14" height="2.5"/><rect x="1" y="6.75" width="14" height="2.5"/><rect x="1" y="11.5" width="14" height="2.5"/></svg>
              </button>
            </div>
          </div>
        </div>

        <div class="suite-grid" id="labs-suite-grid">
          <?php foreach ( $labs_suite as $lab ) : ?>
            <article class="suite-cell" data-search="<?php echo esc_attr( $lab['keywords'] ); ?>">
              <div class="cell-meta-bar">
                <span class="mono-code">LAB <?php echo esc_html( $lab['code'] ); ?> → <span style="color: <?php echo esc_attr( $lab['color'] ); ?>"><?php echo esc_html( strtoupper( $lab['prefix'] . $lab['accent'] ) ); ?></span></span>
                <a href="<?php echo esc_url( home_url( '/' . $lab['slug'] ) ); ?>" class="mono-link">ACESSAR ↗</a>
              </div>

              <div class="suite-cell-body">
                <div class="suite-identity">
                  <div class="suite-icon-box" style="--cell-accent: <?php echo esc_attr( $lab['color'] ); ?>;">
                    <img
                      src="<?php echo esc_url( $brand_uri . $lab['logo'] ); ?>"
                      alt="<?php echo esc_attr( 'Logo ' . $lab['prefix'] . $lab['accent'] ); ?>"
                      loading="lazy"
                    />
                  </div>
                  <div class="suite-title-wrap">
                    <div class="suite-title-line">
                      <h3><?php echo esc_html( $lab['prefix'] ); ?><span style="color: <?php echo esc_attr( $lab['color'] ); ?>"><?php echo esc_html( $lab['accent'] ); ?></span></h3>
                      <span class="micro-badge">UFC · DQAFQ</span>
                    </div>
                    <p class="suite-subtitle"><?php echo esc_html( $lab['subtitle'] ); ?></p>
                  </div>
                </div>

                <div class="amber-tag"><?php echo esc_html( $lab['tag'] ); ?></div>

                <p class="suite-desc"><?php echo esc_html( $lab['desc'] ); ?></p>
                <p class="suite-footnote">Coordenação: <?php echo esc_html( $lab['coord'] ); ?></p>

                <div class="suite-actions">
                  <a href="<?php echo esc_url( home_url( '/' . $lab['slug'] ) ); ?>" class="btn-solid btn-block">
                    EXPLORAR <?php echo esc_html( strtoupper( $lab['prefix'] . $lab['accent'] ) ); ?>
                  </a>
                  <a href="<?php echo esc_url( home_url( '/' . $lab['slug'] . '#equipamentos' ) ); ?>" class="btn-square" title="Equipamentos" aria-label="Ver equipamentos">
                    ↗
                  </a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- NOTÍCIAS RECENTES -->
      <section id="noticias" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">NOTÍCIAS RECENTES</span>
          </div>
          <div class="toolbar-right">
            <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-ghost btn-compact">VER TODAS AS NOTÍCIAS ↗</a>
          </div>
        </div>

        <div class="suite-grid">
          <?php
          if ( $busca_noticias_home->have_posts() ) :
              $count = 0;
              while ( $busca_noticias_home->have_posts() && $count < 3 ) :
                  $busca_noticias_home->the_post();
                  $count++;
                  ?>
                  <article class="suite-cell news-cell">
                    <div class="cell-meta-bar">
                      <time class="mono-code" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( strtoupper( get_the_date( 'd M Y' ) ) ); ?>
                      </time>
                      <a href="<?php the_permalink(); ?>" class="mono-link">ARTIGO ↗</a>
                    </div>

                    <a href="<?php the_permalink(); ?>" class="news-thumb">
                      <?php
                      if ( has_post_thumbnail() ) {
                          the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                      }
                      ?>
                    </a>

                    <div class="suite-cell-body">
                      <h3 class="news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                      <div class="suite-desc news-excerpt"><?php the_excerpt(); ?></div>
                      <div class="suite-actions">
                        <a href="<?php the_permalink(); ?>" class="btn-ghost btn-block">LER NOTÍCIA</a>
                      </div>
                    </div>
                  </article>
                  <?php
              endwhile;
              wp_reset_postdata();
          else :
              ?>
              <div class="empty-cell">Nenhuma notícia publicada no momento.</div>
          <?php endif; ?>
        </div>
      </section>

      <!-- NOSSOS LIVROS -->
      <?php
      $fallback_livros = array(
          array(
              'title' => 'Processos Oxidativos Avançados',
              'year'  => '2017',
              'url'   => 'https://repositorio.ufc.br/bitstream/riufc/32127/1/2017_liv_rfnascimento.pdf',
              'image' => 'poas.jpg',
              'alt'   => 'Livro sobre Processos Oxidativos Avançados (POAs)',
          ),
          array(
              'title' => 'Cromatografia',
              'year'  => '2018',
              'url'   => 'https://repositorio.ufc.br/bitstream/riufc/39260/1/2018_liv_rfnascimento.pdf',
              'image' => 'cromatografia.png',
              'alt'   => 'Livro sobre Cromatografia',
          ),
          array(
              'title' => 'Adsorção',
              'year'  => '2020',
              'url'   => 'https://repositorio.ufc.br/bitstream/riufc/53271/1/2020_liv_rfnascimento.pdf',
              'image' => 'adsorcao.jpg',
              'alt'   => 'Livro sobre Adsorção',
          ),
          array(
              'title' => 'Processos Eletrolíticos',
              'year'  => '2021',
              'url'   => 'https://repositorio.ufc.br/bitstream/riufc/58652/1/2021_liv_rfnascimento.pdf',
              'image' => 'processos-eletroliticos.jpg',
              'alt'   => 'Livro sobre Processos Eletrolíticos',
          ),
          array(
              'title' => 'Uso de Bioadsorventes',
              'year'  => '2014',
              'url'   => 'https://repositorio.ufc.br/bitstream/riufc/19569/1/2014-liv_rfnascimento.pdf',
              'image' => 'bioadsorventes-capa.jpg',
              'alt'   => 'Livro sobre Uso de Bioadsorventes',
          ),
      );
      $livros_home = cromatografia_get_livros( $fallback_livros );
      ?>
      <section id="publicacoes" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">BIBLIOTECA ABERTA · LIVROS GRATUITOS</span>
          </div>
          <div class="toolbar-right">
            <a href="https://repositorio.ufc.br/simple-search?location=%2F&query=Ronaldo+Ferreira+do+Nascimento&rpp=10&sort_by=score&order=desc&filter_field_1=type&filter_type_1=equals&filter_value_1=Livro" target="_blank" rel="noopener noreferrer" class="btn-solid btn-compact">REPOSITÓRIO UFC ↗</a>
          </div>
        </div>

        <div class="books-grid">
          <?php foreach ( $livros_home as $idx => $livro ) : ?>
            <article class="suite-cell book-cell">
              <div class="cell-meta-bar">
                <span class="mono-code"><?php echo esc_html( ! empty( $livro['year'] ) ? $livro['year'] : sprintf( 'LIVRO %02d', $idx + 1 ) ); ?></span>
                <span class="mono-code">PDF</span>
              </div>

              <div class="book-cover-wrap">
                <?php
                if ( ! empty( $livro['attachment_id'] ) ) {
                    echo wp_get_attachment_image(
                        (int) $livro['attachment_id'],
                        'medium_large',
                        false,
                        array(
                            'loading' => 'lazy',
                            'alt'     => $livro['alt'] ?? '',
                        )
                    );
                } elseif ( ! empty( $livro['image'] ) ) {
                    ?>
                    <img
                      src="<?php echo esc_url( $theme_uri . '/assets/img/books/' . $livro['image'] ); ?>"
                      alt="<?php echo esc_attr( $livro['alt'] ?? '' ); ?>"
                      loading="lazy"
                    />
                    <?php
                }
                ?>
              </div>

              <div class="book-cell-footer">
                <?php if ( ! empty( $livro['title'] ) ) : ?>
                  <h3 class="book-cell-title"><?php echo esc_html( $livro['title'] ); ?></h3>
                <?php endif; ?>
                <?php if ( ! empty( $livro['url'] ) ) : ?>
                  <a href="<?php echo esc_url( $livro['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn-ghost btn-block btn-compact">
                    BAIXAR PDF ↗
                  </a>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- PUBLICAÇÕES (Grade / Índice Cronológico) -->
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
      $publicacoes_home = cromatografia_get_publicacoes( 'geral', $fallback_publicacoes_home );
      ?>
      <section id="timeline" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">PUBLICAÇÕES EM DESTAQUE (<?php echo esc_html( count( $publicacoes_home ) ); ?>)</span>
          </div>
          <div class="toolbar-right">
            <span class="mono-code">2015 — 2025</span>
          </div>
        </div>

        <ul class="pub-index-list">
          <?php foreach ( $publicacoes_home as $pub ) : ?>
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
                  <a href="<?php echo esc_url( $pub['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="mono-link">ACESSAR ↗</a>
                <?php else : ?>
                  <span class="mono-code">—</span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <!-- SOBRE NÓS -->
      <section id="sobre-nos" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">SOBRE O GRUPO</span>
          </div>
          <div class="toolbar-right">
            <span class="mono-code">HISTÓRICO & MISSÃO</span>
          </div>
        </div>

        <div class="about-split-frame">
          <div class="about-specs-cell">
            <dl class="specs-list">
              <div class="spec-row">
                <dt>INSTITUIÇÃO</dt>
                <dd>Universidade Federal do Ceará (UFC)</dd>
              </div>
              <div class="spec-row">
                <dt>DEPARTAMENTO</dt>
                <dd>Química Analítica e Físico-Química (DQAFQ)</dd>
              </div>
              <div class="spec-row">
                <dt>ATUAÇÃO</dt>
                <dd>Cromatografia (GC/HPLC), Adsorção, POAs, Análise de Traços e Tecnologias Analíticas</dd>
              </div>
              <div class="spec-row">
                <dt>PRODUÇÃO</dt>
                <dd>186+ artigos · 20 capítulos · 9 livros abertos</dd>
              </div>
              <div class="spec-row">
                <dt>LOCALIZAÇÃO</dt>
                <dd>Campus do Pici — Bloco 939, Fortaleza-CE</dd>
              </div>
            </dl>
          </div>

          <div class="about-text-cell">
            <p>
              Fundado sob a liderança do Prof. Dr. Ronaldo Ferreira do Nascimento, o Grupo de Cromatografia da UFC consolidou-se como uma referência nacional no desenvolvimento de métodos analíticos de alta precisão. Com origem no Departamento de Química Analítica e Físico-Química, o grupo nasceu da necessidade de aplicar técnicas cromatográficas avançadas para solucionar desafios ambientais e industriais complexos. Ao longo das décadas, o laboratório evoluiu de uma unidade de pesquisa acadêmica para um centro de excelência, formando mestres e doutores que hoje ocupam posições de destaque na ciência e na indústria brasileira.
            </p>
            <p>
              Nossa expertise está centrada no uso estratégico da Cromatografia Gasosa (GC) e Líquida (HPLC), aliada ao desenvolvimento de novos materiais adsorventes para o tratamento de águas e efluentes. O grupo destaca-se pela produção científica robusta, incluindo a publicação de livros fundamentais para a área e o desenvolvimento de metodologias para a detecção de contaminantes em níveis de traços. Buscamos constantemente a inovação tecnológica, integrando a química analítica fundamental com aplicações práticas que visam a sustentabilidade e a preservação dos recursos hídricos, especialmente no contexto do semiárido nordestino.
            </p>
            <p>
              O compromisso com a excelência acadêmica e a colaboração interdisciplinar define a nossa identidade. Além de manter parcerias com programas de pós-graduação em Química e Engenharia Civil, o grupo atua na interface entre a pesquisa básica e a prestação de serviços tecnológicos. Nossa infraestrutura e corpo técnico estão dedicados a transformar o conhecimento científico em soluções reais, promovendo avanços significativos na monitoração de poluentes e na purificação de matrizes ambientais, sempre pautados pela ética e pelo rigor metodológico que são marcas registradas da UFC.
            </p>
          </div>
        </div>
      </section>

      <?php get_template_part( 'template-parts/section-coordenacao' ); ?>

      <!-- CONTATO -->
      <section id="contato-index" class="suite-section">
        <div class="toolbar-row">
          <div class="toolbar-left">
            <span class="toolbar-title">CONTATO & LOCALIZAÇÃO</span>
          </div>
          <div class="toolbar-right">
            <a href="https://maps.app.goo.gl/mKpCmsMdut5kbHBh7" target="_blank" rel="noopener noreferrer" class="mono-link">GOOGLE MAPS ↗</a>
          </div>
        </div>

        <div class="contact-strip-grid">
          <div class="contact-strip-cell">
            <span class="mono-code">E-MAIL</span>
            <a href="mailto:laboratoriopoaufc@ufc.com.br" class="contact-value">laboratoriopoaufc@ufc.com.br</a>
          </div>
          <div class="contact-strip-cell">
            <span class="mono-code">DEPARTAMENTO</span>
            <span class="contact-value">Química Analítica e Físico-Química (Bloco 939)</span>
          </div>
          <div class="contact-strip-cell">
            <span class="mono-code">ENDEREÇO</span>
            <span class="contact-value">Campus do Pici · CEP 60440-900 · Fortaleza-CE</span>
          </div>
        </div>
      </section>

    </div>
  </main>

<?php get_footer(); ?>
