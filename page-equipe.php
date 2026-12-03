<?php get_header(); ?>

    <main>
      <section class="members-section">
        <div class="sectionTitle">
          <h1 class="section-title">Nossos membros</h1>
        </div>

        <h2 class="category-title" id="Coordenadores">Coordenadores</h2>
        <ul class="c-grid">
          <?php cromatografia_renderizar_membros( 'coordenador' ); ?>
        </ul>

        <h2 class="category-title" id="Pesquisadores">Pesquisadores</h2>
        <ul class="p-grid">
          <?php cromatografia_renderizar_membros( 'pesquisador' ); ?>
        </ul>

        <h2 class="category-title" id="Doutorando">Doutorando</h2>
        <ul class="d-grid">
          <?php cromatografia_renderizar_membros( 'doutorando' ); ?>
        </ul>

        <h2 class="category-title" id="Mestrando">Mestrando</h2>
        <ul class="m-grid">
          <?php cromatografia_renderizar_membros( 'mestrando' ); ?>
        </ul>

        <h2 class="category-title" id="iniciacao-cientifica">Iniciação Científica</h2>
        <ul class="ic-grid">
          <?php cromatografia_renderizar_membros( 'iniciacao-cientifica' ); ?>
        </ul>

        <div id="Alumni" class="sectionTitle alumni-section-title">
          <h2 class="section-title">Alumni</h2>
        </div>

        <div class="alumni-grid">
          <div class="al-dout">
            <h3 class="category-title">Doutorado</h3>
            <?php cromatografia_renderizar_membros( 'alumni-doutorado', 'info-grid', 'div' ); ?>
          </div>

          <div class="al-mest">
            <h3 class="category-title">Mestrado</h3>
            <?php cromatografia_renderizar_membros( 'alumni-mestrado', 'info-grid', 'div' ); ?>
          </div>

          <div class="al-ics">
            <h3 class="category-title">Iniciação Científica</h3>
            <?php cromatografia_renderizar_membros( 'alumni-ic', 'info-grid', 'div' ); ?>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>
