<?php get_header(); ?>

<main id="app-content">
    <section id="home">
        <article>
            <header>
                <h2><span aria-hidden="true">&gt; </span>./execute_home.sh</h2>
            </header>
            <div class="content">

                <div class="system-boot-text">
                    <?php
                    if (have_posts()):
                        while (have_posts()):
                            the_post();
                            the_content();
                        endwhile;
                    else:
                        echo '<p>INFO: Inicializando entorno base por defecto... [OK]</p>';
                    endif;
                    ?>
                </div>

                <br>
                <p style="color: var(--secondary-color); font-weight: bold;">
                    [SISTEMA] MONITOR DE ACTIVIDAD EN TIEMPO REAL:
                </p>

                <?php
                // Consulta para traer los últimos 3 posts globales del sitio
                $recent_args = array(
                    'posts_per_page' => 3,
                    'post_type' => 'post',
                    'post_status' => 'publish'
                );
                $recent_query = new WP_Query($recent_args);

                if ($recent_query->have_posts()):
                    while ($recent_query->have_posts()):
                        $recent_query->the_post();
                        // Obtener la categoría del post para usarla como etiqueta de log
                        $categories = get_the_category();
                        $cat_label = !empty($categories) ? strtoupper($categories[0]->slug) : 'SYS';
                        ?>
                        <p style="margin-left: 0.5rem;">
                            [LOG_<?php echo esc_html($cat_label); ?>] &gt;&gt;
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            ... [PROCESADO]
                        </p>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    echo '<p style="margin-left: 0.5rem;">[LOG_SYS] &gt;&gt; No se detectan cambios recientes en los nodos de datos.</p>';
                endif;
                ?>

                <br>
                <p>Esperando comandos... <span class="cursor"></span></p>
            </div>
        </article>
    </section>
</main>

<?php get_footer(); ?>