<?php get_header(); ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <div class="error-404">
                <h1 class="display-1">404</h1>
                <h2 class="mb-4"><?php _e('Oops! Page Not Found', 'eltomamas'); ?></h2>
                <p class="lead mb-4">
                    <?php _e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'eltomamas'); ?>
                </p>
                
                <div class="search-form mb-4">
                    <?php get_search_form(); ?>
                </div>
                
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary btn-lg">
                    <?php _e('Go to Homepage', 'eltomamas'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
