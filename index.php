<?php get_header(); ?>

<main id="app-content">
    <section id="content">
        <article>
            <header>
                <h2><span aria-hidden="true">&gt; </span>cat
                    <?php the_title(); ?>
                </h2>
            </header>
            <div class="content">
                <?php
                // El famoso "Loop" de WordPress
                if (have_posts()):
                    while (have_posts()):
                        the_post();
                        the_content();
                    endwhile;
                else:
                    echo '<p>ERROR_404: Archivo no encontrado.</p>';
                endif;
                ?>
                <br>
                <p>Esperando comandos... <span class="cursor"></span></p>
            </div>
        </article>
    </section>
</main>

<?php get_footer(); ?>