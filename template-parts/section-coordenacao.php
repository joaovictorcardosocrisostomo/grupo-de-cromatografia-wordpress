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
    <!-- Seção da coordenação -->
    <section id="coordenacao" class="section-block reveal">
      <div class="section-container">
        <div class="section-header">
          <span class="section-eyebrow">Liderança Científica</span>
          <h2 class="titulo-coordenacao">Coordenação</h2>
        </div>

        <div id="coordenador" class="coordinator-card">
          <div id="perfil-img">
            <img
              src="<?php echo esc_url( $theme_uri . '/assets/img/members/' . $coord['photo'] ); ?>"
              alt="<?php echo esc_attr( 'Foto de ' . $coord['name'] ); ?>"
              loading="lazy"
            />
          </div>

          <div class="info-container">
            <div class="nome">
              <h3><?php echo esc_html( $coord['name'] ); ?></h3>
            </div>
            <div class="descricao-coordenador">
              <h4><?php echo esc_html( $coord['role'] ); ?></h4>
              <p><?php echo esc_html( $coord['bio'] ); ?></p>
            </div>

            <div class="links-externos-coordenador">
              <?php if ( ! empty( $coord['email'] ) ) : ?>
                <a class="profile-chip" href="mailto:<?php echo esc_attr( $coord['email'] ); ?>">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                  <?php echo esc_html( $coord['email'] ); ?>
                </a>
              <?php endif; ?>
              <?php if ( ! empty( $coord['lattes'] ) ) : ?>
                <a class="profile-chip" href="<?php echo esc_url( $coord['lattes'] ); ?>" target="_blank" rel="noopener noreferrer">
                  Currículo Lattes ↗
                </a>
              <?php endif; ?>
              <?php if ( ! empty( $coord['orcid'] ) ) : ?>
                <a class="profile-chip" href="<?php echo esc_url( $coord['orcid'] ); ?>" target="_blank" rel="noopener noreferrer">
                  ORCID ↗
                </a>
              <?php endif; ?>
              <?php if ( ! empty( $coord['researchgate'] ) ) : ?>
                <a class="profile-chip" href="<?php echo esc_url( $coord['researchgate'] ); ?>" target="_blank" rel="noopener noreferrer">
                  ResearchGate ↗
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="coordenacao-membros-wrap">
          <div id="nossosmembros">
            <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="btn-outline">
              Conheça toda a equipe e alumni
              <span class="btn-arrow" aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </div>
    </section>
