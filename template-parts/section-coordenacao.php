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

$external_links = array();
if ( ! empty( $coord['email'] ) ) {
    $external_links[] = '<a href="mailto:' . esc_attr( $coord['email'] ) . '">' . esc_html( $coord['email'] ) . '</a>';
}
if ( ! empty( $coord['lattes'] ) ) {
    $external_links[] = '<a href="' . esc_url( $coord['lattes'] ) . '" target="_blank" rel="noopener noreferrer">Currículo Lattes</a>';
}
if ( ! empty( $coord['orcid'] ) ) {
    $external_links[] = '<a href="' . esc_url( $coord['orcid'] ) . '" target="_blank" rel="noopener noreferrer">ORCID</a>';
}
if ( ! empty( $coord['researchgate'] ) ) {
    $external_links[] = '<a href="' . esc_url( $coord['researchgate'] ) . '" target="_blank" rel="noopener noreferrer">ResearchGate</a>';
}
?>
    <!-- Seção da coordenação -->
    <section id="coordenacao">
      <div><h2 class="titulo-coordenacao">Coordenação</h2></div>
      <div id="coordenador">
        <div id="perfil-img">
          <img
            src="<?php echo esc_url( $theme_uri . '/assets/img/members/' . $coord['photo'] ); ?>"
            alt="<?php echo esc_attr( 'Foto de ' . $coord['name'] ); ?>"
            loading="lazy"
          />
        </div>

        <div class="info-container">
          <div class="nome"><h3><?php echo esc_html( $coord['name'] ); ?></h3></div>
          <div class="descricao-coordenador">
            <h4><?php echo esc_html( $coord['role'] ); ?></h4>
            <p><?php echo esc_html( $coord['bio'] ); ?></p>
          </div>
          <?php if ( ! empty( $external_links ) ) : ?>
            <div class="links-externos-coordenador">
              <p><?php echo implode( ' | ', $external_links ); ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="coordenacao-membros-wrap">
        <div id="nossosmembros">
          <a href="<?php echo esc_url( home_url( '/equipe' ) ); ?>">
            Saiba mais sobre nossos membros
            <span id="seta-membros" aria-hidden="true">
              <img src="<?php echo esc_url( $theme_uri . '/assets/img/icons/arrow-down.svg' ); ?>" alt="" role="presentation" />
            </span>
          </a>
        </div>
      </div>
    </section>
