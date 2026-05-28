<?php
/*
Template Name: Plantilla de Blog
*/
get_header(); ?>

<main id="app-content">
    <section id="blog">
        <article>
            <header>
                <h2><span aria-hidden="true">&gt; </span>tail -f blog.log</h2>
            </header>
            <div class="content">
                <?php
                $args = array(
                    'category_name' => 'blog',
                    'posts_per_page' => -1
                );
                $blog_query = new WP_Query($args);

                if ($blog_query->have_posts()):
                    while ($blog_query->have_posts()):
                        $blog_query->the_post(); ?>
                        <p>[
                            <?php echo get_the_date('Y-m-d'); ?>] <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </p>
                    <?php endwhile;
                    wp_reset_postdata();
                else:
                    echo '<p>[SISTEMA] No hay entradas registradas en el log.</p>';
                endif;
                ?>
                <br>
                <p>Esperando nuevas entradas de registro... <span class="cursor"></span></p>
            </div>
        </article>
    </section>
</main>

<?php get_footer(); ?>