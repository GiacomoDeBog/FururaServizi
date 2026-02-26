<?php get_header(); ?>

<div class="banner">
    <h1 class="banner-text-1">WORK</h1>
    <img class="banner-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-001.webp" alt="">
</div>

<?php
// Ottiene tutte le categorie della tassonomia 'categoria_lavoro'
$categories = get_terms(array(
    'taxonomy' => 'categoria_lavoro',
    'hide_empty' => true,
));

if (!empty($categories) && !is_wp_error($categories)) : ?>
    <div class="filtro-categorie">
        <ul>
            <li><a href="<?php echo get_post_type_archive_link('progetto'); ?>" class="<?php echo !isset($_GET['categoria_lavoro']) ? 'active' : ''; ?>">Tutti</a></li>
            <?php foreach ($categories as $category) : ?>
                <li>
                    <a href="<?php echo add_query_arg('categoria_lavoro', $category->slug, get_post_type_archive_link('progetto')); ?>" 
                       class="<?php echo (isset($_GET['categoria_lavoro']) && $_GET['categoria_lavoro'] === $category->slug) ? 'active' : ''; ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php
// Filtra la query principale in base al parametro categoria_lavoro
$categoria_filtro = isset($_GET['categoria_lavoro']) ? sanitize_text_field($_GET['categoria_lavoro']) : '';

$args = array(
    'post_type' => 'progetto',
    'posts_per_page' => -1,
);

if ($categoria_filtro) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'categoria_lavoro',
            'field'    => 'slug',
            'terms'    => $categoria_filtro,
        ),
    );
}

$query = new WP_Query($args);
?>

<div class="grid-progetti">
<?php if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
    <div class="progetto-card">
        <a href="<?php the_permalink(); ?>">
            <?php 
            $acf_image = get_field('immagine_1');
            if ($acf_image) {
                echo wp_get_attachment_image($acf_image['ID'], 'large', false, array('alt' => get_the_title()));
            } else {
                echo '<img src="' . esc_url(get_template_directory_uri() . '/images/fallback-image.jpg') . '" alt="Immagine non disponibile">';
            }
            ?>
            <h2><?php the_title(); ?></h2>
            <?php 
            $tipi = get_the_terms(get_the_ID(), 'categoria_lavoro');
            if ($tipi) {
                echo '<span class="tipo-lavoro">';
                $nomi = array();
                foreach ($tipi as $tipo) {
                    $nomi[] = esc_html($tipo->name);
                }
                echo implode(', ', $nomi);
                echo '</span>';
            }
            ?>
        </a>
    </div>
<?php endwhile; wp_reset_postdata(); else : ?>
    <p>Nessun progetto trovato.</p>
<?php endif; ?>
</div>

<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var grid = document.querySelector('.grid-progetti');
  if (grid) {
    new Masonry(grid, {
      itemSelector: '.progetto-card',
      percentPosition: true,
      gutter: 20
    });
  }
});
</script>

<?php get_footer(); ?>