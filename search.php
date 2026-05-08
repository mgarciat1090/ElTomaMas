<?php get_header(); ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <header class="page-header mb-4">
                <h1 class="page-title">
                    <?php
                    printf(
                        __('Search Results for: %s', 'eltomamas'),
                        '<span class="text-primary">' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>
            
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-4'); ?>>
                        <header class="entry-header">
                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="entry-meta text-muted mb-2">
                                <span class="posted-on"><?php echo get_the_date(); ?></span>
                            </div>
                        </header>
                        
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-primary">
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
                <div class="alert alert-info">
                    <p><?php _e('Sorry, no results were found. Please try another search.', 'eltomamas'); ?></p>
                </div>
                <?php get_search_form(); ?>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
