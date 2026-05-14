<?php get_header(); ?>

<!-- <div class="hero bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4"><?php bloginfo('name'); ?></h1>
                <p class="lead"><?php bloginfo('description'); ?></p>
                <a href="#content" class="btn btn-light btn-lg"><?php _e('Learn More', 'eltomamas'); ?></a>
            </div>
        </div>
    </div>
</div>
 -->
<div class="container" id="content">
    <div class="row">
        <div class="col-12">
            <?php
            if (shortcode_exists('rev_slider')) {
                echo do_shortcode('[rev_slider alias="slider-1"]');
            }
            ?>

        </div>
    </div>
</div>
<div class="container-fluid py-5 black-bg custom-insta-section d-md-block d-none">
    <div class="row">
        <div class="col-12">
            <?php
            // Using Smash Balloon Instagram Feed plugin shortcode to display 4 posts in 4 columns
            // It will fetch the latest posts/reels based on the plugin's configuration.
            echo do_shortcode('[instagram-feed num=4 cols=4 showheader=false showbutton=false showfollow=false]');
            ?>
        </div>
    </div>
</div>


<!-- Recent Posts Section -->
<!-- <div class="row mt-5">
        <div class="col-12">
            <h2 class="mb-4"><?php _e('Recent Posts', 'eltomamas'); ?></h2>
        </div>
        
        <?php
        $recent_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'post_status' => 'publish',
        ));

        if ($recent_posts->have_posts()):
            while ($recent_posts->have_posts()):
                $recent_posts->the_post();
                ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium', array('class' => 'card-img-top')); ?>
                    <?php
                    endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <p class="card-text"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                            <?php _e('Read More', 'eltomamas'); ?>
                        </a>
                    </div>
                    <div class="card-footer text-muted">
                        <?php echo get_the_date(); ?>
                    </div>
                </div>
            </div>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div> -->

<div class="container-fluid p-0 py-5 black-bg d-flex flex-column" id="menu">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <img width="100" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-medium.png"
                    alt="El Toma Más Logo" class="img-fluid float-left">
                <h2 class="ubuntu float-left mt-4 mx-4 white">Menú</h2>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12 menu-selector d-flex justify-content-between flex-wrap">
                <?php
                $categories = get_terms([
                    'taxonomy' => 'product_cat',
                    'hide_empty' => false, // 👈 CLAVE: trae todas, aunque no tengan productos
                    'exclude' => [get_term_by('slug', 'uncategorized', 'product_cat')->term_id],
                    'orderby' => 'id',

                ]);

                if (!empty($categories) && !is_wp_error($categories)) {
                    $index = 0;
                    foreach ($categories as $category) {
                        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                        $image_url = wp_get_attachment_url($thumbnail_id);

                        $is_active = ($index === 0) ? 'active' : '';
                        $fallback_img = get_template_directory_uri() . '/assets/images/menu-pics/product_miniature.png';
                        $final_image = $image_url ? $image_url : $fallback_img;

                        echo '<div class="menu-item ' . $is_active . ' flex-nowrap">';
                        echo '<img src="' . esc_url($final_image) . '" height="120px" alt="' . esc_attr($category->name) . '">';
                        echo '<span class="' . $is_active . '" data-page-pos="' . esc_attr($category->term_id) . '">' . esc_html($category->name) . '</span>';
                        echo '</div>';
                        $index++;
                    }
                }
                ?>
            </div>
            <div class="col-3 mt-120">
                <h3 class="section-title white">Drinks</h3>
            </div>
        </div>
        <div id="products-grid"></div>
        <?php
        // The `$categories` variable is defined above in the menu-selector logic.
// Using the exact same array to ensure index alignment with Javascript.
        if (!empty($categories) && !is_wp_error($categories)) {
            $cat_index = 0;
            foreach ($categories as $category) {
                $is_cat_active = ($cat_index === 0) ? 'active' : '';
                $slug = esc_attr($category->slug);
                ?>
                <div class="category <?php echo $is_cat_active; ?> " data-category="<?php echo $slug; ?>">
                    <?php
                    // Fetch products for this category
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => -1,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_cat',
                                'field' => 'term_id',
                                'terms' => $category->term_id,
                            ),
                        ),
                        'orderby' => 'date',
                        'order' => 'ASC', // newest first, use 'ASC' for oldest first
                    );
                    $products_query = new WP_Query($args);

                    if ($products_query->have_posts()) {
                        $products = $products_query->posts;
                        $total_products = count($products);
                        $per_page = 6;
                        $total_pages = ceil($total_products / $per_page);

                        for ($p = 0; $p < $total_pages; $p++) {
                            $is_page_active = ($p === 0) ? 'active' : '';
                            ?>
                            <div class="grid row page <?php echo $is_page_active; ?> float-left">
                                <?php
                                $start = $p * $per_page;
                                $page_products = array_slice($products, $start, $per_page);

                                foreach ($page_products as $post) {
                                    setup_postdata($post);
                                    $product = wc_get_product($post->ID);
                                    ?>
                                    <div class="col-12 col-md-6 mb-5 ">
                                        <div class="row">
                                            <div class="col-8">
                                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>">
                                                    <h4 class="white"><?php echo esc_html(get_the_title()); ?></h4>
                                                </a>
                                                <p class="white">
                                                    <?php
                                                    $desc = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 15, '...');
                                                    echo esc_html($desc);
                                                    ?>
                                                </p>
                                                <span class="price white"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                                            </div>
                                            <div class="col-4">
                                                <a href="<?php echo esc_url(get_permalink($post->ID)); ?>"
                                                    class="hover-geom-wrapper d-block" style="border-radius: 12px;">
                                                    <?php
                                                    if (has_post_thumbnail($post->ID)) {
                                                        echo get_the_post_thumbnail($post->ID, 'medium', array('class' => 'img-fluid'));
                                                    } else {
                                                        // Fallback product image
                                                        ?>
                                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-pics/product_miniature.png"
                                                            alt="Placeholder" class="img-fluid">
                                                        <?php
                                                    }
                                                    ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                                <?php if ($total_pages > 1): // Only show changer if more than 1 page ?>
                                    <div class="col-12 d-flex flex-row-reverse page-changer mb-5">
                                        <?php if ($p < $total_pages - 1): ?>
                                            <span class="rounded-square">
                                                <a href="#"><i class="fa-solid fa-arrow-right"></i></a>
                                            </span>
                                            <?php
                                        else: ?>
                                            <!-- spacer to keep alignment if needed, or JS will handle styles -->
                                            <?php
                                        endif; ?>

                                        <?php if ($p > 0): ?>
                                            <span class="rounded-square">
                                                <a href="#"><i class="fa-solid fa-arrow-left"></i></a>
                                            </span>
                                            <?php
                                        endif; ?>
                                    </div>
                                    <?php
                                endif; ?>
                            </div>
                            <?php
                        }
                        wp_reset_postdata();
                    } else {
                        // No products message
                        ?>
                        <div class="grid row page active float-left">
                            <div class="col-12 mb-5 text-center">
                                <h4 class="white">Próximamente</h4>
                                <p class="white">¡Más productos están por llegar a esta categoría!</p>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
                $cat_index++;
            }
        } else {
            echo '<p class="text-white">WooCommerce is not active or no categories found.</p>';
        }
        ?>
    </div>
    <div class="container-fluid pt-5 bg-blue-gradient our-flavors pt-100">
        <div class="row">
            <div id="floating-product" class="col-12 text-center">
                <h4>Our <br />Flavors</h4>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-floating.png" alt="Image 1"
                    class="img-fluid">
            </div>
        </div>
    </div>
    <div class="container-fluid pt-5 bg-bubbles">
        <div class="row">
            <div class="col-12 text-center">
                <h4 class="cinematic-title">Dare to taste <br />the freshness</h4>
                <p class="sub-headline">Ready to enjoy anytime.</p>
                <section class="assembly-section">
                    <div class="scene mx-auto" id="scene">
                        <div class="glow" id="glow"></div>

                        <img class="part base2-class" id="part-base2"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/prod-base2.png" alt="base2">
                        <img class="part base-class" id="part-base"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/prod-base.png" alt="base">
                        <img class="part topPart-class" id="part-top"
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/prod-top.png" alt="top">

                        <div class="sub-headline tagline-class" id="tagline">Servicar · El Toma Más</div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <section class="scroll-anim">
        <canvas id="hero-canvas"></canvas>
    </section>


    <?php get_footer(); ?>