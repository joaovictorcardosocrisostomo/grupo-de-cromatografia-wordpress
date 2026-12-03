<?php get_header(); ?>

  <main class="shell-main">
    <div class="shell-container">
      <section class="members-section suite-section">
        <div class="page-head-frame">
          <div class="cell-meta-bar">
            <nav class="mono-breadcrumb" aria-label="Navegação estrutural">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">INÍCIO</a>
              <span aria-hidden="true">/</span>
              <span class="mono-code-accent">EQUIPE</span>
            </nav>
            <span class="mono-code">PESQUISADORES & EGRESSOS</span>
          </div>
          <div class="page-head-body">
            <h1>Nossos Membros</h1>
            <p>Coordenadores, pesquisadores, pós-graduandos, bolsistas de iniciação científica e egressos do Grupo de Cromatografia.</p>
          </div>
        </div>

        <div class="toolbar-row">
          <nav class="toolbar-left toolbar-filters" aria-label="Atalhos de categoria">
            <a href="#Coordenadores" class="filter-btn">COORDENADORES</a>
            <a href="#Pesquisadores" class="filter-btn">PESQUISADORES</a>
            <a href="#Doutorando" class="filter-btn">DOUTORANDOS</a>
            <a href="#Mestrando" class="filter-btn">MESTRANDOS</a>
            <a href="#iniciacao-cientifica" class="filter-btn">INICIAÇÃO CIENTÍFICA</a>
            <a href="#Alumni" class="filter-btn">ALUMNI</a>
          </nav>
          <div class="toolbar-right">
            <label for="member-search" class="sr-only">Buscar membro</label>
            <input
              id="member-search"
              type="search"
              class="toolbar-input"
              placeholder="Buscar membro ou área..."
              autocomplete="off"
            />
          </div>
        </div>

        <h2 class="year-bar" id="Coordenadores"><span class="mono-code-accent">// COORDENADORES</span></h2>
        <ul class="suite-grid members-grid">
          <?php cromatografia_renderizar_membros( 'coordenador' ); ?>
        </ul>

        <h2 class="year-bar" id="Pesquisadores"><span class="mono-code-accent">// PESQUISADORES</span></h2>
        <ul class="suite-grid members-grid">
          <?php cromatografia_renderizar_membros( 'pesquisador' ); ?>
        </ul>

        <h2 class="year-bar" id="Doutorando"><span class="mono-code-accent">// DOUTORANDOS</span></h2>
        <ul class="suite-grid members-grid">
          <?php cromatografia_renderizar_membros( 'doutorando' ); ?>
        </ul>

        <h2 class="year-bar" id="Mestrando"><span class="mono-code-accent">// MESTRANDOS</span></h2>
        <ul class="suite-grid members-grid">
          <?php cromatografia_renderizar_membros( 'mestrando' ); ?>
        </ul>

        <h2 class="year-bar" id="iniciacao-cientifica"><span class="mono-code-accent">// INICIAÇÃO CIENTÍFICA</span></h2>
        <ul class="suite-grid members-grid">
          <?php cromatografia_renderizar_membros( 'iniciacao-cientifica' ); ?>
        </ul>

        <div id="Alumni" class="alumni-divider-head">
          <span class="mono-code">EGRESSOS DO GRUPO</span>
          <h2>Alumni</h2>
        </div>

        <h3 class="year-bar"><span class="mono-code">// ALUMNI · DOUTORADO</span></h3>
        <div class="suite-grid alumni-cards-grid">
          <?php cromatografia_renderizar_membros( 'alumni-doutorado', 'info-grid', 'div' ); ?>
        </div>

        <h3 class="year-bar"><span class="mono-code">// ALUMNI · MESTRADO</span></h3>
        <div class="suite-grid alumni-cards-grid">
          <?php cromatografia_renderizar_membros( 'alumni-mestrado', 'info-grid', 'div' ); ?>
        </div>

        <h3 class="year-bar"><span class="mono-code">// ALUMNI · INICIAÇÃO CIENTÍFICA</span></h3>
        <div class="suite-grid alumni-cards-grid">
          <?php cromatografia_renderizar_membros( 'alumni-ic', 'info-grid', 'div' ); ?>
        </div>
      </section>
    </div>
  </main>

<?php get_footer(); ?>
