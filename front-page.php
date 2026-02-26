<?php
get_header();
?>

<div class="main-wrapper">
    <article class="content">
            <?php if (have_posts()) {
                while (have_posts()) {
                    the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <main>
                            



                    contenuto






                        </main>
                    </article>
                <?php }
            } ?>
    </article>
</div>

<?php get_footer();?>

