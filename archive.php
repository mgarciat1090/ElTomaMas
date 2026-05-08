<?php get_header(); ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <header class="page-header mb-4">
                <?php the_archive_title('<h1 class="page-title">', '</h1>'); ?>
                <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
            </header>
            
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail mb-3">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium', array('class' => 'img-fluid rounded')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <header class="entry-header mb-3">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="entry-meta text-muted">
                                <span class="posted-on"><?php echo get_the_date(); ?></span>
                                <span class="byline"> <?php _e('by', 'eltomamas'); ?> <?php the_author(); ?></span>
                            </div>
                        </header>
                        
                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                            <?php _e('Read More', 'eltomamas'); ?>
                        </a>
                    </article>
                <?php endwhile; ?>
                
                <nav aria-label="Page navigation">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('&laquo; Previous', 'eltomamas'),
                        'next_text' => __('Next &raquo;', 'eltomamas'),
                    ));
                    ?>
                </nav>
                
            <?php else : ?>
                <p><?php _e('No posts found in this archive.', 'eltomamas'); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
