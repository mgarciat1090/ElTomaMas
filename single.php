<?php get_header(); ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail mb-4">
                            <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <header class="entry-header mb-4">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        <div class="entry-meta text-muted">
                            <span class="posted-on">
                                <i class="bi bi-calendar"></i> <?php echo get_the_date(); ?>
                            </span>
                            <span class="byline ms-3">
                                <i class="bi bi-person"></i> <?php the_author(); ?>
                            </span>
                            <?php if (has_category()) : ?>
                                <span class="categories ms-3">
                                    <i class="bi bi-folder"></i> <?php the_category(', '); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>
                    
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                    
                    <?php if (has_tag()) : ?>
                        <footer class="entry-footer mt-4">
                            <div class="tags">
                                <?php the_tags('<span class="badge bg-secondary me-1">', '</span><span class="badge bg-secondary me-1">', '</span>'); ?>
                            </div>
                        </footer>
                    <?php endif; ?>
                </article>
                
                <!-- Post Navigation -->
                <nav class="post-navigation my-5">
                    <div class="row">
                        <div class="col-6">
                            <?php
                            $prev_post = get_previous_post();
                            if ($prev_post) :
                            ?>
                                <a href="<?php echo get_permalink($prev_post); ?>" class="btn btn-outline-primary">
                                    &laquo; <?php _e('Previous Post', 'eltomamas'); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="col-6 text-end">
                            <?php
                            $next_post = get_next_post();
                            if ($next_post) :
                            ?>
                                <a href="<?php echo get_permalink($next_post); ?>" class="btn btn-outline-primary">
                                    <?php _e('Next Post', 'eltomamas'); ?> &raquo;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
                
                <!-- Comments -->
                <?php
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
                
            <?php endwhile; endif; ?>
        </div>
        
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
