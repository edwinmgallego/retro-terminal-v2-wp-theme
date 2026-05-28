<?php
/*
Template Name: Plantilla de Portfolio
*/
get_header(); ?>

<main id="app-content">
    <section id="portfolio">
        <article>
            <header>
                <h2><span aria-hidden="true">&gt; </span>ls -la ./portfolio</h2>
            </header>
            <div class="content">
                <ul>
                    <?php
                    // Configuración de la consulta para la categoría 'portfolio'
                    $args = array(
                        'category_name' => 'portfolio',
                        'posts_per_page' => -1 // -1 muestra todos los posts
                    );
                    $portfolio_query = new WP_Query($args);

                    if ($portfolio_query->have_posts()):
                        while ($portfolio_query->have_posts()):
                            $portfolio_query->the_post(); ?>
                            <li>
                                <strong>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </strong>
                                -
                                <?php echo get_the_excerpt(); ?>
                            </li>
                        <?php endwhile;
                        wp_reset_postdata(); // Es vital limpiar la consulta
                    else:
                        echo '<li>No se encontraron proyectos en el sistema.</li>';
                    endif;
                    ?>
                </ul>
            </div>
        </article>
    </section>

    <h2><span aria-hidden="true">&gt; </span>curl -s https://api.github.com/users/tu-usuario/events</h2>
    <div class="content">
        <p>Cargando matriz de contribuciones desde el nodo central...</p>
        <div class="calendar-container"></div>
    </div>
</main>

<?php get_footer(); ?>