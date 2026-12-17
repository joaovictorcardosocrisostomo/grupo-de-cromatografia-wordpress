<?php get_header(); ?>

  <main id="conteudo-principal">
    <section class="editorial-page-header">
      <div class="site-container">
        <nav class="editorial-breadcrumb" aria-label="Navegação estrutural">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a>
          <span aria-hidden="true">/</span>
          <span class="breadcrumb-active">Equipe</span>
        </nav>

        <h1 class="section-serif-title">Nossos Membros</h1>
        <p class="editorial-page-lead">
          Coordenadores, pesquisadores, pós-graduandos, estudantes de iniciação científica e egressos do Grupo de Cromatografia da UFC.
        </p>

        <div class="editorial-toolbar">
          <nav class="editorial-filter-group" aria-label="Atalhos de categoria">
            <a href="#Coordenadores" class="filter-btn">Coordenadores</a>
            <a href="#Pesquisadores" class="filter-btn">Pesquisadores</a>
            <a href="#Doutorando" class="filter-btn">Doutorandos</a>
            <a href="#Mestrando" class="filter-btn">Mestrandos</a>
            <a href="#iniciacao-cientifica" class="filter-btn">Iniciação Científica</a>
            <a href="#Alumni" class="filter-btn">Alumni</a>
          </nav>

          <div class="editorial-search-wrap">
            <label for="member-search" class="sr-only">Buscar membro</label>
            <input
              id="member-search"
              type="search"
              class="editorial-search-input"
              placeholder="Buscar membro ou área..."
              autocomplete="off"
            />
          </div>
        </div>
      </div>
    </section>

    <section class="members-section section-editorial section-white">
      <div class="site-container">
        <div class="member-role-group">
          <h2 class="editorial-year-heading" id="Coordenadores">Coordenadores</h2>
          <ul class="members-grid">
            <?php cromatografia_renderizar_membros( 'coordenador' ); ?>
          </ul>
        </div>

        <div class="member-role-group">
          <h2 class="editorial-year-heading" id="Pesquisadores">Pesquisadores</h2>
          <ul class="members-grid">
            <?php cromatografia_renderizar_membros( 'pesquisador' ); ?>
          </ul>
        </div>

        <div class="member-role-group">
          <h2 class="editorial-year-heading" id="Doutorando">Doutorandos</h2>
          <ul class="members-grid">
            <?php cromatografia_renderizar_membros( 'doutorando' ); ?>
          </ul>
        </div>

        <div class="member-role-group">
          <h2 class="editorial-year-heading" id="Mestrando">Mestrandos</h2>
          <ul class="members-grid">
            <?php cromatografia_renderizar_membros( 'mestrando' ); ?>
          </ul>
        </div>

        <div class="member-role-group">
          <h2 class="editorial-year-heading" id="iniciacao-cientifica">Iniciação Científica</h2>
          <ul class="members-grid">
            <?php cromatografia_renderizar_membros( 'iniciacao-cientifica' ); ?>
          </ul>
        </div>

        <div class="member-alumni-block">
          <div id="Alumni" class="alumni-editorial-header">
            <span class="eyebrow-label">Egressos do Grupo</span>
            <h2 class="section-serif-title">Alumni</h2>
          </div>

          <div class="member-role-group">
            <h3 class="alumni-sub-heading">Doutorado</h3>
            <div class="alumni-cards-grid">
              <?php cromatografia_renderizar_membros( 'alumni-doutorado', 'info-grid', 'div' ); ?>
            </div>
          </div>

          <div class="member-role-group">
            <h3 class="alumni-sub-heading">Mestrado</h3>
            <div class="alumni-cards-grid">
              <?php cromatografia_renderizar_membros( 'alumni-mestrado', 'info-grid', 'div' ); ?>
            </div>
          </div>

          <div class="member-role-group">
            <h3 class="alumni-sub-heading">Iniciação Científica</h3>
            <div class="alumni-cards-grid">
              <?php cromatografia_renderizar_membros( 'alumni-ic', 'info-grid', 'div' ); ?>
            </div>
          </div>
        </div>

        <p id="member-empty-state" class="empty-editorial-note" hidden>
          Nenhum membro encontrado para a busca informada.
        </p>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
