<?php
get_header();
$theme_uri = get_template_directory_uri();
?>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <div class="hero-container">
        <div class="hero-content">
          <span class="hero-badge">
            <span class="hero-badge-dot" aria-hidden="true"></span>
            Universidade Federal do Ceará • DQAFQ
          </span>

          <h1 class="hero-title">
            Análises poderosas em cromatografia e produção
            <span class="hero-highlight">científica</span> de alta qualidade
          </h1>

          <p class="ptext">
            Mais de uma década desenvolvendo metodologias analíticas de precisão, tecnologias ambientais sustentáveis e formando pesquisadores de referência.
          </p>

          <div class="hero-actions">
            <a href="#linhasPesquisa" class="btn-primary">
              Explorar Laboratórios <span aria-hidden="true">→</span>
            </a>
            <a href="#sobre-nos" class="btn-outline">
              Sobre o Grupo
            </a>
          </div>

          <div class="hero-stats" aria-label="Indicadores do Grupo de Cromatografia">
            <div class="hero-stat">
              <strong>+10 anos</strong>
              <span>de pesquisa na UFC</span>
            </div>
            <div class="hero-stat">
              <strong>6</strong>
              <span>laboratórios integrados</span>
            </div>
            <div class="hero-stat">
              <strong>180+</strong>
              <span>artigos publicados</span>
            </div>
            <div class="hero-stat">
              <strong>9 livros</strong>
              <span>acesso gratuito</span>
            </div>
          </div>
        </div>

        <div class="hero-img">
          <div class="hero-img-frame">
            <img
              src="<?php echo esc_url( $theme_uri . '/assets/img/labs/gc-bid.png' ); ?>"
              alt="Equipamento de cromatografia gasosa GC-BID do Grupo de Cromatografia"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Seção Sobre Nós -->
    <section id="sobre-nos" class="section-block section-alt reveal">
      <div class="sobre-nos-container section-container">
        <div class="sobre-nos-grid">
          <div class="sobre-nos-aside">
            <span class="section-eyebrow">Nossa História</span>
            <h2 class="titulo-sobre">Sobre Nós</h2>
            <div class="sobre-highlights-card">
              <div class="sobre-highlight-item">
                <strong>Origem Acadêmica</strong>
                <span>Departamento de Química Analítica e Físico-Química (UFC)</span>
              </div>
              <div class="sobre-highlight-item">
                <strong>Foco Científico</strong>
                <span>GC, HPLC, adsorção, processos oxidativos e tecnologias analíticas</span>
              </div>
              <div class="sobre-highlight-item">
                <strong>Formação & Impacto</strong>
                <span>Pós-Graduação em Química e Engenharia Civil no semiárido nordestino</span>
              </div>
            </div>
          </div>

          <div class="sobre-nos-content">
            <p class="sobre-nos-texto">
              Fundado sob a liderança do Prof. Dr. Ronaldo Ferreira do Nascimento, o Grupo de Cromatografia da UFC consolidou-se como uma referência nacional no desenvolvimento de métodos analíticos de alta precisão. Com origem no Departamento de Química Analítica e Físico-Química, o grupo nasceu da necessidade de aplicar técnicas cromatográficas avançadas para solucionar desafios ambientais e industriais complexos. Ao longo das décadas, o laboratório evoluiu de uma unidade de pesquisa acadêmica para um centro de excelência, formando mestres e doutores que hoje ocupam posições de destaque na ciência e na indústria brasileira.
            </p>
            <p class="sobre-nos-texto">
              Nossa expertise está centrada no uso estratégico da Cromatografia Gasosa (GC) e Líquida (HPLC), aliada ao desenvolvimento de novos materiais adsorventes para o tratamento de águas e efluentes. O grupo destaca-se pela produção científica robusta, incluindo a publicação de livros fundamentais para a área e o desenvolvimento de metodologias para a detecção de contaminantes em níveis de traços. Buscamos constantemente a inovação tecnológica, integrando a química analítica fundamental com aplicações práticas que visam a sustentabilidade e a preservação dos recursos hídricos, especialmente no contexto do semiárido nordestino.
            </p>
            <p class="sobre-nos-texto">
              O compromisso com a excelência acadêmica e a colaboração interdisciplinar define a nossa identidade. Além de manter parcerias com programas de pós-graduação em Química e Engenharia Civil, o grupo atua na interface entre a pesquisa básica e a prestação de serviços tecnológicos. Nossa infraestrutura e corpo técnico estão dedicados a transformar o conhecimento científico em soluções reais, promovendo avanços significativos na monitoração de poluentes e na purificação de matrizes ambientais, sempre pautados pela ética e pelo rigor metodológico que são marcas registradas da UFC.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Seção Notícias -->
    <section id="noticias" class="section-block reveal">
      <div class="noticias-container section-container">
        <div class="section-header-row">
          <div>
            <span class="section-eyebrow">Atualizações</span>
            <h2 class="titulo-noticias">Últimas Notícias</h2>
          </div>
          <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="btn-outline btn-sm">
            Ver todas as notícias <span aria-hidden="true">→</span>
          </a>
        </div>

        <div class="noticias-home-grid">
          <?php
          $busca_noticias_home = new WP_Query(
              array(
                  'post_type'      => 'post',
                  'posts_per_page' => 6,
                  'no_found_rows'  => true,
              )
          );

          if ( $busca_noticias_home->have_posts() ) :
              while ( $busca_noticias_home->have_posts() ) :
                  $busca_noticias_home->the_post();
                  ?>
                  <article class="noticia-card">
                    <a href="<?php the_permalink(); ?>" class="noticia-imagem">
                      <?php
                      if ( has_post_thumbnail() ) {
                          the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                      }
                      ?>
                    </a>

                    <div class="noticia-body">
                      <time class="noticia-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date() ); ?>
                      </time>
                      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                      <div class="noticia-excerpt"><?php the_excerpt(); ?></div>
                      <a href="<?php the_permalink(); ?>" class="noticia-read-more">
                        Ler notícia <span aria-hidden="true">→</span>
                      </a>
                    </div>
                  </article>
                  <?php
              endwhile;
              wp_reset_postdata();
          else :
              ?>
              <p class="empty-state">Nenhuma notícia publicada no momento.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Seção de Laboratórios / Linhas de Pesquisa -->
    <section id="linhasPesquisa" class="section-block section-alt reveal">
      <div class="section-container">
        <div class="section-header-row">
          <div>
            <span class="section-eyebrow">Estrutura de Pesquisa</span>
            <h2 class="titulo-contato">Nossos Laboratórios</h2>
          </div>
          <div class="labs-quick-pills" aria-label="Acesso rápido aos laboratórios">
            <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="lab-pill">LabCroma</a>
            <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="lab-pill">LabPOA</a>
            <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="lab-pill">LAT</a>
            <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="lab-pill">Lanagua</a>
            <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="lab-pill">LabItech</a>
            <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="lab-pill">LTA</a>
          </div>
        </div>

        <div class="swiper swiper-pesquisa">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/gc-ms.png' ); ?>"
                  alt="Linhas de pesquisa — LabCroma (GC-MS)"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Cromatografia Gasosa Avançada</span>
                  <h3>LabCroma</h3>
                  <p>Análise de gases, emissões atmosféricas e compostos orgânicos por CG-MS, CG-BID e CG-FID.</p>
                  <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="caixaLink">
                    Explorar LabCroma <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/toc.png' ); ?>"
                  alt="Linhas de pesquisa — LabPOA (TOC)"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Processos Oxidativos Avançados</span>
                  <h3>LabPOA</h3>
                  <p>Tratamento de efluentes industriais e produção de hidrogênio de baixa emissão de carbono.</p>
                  <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="caixaLink">
                    Explorar LabPOA <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/hplc-dad.png' ); ?>"
                  alt="Linhas de pesquisa — LAT (HPLC)"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Análise de Traços</span>
                  <h3>LAT</h3>
                  <p>Detecção de contaminantes emergentes, pesticidas, HPAs e metais em níveis ultrabaixos.</p>
                  <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="caixaLink">
                    Explorar LAT <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/ics.png' ); ?>"
                  alt="Linhas de pesquisa — Lanagua (Cromatografia de Íons)"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Análise de Água e Adsorção</span>
                  <h3>Lanagua</h3>
                  <p>Processos de adsorção, cromatografia de íons e monitoramento da qualidade ambiental.</p>
                  <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="caixaLink">
                    Explorar Lanagua <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/impressorhorizontal.jpeg' ); ?>"
                  alt="Linhas de pesquisa — LabItech"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Inovação em Tecnologias Renováveis</span>
                  <h3>LabItech</h3>
                  <p>Protótipos piloto, processos eletrolíticos, automação e economia circular com energia limpa.</p>
                  <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="caixaLink">
                    Explorar LabItech <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slidePesquisa">
                <div class="filtro" aria-hidden="true"></div>
                <img
                  src="<?php echo esc_url( $theme_uri . '/assets/img/labs/lta-lab.jpg' ); ?>"
                  alt="Linhas de pesquisa — LTA (Laboratório de Tecnologias Analíticas)"
                  loading="lazy"
                />
                <div class="slide-caption">
                  <span class="slide-tag">Tecnologias Analíticas</span>
                  <h3>LTA</h3>
                  <p>Desenvolvimento e validação de metodologias analíticas inovadoras e química analítica ambiental.</p>
                  <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="caixaLink">
                    Explorar LTA <span aria-hidden="true">→</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-button-prev pesquisa-prev"></div>
          <div class="swiper-button-next pesquisa-next"></div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>

    <!-- Seção publicações (livros) -->
    <?php
    $fallback_livros = array(
        array(
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/32127/1/2017_liv_rfnascimento.pdf',
            'image' => 'poas.jpg',
            'alt'   => 'Livro sobre Processos Oxidativos Avançados (POAs)',
        ),
        array(
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/39260/1/2018_liv_rfnascimento.pdf',
            'image' => 'cromatografia.png',
            'alt'   => 'Livro sobre Cromatografia',
        ),
        array(
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/53271/1/2020_liv_rfnascimento.pdf',
            'image' => 'adsorcao.jpg',
            'alt'   => 'Livro sobre Adsorção',
        ),
        array(
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/58652/1/2021_liv_rfnascimento.pdf',
            'image' => 'processos-eletroliticos.jpg',
            'alt'   => 'Livro sobre Processos Eletrolíticos',
        ),
        array(
            'url'   => 'https://repositorio.ufc.br/bitstream/riufc/19569/1/2014-liv_rfnascimento.pdf',
            'image' => 'bioadsorventes-capa.jpg',
            'alt'   => 'Livro sobre Uso de Bioadsorventes',
        ),
    );
    $livros_home = cromatografia_get_livros( $fallback_livros );
    ?>
    <section id="publicacoes" class="section-block reveal">
      <div class="section-container books-section-inner">
        <div class="section-header section-header-center">
          <span class="section-eyebrow">Biblioteca Aberta</span>
          <h2 class="titulo-publicacoes">Nossos Livros</h2>
          <p class="section-subtitle">Obras de referência em química analítica e ambiental disponíveis gratuitamente pelo Repositório Institucional da UFC.</p>
        </div>

        <div class="swiper galeria-livros">
          <div class="swiper-wrapper">
            <?php foreach ( $livros_home as $livro ) : ?>
              <div class="swiper-slide">
                <div class="card-livro">
                  <?php if ( ! empty( $livro['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $livro['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="book-link">
                  <?php endif; ?>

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

                  <?php if ( ! empty( $livro['url'] ) ) : ?>
                    <span class="book-hover-badge" aria-hidden="true">Baixar PDF ↗</span>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div id="previous-next-livros">
          <div class="swiper-button-prev livros-prev"></div>
          <div class="swiper-button-next livros-next"></div>
        </div>

        <div id="linkRepositorio">
          <a href="https://repositorio.ufc.br/simple-search?location=%2F&query=Ronaldo+Ferreira+do+Nascimento&rpp=10&sort_by=score&order=desc&filter_field_1=type&filter_type_1=equals&filter_value_1=Livro" target="_blank" rel="noopener noreferrer" class="btn-primary">
            Ver todos os livros gratuitamente <span aria-hidden="true">↗</span>
          </a>
        </div>
      </div>
    </section>

    <!-- Seção timeline -->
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
    <section class="timeline-publi reveal" id="timeline">
      <div class="section-container timeline-wrapper">
        <div class="timeline-header">
          <div>
            <span class="section-eyebrow section-eyebrow-light">Produção Científica</span>
            <h2 class="titulo-pesquisas-timeline">Linha do Tempo de Publicações</h2>
          </div>
          <div class="timeline-controls" aria-label="Navegar pelas publicações">
            <button type="button" class="timeline-nav-btn timeline-prev" aria-label="Publicações anteriores">←</button>
            <button type="button" class="timeline-nav-btn timeline-next" aria-label="Próximas publicações">→</button>
          </div>
        </div>

        <div class="timeline-track-scroll">
          <ul class="timeline-cards">
            <?php foreach ( $publicacoes_home as $pub ) : ?>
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

    <?php get_template_part( 'template-parts/section-coordenacao' ); ?>

    <!-- Seção Contato -->
    <section id="contato-index" class="section-block section-alt reveal">
      <div class="section-container">
        <div class="contact-card">
          <div class="contact-card-info">
            <span class="section-eyebrow">Localização & Contato</span>
            <h2 class="titulo-contato">Entre em contato</h2>
            <p class="contact-lead">
              Interessado em parcerias de pesquisa, pós-graduação ou análises tecnológicas? Fale com a nossa equipe.
            </p>
          </div>

          <div class="contact-card-details">
            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
              </span>
              <div>
                <strong>E-mail</strong>
                <a href="mailto:laboratoriopoaufc@ufc.com.br">laboratoriopoaufc@ufc.com.br</a>
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <div>
                <strong>Endereço</strong>
                <span>Departamento de Química Analítica e Físico-Química<br />Campus do Pici — Bloco 939, CEP 60440-900, Fortaleza-CE</span>
              </div>
            </div>

            <a href="https://maps.app.goo.gl/mKpCmsMdut5kbHBh7" target="_blank" rel="noopener noreferrer" class="btn-primary btn-sm">
              Abrir no Google Maps <span aria-hidden="true">↗</span>
            </a>
          </div>
        </div>
      </div>
    </section>

<?php get_footer(); ?>
