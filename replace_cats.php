<?php
$file = 'c:\xampp\htdocs\eltomamas\wp-content\themes\eltomamas-theme\front-page.php';
$content = file_get_contents($file);

// Find the start of the categories
$start_marker = '<div class="category active container-horizontal-scroll" data-category="drinks">';
$start_pos = strpos($content, $start_marker);

// Find the end of the categories
// It ends right before: <div class="container-fluid pt-5 bg-bubbles">
$end_marker = '<div class="container-fluid pt-5 bg-bubbles">';
$end_pos = strpos($content, $end_marker);

if ($start_pos === false || $end_pos === false) {
    die("Markers not found");
}

$replacement = <<<'PHP'
            <?php
            // The `$categories` variable is defined above in the menu-selector logic.
            // Using the exact same array to ensure index alignment with Javascript.
            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                $cat_index = 0;
                foreach ( $categories as $category ) {
                    $is_cat_active = ( $cat_index === 0 ) ? 'active' : '';
                    $slug          = esc_attr( $category->slug );
                    ?>
                    <div class="category <?php echo $is_cat_active; ?> container-horizontal-scroll" data-category="<?php echo $slug; ?>">
                        <?php
                        // Fetch products for this category
                        $args = array(
                            'post_type'      => 'product',
                            'posts_per_page' => -1,
                            'tax_query'      => array(
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'term_id',
                                    'terms'    => $category->term_id,
                                ),
                            ),
                            // ensure proper ordering if needed, default is fine
                        );
                        $products_query = new WP_Query( $args );

                        if ( $products_query->have_posts() ) {
                            $products = $products_query->posts;
                            $total_products = count( $products );
                            $per_page = 6;
                            $pages = ceil( $total_products / $per_page );
                            
                            for ( $p = 0; $p < $pages; $p++ ) {
                                $is_page_active = ( $p === 0 ) ? 'active' : '';
                                ?>
                                <div class="grid row page <?php echo $is_page_active; ?> float-left">
                                    <?php
                                    $start = $p * $per_page;
                                    $page_products = array_slice( $products, $start, $per_page );
                                    
                                    foreach ( $page_products as $post ) {
                                        setup_postdata( $post );
                                        $product = wc_get_product( $post->ID );
                                        ?>
                                        <div class="col-6 mb-5">
                                            <div class="row">
                                                <div class="col-8">
                                                    <h4 class="white"><?php echo esc_html( get_the_title() ); ?></h4>
                                                    <p class="white">
                                                        <?php 
                                                        $desc = has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_content(), 15, '...' );
                                                        echo esc_html( $desc );
                                                        ?>
                                                    </p>
                                                    <span class="price white"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
                                                </div>
                                                <div class="col-4">
                                                    <?php 
                                                    if ( has_post_thumbnail( $post->ID ) ) {
                                                        echo get_the_post_thumbnail( $post->ID, 'medium', array( 'class' => 'img-fluid' ) );
                                                    } else {
                                                        // Fallback product image
                                                        ?>
                                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-pics/product_miniature.png" alt="Placeholder" class="img-fluid">
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    
                                    <?php if ( $pages > 1 ) : // Only show changer if more than 1 page ?>
                                    <div class="col-12 d-flex flex-row-reverse page-changer">
                                        <?php if ( $p < $pages - 1 ) : ?>
                                        <span class="rounded-square">
                                            <a href="#"><i class="fa-solid fa-arrow-right"></i></a>
                                        </span>
                                        <?php else: ?>
                                        <!-- spacer to keep alignment if needed, or JS will handle styles -->
                                        <?php endif; ?>
                                        
                                        <?php if ( $p > 0 ) : ?>
                                        <span class="rounded-square">
                                            <a href="#"><i class="fa-solid fa-arrow-left"></i></a>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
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
    
    PHP;

$new_content = substr($content, 0, $start_pos) . $replacement . "\n    " . substr($content, $end_pos);
file_put_contents($file, $new_content);

echo "Replacement successful.";
