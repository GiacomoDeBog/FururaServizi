<?php 
get_header();
?>

<div class="main-wrapper">
    <article class="content">
        <section class="container">
            <h1><?php the_archive_title(); ?></h1>
            <h2><?php the_archive_description(); ?></h2>
            <?php if (have_posts()){
                while(have_posts()){
                    the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <img src="<?php esc_url(the_post_thumbnail_url()) ?>" alt="<?php the_title(); ?>" width="100%">
                        <h3><?php the_title(); ?></h3>
                        <p><?php the_excerpt(); ?></p>
                        <a href="<?php the_permalink(); ?>">Scopri di più</a>
                    </article>
                <?php }
            } ?>
        </section>
    </article>
</div>

<?php
get_footer();
?>