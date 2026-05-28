<?php
/*
Template Name: Plantilla de Contacto
*/
get_header(); ?>

<main id="app-content">
    <section id="contact">
        <article>
            <header>
                <h2><span aria-hidden="true">&gt; </span>ping -c 3 networks.sh</h2>
            </header>
            <div class="content">
                <p>Selecciona un canal de comunicación:</p>
                <p><span aria-hidden="true">&gt; </span>./send_message.sh</p>

                <form id="retro-contact-form" class="retro-form">
                    <input type="hidden" name="action" value="enviar_mensaje_retro">
                    <?php wp_nonce_field('retro_contact_nonce', 'retro_nonce'); ?>

                    <div class="form-group">
                        <label for="senderName">NAME:</label>
                        <input type="text" id="senderName" name="name" required placeholder="_">
                    </div>
                    <div class="form-group">
                        <label for="senderEmail">MAIL:</label>
                        <input type="email" id="senderEmail" name="email" required placeholder="_">
                    </div>
                    <div class="form-group">
                        <label for="senderMessage">MESSAGE:</label>
                        <textarea id="senderMessage" name="message" rows="4" required placeholder="_"></textarea>
                    </div>
                    <button type="submit" class="btn-retro form-submit">[ SEND PACKAGE ]</button>
                    <p id="form-status" class="alert hidden" aria-live="polite"></p>
                </form>
            </div>
        </article>
    </section>
</main>

<?php get_footer(); ?>