<?php
get_header();
?>

<div class="main-wrapper">
    <article class="content">
        <section class="container">
            <?php if (have_posts()) {
                while (have_posts()) {
                    the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <div class="entry-header">
                            <?php the_title(); ?>
                        </div>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php }
            } ?>
        </section>
    </article>
</div>

<?php
get_footer();
?>