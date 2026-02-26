<?php get_header(); ?>

<main class="progetto-singolo">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();

            $template_type = get_field('template_progetto');
            echo '<!-- DEBUG: template_progetto = ' . esc_html($template_type) . ' -->';

            // Normalizza valore
            $template_type = str_replace(['layout_', 'layout-', '_'], ['', '', '-'], $template_type);

            // Controllo file
            $file_path = locate_template("template-parts/progetti/layout-{$template_type}.php");
            if ($file_path) {
                echo '<!-- Loading: layout-' . esc_html($template_type) . '.php -->';
                get_template_part('template-parts/progetti/layout', $template_type);
            } else {
                echo '<!-- File not found: layout-' . esc_html($template_type) . '.php -->';
                get_template_part('template-parts/progetti/layout', 'default');
            }

        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>