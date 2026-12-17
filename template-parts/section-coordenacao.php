<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$theme_uri = get_template_directory_uri();

$defaults = array(
    'name'         => 'Ronaldo Ferreira do Nascimento',
    'photo'        => 'ronaldo.jpg',
    'role'         => 'Coordenador do Laboratório de Processos Oxidativos Avançados (LabPOA); Laboratório de Análise de Traços (LAT); Laboratório de Análise de Água (Lanágua); Laboratório de Cromatografia (LabCroma).',
    'bio'          => 'Formado em Química Industrial pela Universidade Federal do Maranhão (UFMA, 1991), doutor em Química Analítica pela Universidade de São Paulo (USP, 1997), Instituto de Química de São Carlos (IQSC). Atualmente é professor titular da Universidade Federal do Ceará (UFC). Publicou artigos (186) em periódicos científicos, capítulos de livros (20) e livros (09). Possui experiência na área de Química Analítica, com ênfase no Desenvolvimento de Métodos Cromatográficos (análise de resíduos de pesticidas em água e alimentos); Química Ambiental (análises de traços); Adsorção (remoção de poluentes de efluentes aquosos utilizando adsorventes naturais); Processos Oxidativos Avançados (tratamento de água e efluentes).',
    'email'        => 'ronaldo@ufc.br',
    'lattes'       => 'https://lattes.cnpq.br/6345440666273561',
    'orcid'        => '',
    'researchgate' => '',
);

$coord = wp_parse_args( is_array( $args ) ? $args : array(), $defaults );
?>
    <!-- Coordenação Editorial Assimétrica com Barra Geométrica (Referência: Buriver) -->
    <section id="coordenacao" class="section-editorial section-ivory">
      <div class="site-container">
        <div class="coord-buriver-grid">
          <div class="coord-buriver-left">
            <span class="eyebrow-label">Coordenação</span>

            <blockquote class="coord-quote">
              <span class="quote-mark" aria-hidden="true">“</span>
              <?php echo esc_html( $coord['role'] ); ?>
            </blockquote>

            <div class="coord-accent-block">
              <h3><?php echo esc_html( $coord['name'] ); ?></h3>
              <p class="coord-bio"><?php echo esc_html( $coord['bio'] ); ?></p>

              <div class="coord-links-row">
                <?php if ( ! empty( $coord['email'] ) ) : ?>
                  <a href="mailto:<?php echo esc_attr( $coord['email'] ); ?>" class="coord-link-item">
                    <?php echo esc_html( $coord['email'] ); ?>
                  </a>
                <?php endif; ?>
                <?php if ( ! empty( $coord['lattes'] ) ) : ?>
                  <a href="<?php echo esc_url( $coord['lattes'] ); ?>" target="_blank" rel="noopener noreferrer" class="coord-link-item">
                    Currículo Lattes ↗
                  </a>
                <?php endif; ?>
                <?php if ( ! empty( $coord['orcid'] ) ) : ?>
                  <a href="<?php echo esc_url( $coord['orcid'] ); ?>" target="_blank" rel="noopener noreferrer" class="coord-link-item">
                    ORCID ↗
                  </a>
                <?php endif; ?>
                <?php if ( ! empty( $coord['researchgate'] ) ) : ?>
                  <a href="<?php echo esc_url( $coord['researchgate'] ); ?>" target="_blank" rel="noopener noreferrer" class="coord-link-item">
                    ResearchGate ↗
                  </a>
                <?php endif; ?>
              </div>
            </div>

            <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="square-arrow-link">
              <span class="square-arrow-box" aria-hidden="true">→</span>
              <span>Conhecer toda a equipe</span>
            </a>
          </div>

          <div class="coord-buriver-right">
            <div class="coord-portrait-frame" id="perfil-img">
              <span class="coord-bar-top" aria-hidden="true"></span>
              <span class="coord-bar-side" aria-hidden="true"></span>
              <img
                src="<?php echo esc_url( $theme_uri . '/assets/img/members/' . $coord['photo'] ); ?>"
                alt="<?php echo esc_attr( 'Foto de ' . $coord['name'] ); ?>"
                loading="lazy"
                decoding="async"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
