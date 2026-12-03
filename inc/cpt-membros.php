<?php
// Impede acesso direto ao arquivo fora do WordPress
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Registra o Custom Post Type 'membro' e a taxonomia 'cargo'.
 */
function registrar_cpt_membros() {
    register_post_type(
        'membro',
        array(
            'labels'      => array(
                'name'          => 'Membros',
                'singular_name' => 'Membro',
                'add_new'       => 'Adicionar Novo Membro',
                'add_new_item'  => 'Adicionar Novo Membro',
                'edit_item'     => 'Editar Membro',
                'search_items'  => 'Buscar Membros',
            ),
            'public'      => true,
            'has_archive' => false,
            'menu_icon'   => 'dashicons-groups',
            'supports'    => array( 'title', 'thumbnail' ),
        )
    );

    register_taxonomy(
        'cargo',
        'membro',
        array(
            'labels'            => array(
                'name'          => 'Cargos',
                'singular_name' => 'Cargo',
            ),
            'hierarchical'      => true,
            'show_admin_column' => true,
        )
    );
}
add_action( 'init', 'registrar_cpt_membros' );

/**
 * 2. Metabox customizado para dados de membros.
 */
function adicionar_metabox_membros() {
    add_meta_box(
        'dados_membro',
        'Informações do Membro',
        'renderizar_metabox_membros',
        'membro',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'adicionar_metabox_membros' );

/**
 * 3. Renderização dos campos do metabox no painel admin.
 */
function renderizar_metabox_membros( $post ) {
    wp_nonce_field( 'salvar_dados_membro', 'membro_nonce' );

    $descricao = $post->post_excerpt;
    $lattes    = get_post_meta( $post->ID, 'link_lattes', true );
    $orcid     = get_post_meta( $post->ID, 'link_orcid', true );
    $rg        = get_post_meta( $post->ID, 'link_researchgate', true );

    echo '<div style="display: flex; flex-direction: column; gap: 15px; margin-top: 10px;">';

    echo '<div>';
    echo '<label for="membro_descricao" style="font-weight: bold; display: block; margin-bottom: 5px;">Descrição / Atuação (Ex: Professor do Departamento...)</label>';
    echo '<textarea id="membro_descricao" name="membro_descricao" rows="3" style="width: 100%;">' . esc_textarea( $descricao ) . '</textarea>';
    echo '</div>';

    echo '<div>';
    echo '<label for="link_lattes" style="font-weight: bold; display: block; margin-bottom: 5px;">Link do Lattes</label>';
    echo '<input id="link_lattes" type="url" name="link_lattes" value="' . esc_attr( $lattes ) . '" style="width: 100%;" placeholder="https://lattes.cnpq.br/..." />';
    echo '</div>';

    echo '<div>';
    echo '<label for="link_orcid" style="font-weight: bold; display: block; margin-bottom: 5px;">Link do ORCID</label>';
    echo '<input id="link_orcid" type="url" name="link_orcid" value="' . esc_attr( $orcid ) . '" style="width: 100%;" placeholder="https://orcid.org/..." />';
    echo '</div>';

    echo '<div>';
    echo '<label for="link_researchgate" style="font-weight: bold; display: block; margin-bottom: 5px;">Link do ResearchGate</label>';
    echo '<input id="link_researchgate" type="url" name="link_researchgate" value="' . esc_attr( $rg ) . '" style="width: 100%;" placeholder="https://www.researchgate.net/..." />';
    echo '</div>';

    echo '</div>';
}

/**
 * 4. Salva os metadados e descrição do membro com validação e sanitização.
 */
function salvar_dados_membro( $post_id ) {
    if ( ! isset( $_POST['membro_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['membro_nonce'] ) ), 'salvar_dados_membro' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( get_post_type( $post_id ) !== 'membro' ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['link_lattes'] ) ) {
        update_post_meta( $post_id, 'link_lattes', esc_url_raw( wp_unslash( $_POST['link_lattes'] ) ) );
    }
    if ( isset( $_POST['link_orcid'] ) ) {
        update_post_meta( $post_id, 'link_orcid', esc_url_raw( wp_unslash( $_POST['link_orcid'] ) ) );
    }
    if ( isset( $_POST['link_researchgate'] ) ) {
        update_post_meta( $post_id, 'link_researchgate', esc_url_raw( wp_unslash( $_POST['link_researchgate'] ) ) );
    }

    if ( isset( $_POST['membro_descricao'] ) ) {
        remove_action( 'save_post', 'salvar_dados_membro' );
        wp_update_post(
            array(
                'ID'           => $post_id,
                'post_excerpt' => sanitize_textarea_field( wp_unslash( $_POST['membro_descricao'] ) ),
            )
        );
        add_action( 'save_post', 'salvar_dados_membro' );
    }
}
add_action( 'save_post', 'salvar_dados_membro' );

/**
 * Renderiza os cards de membros de um determinado cargo (slug da taxonomia 'cargo').
 */
function cromatografia_renderizar_membros( $slug_cargo, $tipo_card = 'member-card', $tag_wrapper = 'li' ) {
    if ( ! in_array( $tag_wrapper, array( 'li', 'div' ), true ) ) {
        $tag_wrapper = 'li';
    }
    $tipo_card = sanitize_html_class( $tipo_card );

    $query = new WP_Query(
        array(
            'post_type'      => 'membro',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'cargo',
                    'field'    => 'slug',
                    'terms'    => $slug_cargo,
                ),
            ),
        )
    );

    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) :
            $query->the_post();
            $nome   = get_the_title();
            $lattes = get_post_meta( get_the_ID(), 'link_lattes', true );
            $orcid  = get_post_meta( get_the_ID(), 'link_orcid', true );
            $rg     = get_post_meta( get_the_ID(), 'link_researchgate', true );
            ?>
            <<?php echo $tag_wrapper; ?> class="<?php echo esc_attr( $tipo_card ); ?>">
                <div class="member-photo">
                    <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail(
                            'medium',
                            array(
                                'loading' => 'lazy',
                                'alt'     => sprintf( 'Foto de %s', $nome ),
                            )
                        );
                    } else {
                        $partes   = preg_split( '/\s+/', trim( $nome ) );
                        $iniciais = '';
                        if ( ! empty( $partes[0] ) ) {
                            $iniciais .= mb_strtoupper( mb_substr( $partes[0], 0, 1 ) );
                        }
                        if ( count( $partes ) > 1 ) {
                            $iniciais .= mb_strtoupper( mb_substr( end( $partes ), 0, 1 ) );
                        }
                        echo '<span class="member-initials" aria-hidden="true">' . esc_html( $iniciais ) . '</span>';
                    }
                    ?>
                </div>
                <div class="member-info">
                    <h3 class="member-name"><?php echo esc_html( $nome ); ?></h3>
                    <div class="member-description"><?php echo esc_html( get_the_excerpt() ); ?></div>

                    <?php if ( ! empty( $rg ) || ! empty( $lattes ) || ! empty( $orcid ) ) : ?>
                        <div class="member-contact">
                            <?php if ( ! empty( $rg ) ) : ?>
                                <a
                                    class="contact-icon researchgate"
                                    title="ResearchGate"
                                    aria-label="<?php echo esc_attr( sprintf( 'Perfil de %s no ResearchGate', $nome ) ); ?>"
                                    href="<?php echo esc_url( $rg ); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                ></a>
                            <?php endif; ?>

                            <?php if ( ! empty( $lattes ) ) : ?>
                                <a
                                    class="contact-icon lattes"
                                    title="Currículo Lattes"
                                    aria-label="<?php echo esc_attr( sprintf( 'Currículo Lattes de %s', $nome ) ); ?>"
                                    href="<?php echo esc_url( $lattes ); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                ></a>
                            <?php endif; ?>

                            <?php if ( ! empty( $orcid ) ) : ?>
                                <a
                                    class="contact-icon orcid"
                                    title="ORCID"
                                    aria-label="<?php echo esc_attr( sprintf( 'Perfil ORCID de %s', $nome ) ); ?>"
                                    href="<?php echo esc_url( $orcid ); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                ></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </<?php echo $tag_wrapper; ?>>
            <?php
        endwhile;
        wp_reset_postdata();
    endif;
}
