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
    <section id="coordenacao" class="suite-section">
      <div class="toolbar-row">
        <div class="toolbar-left">
          <span class="toolbar-title">COORDENAÇÃO</span>
        </div>
        <div class="toolbar-right">
          <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="btn-ghost btn-compact">VER TODA A EQUIPE ↗</a>
        </div>
      </div>

      <div id="coordenador" class="coord-frame">
        <div class="cell-meta-bar">
          <span class="mono-code">COORDENADOR RESPONSÁVEL · DQAFQ / UFC</span>
          <div class="coord-meta-links">
            <?php if ( ! empty( $coord['email'] ) ) : ?>
              <a class="mono-link" href="mailto:<?php echo esc_attr( $coord['email'] ); ?>"><?php echo esc_html( strtoupper( $coord['email'] ) ); ?></a>
            <?php endif; ?>
            <?php if ( ! empty( $coord['lattes'] ) ) : ?>
              <a class="mono-link" href="<?php echo esc_url( $coord['lattes'] ); ?>" target="_blank" rel="noopener noreferrer">LATTES ↗</a>
            <?php endif; ?>
            <?php if ( ! empty( $coord['orcid'] ) ) : ?>
              <a class="mono-link" href="<?php echo esc_url( $coord['orcid'] ); ?>" target="_blank" rel="noopener noreferrer">ORCID ↗</a>
            <?php endif; ?>
            <?php if ( ! empty( $coord['researchgate'] ) ) : ?>
              <a class="mono-link" href="<?php echo esc_url( $coord['researchgate'] ); ?>" target="_blank" rel="noopener noreferrer">RESEARCHGATE ↗</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="coord-body">
          <div id="perfil-img" class="coord-photo">
            <img
              src="<?php echo esc_url( $theme_uri . '/assets/img/members/' . $coord['photo'] ); ?>"
              alt="<?php echo esc_attr( 'Foto de ' . $coord['name'] ); ?>"
              loading="lazy"
            />
          </div>

          <div class="coord-info">
            <div class="suite-title-line">
              <h3><?php echo esc_html( $coord['name'] ); ?></h3>
              <span class="micro-badge">PROFESSOR · UFC</span>
            </div>
            <p class="coord-role"><?php echo esc_html( $coord['role'] ); ?></p>
            <p class="coord-bio"><?php echo esc_html( $coord['bio'] ); ?></p>

            <div class="coord-actions">
              <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>" class="btn-solid btn-compact">CONHECER MEMBROS E ALUMNI</a>
              <?php if ( ! empty( $coord['lattes'] ) ) : ?>
                <a href="<?php echo esc_url( $coord['lattes'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn-ghost btn-compact">CURRÍCULO LATTES ↗</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
