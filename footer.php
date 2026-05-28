<footer>
    <div class="footer-info">
        <p>SYSTEM STATUS: <span class="alert">ONLINE</span></p>
        <div class="footer-socials">
            <?php
            // Recuperamos las variables guardadas (con el valor por defecto si están vacías)
            $linkedin = get_theme_mod('retro_linkedin_url', 'https://linkedin.com/in/');
            $github = get_theme_mod('retro_github_url', 'https://github.com/edwinmgallego');
            $whatsapp = get_theme_mod('retro_whatsapp_url', 'https://wa.me/573178492226');

            // Si el campo no está vacío, imprimimos el enlace
            if (!empty($linkedin)): ?>
                <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer">[ LinkedIn ]</a>
            <?php endif; ?>

            <?php if (!empty($github)): ?>
                <a href="<?php echo esc_url($github); ?>" target="_blank" rel="noopener noreferrer">[ GitHub ]</a>
            <?php endif; ?>

            <?php if (!empty($whatsapp)): ?>
                <a href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener noreferrer">[ WhatsApp ]</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-controls">
        <button id="theme-toggle" class="btn-retro">Modo Claro</button>
        <button id="a11y-toggle" class="btn-retro">Desactivar Efectos CRT</button>
    </div>
</footer>
</div> <?php wp_footer(); ?>
</body>

</html>