<?php
get_header();
$theme_uri = get_template_directory_uri();
?>

    <section id="hero">
      <div class="hero-container">
        <div class="hero-content">
          <h1 class="hero-title">
            Análises poderosas em cromatografia e produção
            <span class="hero-highlight"> científica </span> de alta qualidade
          </h1>
          <p class="ptext">
            +10 anos produzindo conhecimento e divulgando ciência de ponta.
          </p>
          <a
            href="#linhasPesquisa"
            class="arrow-link"
            aria-label="Ver linhas de pesquisa"
          >
            <img
              src="<?php echo esc_url( $theme_uri . '/assets/img/icons/arrow-down.svg' ); ?>"
              alt=""
              role="presentation"
              class="arrow-scroll"
            />
            <span class="arrow-link-label">Saiba mais</span>
          </a>
        </div>
        <div class="hero-img">
          <img
            src="<?php echo esc_url( $theme_uri . '/assets/img/labs/gc-bid.png' ); ?>"
            alt="Equipamento de cromatografia gasosa GC-BID do Grupo de Cromatografia"
          />
        </div>
      </div>
    </section>

    <!-- Seção Sobre Nós -->
    <section id="sobre-nos">
      <div class="sobre-nos-container">
        <h2 class="titulo-sobre">Sobre Nós</h2>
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
    </section>

    <section id="noticias">
      <div class="noticias-container">
        <h2 class="titulo-noticias">Notícias</h2>

        <div class="noticias-scroll">
          <?php
          $busca_noticias_home = new WP_Query(
              array(
                  'post_type'      => 'post',
                  'posts_per_page' => 5,
              )
          );

          if ( $busca_noticias_home->have_posts() ) :
              while ( $busca_noticias_home->have_posts() ) :
                  $busca_noticias_home->the_post();
                  ?>
                  <article class="noticia-card">
                    <div class="noticia-imagem">
                      <?php
                      if ( has_post_thumbnail() ) {
                          the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                      } else {
                          echo '<img src="' . esc_url( cromatografia_news_fallback_image() ) . '" alt="' . esc_attr( get_the_title() ) . '" class="noticia-imagem-fallback" loading="lazy" />';
                      }
                      ?>
                    </div>

                    <h3><?php the_title(); ?></h3>

                    <?php the_excerpt(); ?>

                    <a href="<?php the_permalink(); ?>">Leia mais</a>
                  </article>
                  <?php
              endwhile;
              wp_reset_postdata();
          else :
              ?>
              <p>Nenhuma notícia encontrada.</p>
          <?php endif; ?>
        </div>

        <div id="noticias-veja-mais">
          <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>">Veja mais notícias</a>
        </div>
      </div>
    </section>

    <section id="contato-index">
      <div id="titlecontato">
        <h2 class="titulo-contato">Entre em contato</h2>
      </div>
      <div id="textcontato">
        <p>
          Email: <a href="mailto:laboratoriopoaufc@ufc.com.br">laboratoriopoaufc@ufc.com.br</a> <br />
          Departamento de Química Analítica e Físico-Química <br />
          Campus do Pici - Bloco 939 <br />
          CEP: 60440-900 Fortaleza-CE Brasil
        </p>
        <p class="maps">
          <a href="https://maps.app.goo.gl/mKpCmsMdut5kbHBh7" target="_blank" rel="noopener noreferrer">
            Veja no Google Maps
          </a>
        </p>
      </div>
    </section>

    <!-- Seção de linhas de pesquisa -->
    <section id="linhasPesquisa">
      <div class="content-overlay">
        <h2 class="titulo-pesquisas">Linhas de pesquisa</h2>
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
              <a href="<?php echo esc_url( home_url( '/croma' ) ); ?>" class="caixaLink">
                <span>Ir para LabCroma</span>
              </a>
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
              <a href="<?php echo esc_url( home_url( '/labpoa' ) ); ?>" class="caixaLink">
                <span>Ir para LabPOA</span>
              </a>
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
              <a href="<?php echo esc_url( home_url( '/lat' ) ); ?>" class="caixaLink">
                <span>Ir para LAT</span>
              </a>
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
              <a href="<?php echo esc_url( home_url( '/lanagua' ) ); ?>" class="caixaLink">
                <span>Ir para Lanagua</span>
              </a>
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
              <a href="<?php echo esc_url( home_url( '/labitech' ) ); ?>" class="caixaLink">
                <span>Ir para LabItech</span>
              </a>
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
              <a href="<?php echo esc_url( home_url( '/lta' ) ); ?>" class="caixaLink">
                <span>Ir para LTA</span>
              </a>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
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
    <section id="publicacoes">
      <h2 class="titulo-publicacoes">Nossos Livros</h2>
      <div class="swiper galeria-livros">
        <div class="swiper-wrapper">
          <?php foreach ( $livros_home as $livro ) : ?>
            <div class="swiper-slide">
              <div class="card-livro">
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
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div id="previous-next-livros">
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
      </div>

      <div id="linkRepositorio">
        <a href="https://repositorio.ufc.br/simple-search?location=%2F&query=Ronaldo+Ferreira+do+Nascimento&rpp=10&sort_by=score&order=desc&filter_field_1=type&filter_type_1=equals&filter_value_1=Livro" target="_blank" rel="noopener noreferrer">
          Veja nossos livros e adquira gratuitamente
        </a>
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
    <section class="timeline-publi" id="timeline">
      <h2 class="titulo-pesquisas">Publicações</h2>
      <ul class="timeline">
        <?php foreach ( $publicacoes_home as $pub ) : ?>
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

    <?php get_template_part( 'template-parts/section-coordenacao' ); ?>

<?php get_footer(); ?>
