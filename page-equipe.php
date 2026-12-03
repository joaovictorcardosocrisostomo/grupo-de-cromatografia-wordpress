<?php get_header(); ?>

    <main>
      <section class="members-section">
        <div class="section-container">
          <div class="page-hero-header page-hero-center">
            <span class="section-eyebrow">Grupo de Cromatografia • UFC</span>
            <h1 class="section-title">Nossos Membros</h1>
            <p class="section-subtitle">Pesquisadores, professores, pós-graduandos, estudantes de iniciação científica e egressos que constroem nossa produção científica.</p>

            <nav class="quick-jump-pills" aria-label="Navegar por categoria de membros">
              <a href="#Coordenadores" class="jump-pill">Coordenadores</a>
              <a href="#Pesquisadores" class="jump-pill">Pesquisadores</a>
              <a href="#Doutorando" class="jump-pill">Doutorandos</a>
              <a href="#Mestrando" class="jump-pill">Mestrandos</a>
              <a href="#iniciacao-cientifica" class="jump-pill">Iniciação Científica</a>
              <a href="#Alumni" class="jump-pill">Alumni</a>
            </nav>
          </div>

          <h2 class="category-title" id="Coordenadores">Coordenadores</h2>
          <ul class="c-grid members-grid">
            <?php cromatografia_renderizar_membros( 'coordenador' ); ?>
          </ul>

          <h2 class="category-title" id="Pesquisadores">Pesquisadores</h2>
          <ul class="p-grid members-grid">
            <?php cromatografia_renderizar_membros( 'pesquisador' ); ?>
          </ul>

          <h2 class="category-title" id="Doutorando">Doutorandos</h2>
          <ul class="d-grid members-grid">
            <?php cromatografia_renderizar_membros( 'doutorando' ); ?>
          </ul>

          <h2 class="category-title" id="Mestrando">Mestrandos</h2>
          <ul class="m-grid members-grid">
            <?php cromatografia_renderizar_membros( 'mestrando' ); ?>
          </ul>

          <h2 class="category-title" id="iniciacao-cientifica">Iniciação Científica</h2>
          <ul class="ic-grid members-grid">
            <?php cromatografia_renderizar_membros( 'iniciacao-cientifica' ); ?>
          </ul>

          <div id="Alumni" class="sectionTitle alumni-section-title">
            <span class="section-eyebrow">Egressos</span>
            <h2 class="section-title">Alumni</h2>
          </div>

          <div class="alumni-grid">
            <div class="al-dout">
              <h3 class="category-title">Doutorado</h3>
              <div class="alumni-cards-grid">
                <?php cromatografia_renderizar_membros( 'alumni-doutorado', 'info-grid', 'div' ); ?>
              </div>
            </div>

            <div class="al-mest">
              <h3 class="category-title">Mestrado</h3>
              <div class="alumni-cards-grid">
                <?php cromatografia_renderizar_membros( 'alumni-mestrado', 'info-grid', 'div' ); ?>
              </div>
            </div>

            <div class="al-ics">
              <h3 class="category-title">Iniciação Científica</h3>
              <div class="alumni-cards-grid">
                <?php cromatografia_renderizar_membros( 'alumni-ic', 'info-grid', 'div' ); ?>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
