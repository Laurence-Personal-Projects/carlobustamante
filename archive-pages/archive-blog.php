<?php
/**
 * The template for displaying the blog archive.
 *
 * @package cb
 */

if (have_posts()) : ?>
    <header class="blog-archive-header">
        <h1><?php single_post_title(); ?></h1>
        <p><?php echo get_the_archive_description(); ?></p>
    </header>
    
    <div class="wrapper">
        <div class="article-main-box">
            <?php while (have_posts()) : the_post(); ?>
                <article class="article-box" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2 class="heading-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="heading-desc"><?php the_excerpt(); ?></div>
                    <a href="<?php the_permalink(); ?>" class="violet-button read-more-button">
                        <?php esc_html_e('Read More', 'cb'); ?>
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
    </div>

    <?php the_posts_navigation(); ?>
<?php else : ?>
    <p><?php esc_html_e('No blog posts found.', 'cb'); ?></p>
<?php endif; ?>