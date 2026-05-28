<?php get_header(); ?>

<main id="app-content">
    <section id="single-post">
        <?php
        if (have_posts()):
            while (have_posts()):
                the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header>
                        <h2>
                            <span aria-hidden="true">&gt; </span>cat
                            <?php echo get_post_field('post_name', get_post()); ?>.txt
                        </h2>
                    </header>

                    <div class="content">
                        <p class="post-meta" style="color: var(--secondary-color); margin-bottom: 1rem;">
                            [REGISTRO:
                            <?php echo get_the_date('Y-m-d'); ?>]
                            [NODO:
                            <?php the_category(', '); ?>]
                        </p>

                        <h1
                            style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--primary-color); text-transform: uppercase;">
                            <?php the_title(); ?>
                        </h1>

                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>

                        <br>
                        <p style="border-top: 1px dashed var(--primary-color); opacity: 0.5; margin: 1rem 0;"></p>

                        <div class="post-navigation"
                            style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                            <div class="nav-previous">
                                <?php previous_post_link('%link', '[ PREV_NODE: %title ]'); ?>
                            </div>
                            <div class="nav-next">
                                <?php next_post_link('%link', '[ NEXT_NODE: %title ]'); ?>
                            </div>
                        </div>
                    </div>
                </article>

            <?php
            endwhile;
        else: ?>

            <article>
                <header>
                    <h2><span aria-hidden="true">&gt; </span>error_status</h2>
                </header>
                <div class="content">
                    <p>[SISTEMA] ERROR 404: La entrada solicitada no existe o ha sido purgada del búfer central.</p>
                </div>
            </article>

        <?php
        endif;
        ?>

        <br>
        <p>Proceso de lectura finalizado. Esperando comandos... <span class="cursor"></span></p>
    </section>
</main>

<?php get_footer(); ?>