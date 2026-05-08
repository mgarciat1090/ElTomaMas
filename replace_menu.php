<?php
$file = 'c:\xampp\htdocs\eltomamas\wp-content\themes\eltomamas-theme\front-page.php';
$content = file_get_contents($file);

$target = <<<'PHP'
                <?php
$categories = get_terms([
    'taxonomy' => 'product_cat',
    'hide_empty' => false, // 👈 CLAVE: trae todas, aunque no tengan productos
    'exclude' => [get_term_by('slug', 'uncategorized', 'product_cat')->term_id],
    'orderby' => 'id',

]);

if (!empty($categories) && !is_wp_error($categories)) {
    foreach ($categories as $category) {
        // 👇 Obtener ID de la imagen
        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
        // 👇 Obtener URL de la imagen
        $image_url = wp_get_attachment_url($thumbnail_id);
        echo '<div class="menu-item">';
        if ($image_url) {
            echo '<img src="' . $image_url . '" height="120px" alt="">';
        }
        echo "<?php echo $category->name ?>";
        echo '<span class="" data-page-pos="' . $category->term_id . '">' . $category->name . '</span>';
        echo '</div>';
    }
}
?>
PHP;

$replacement = <<<'PHP'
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

        $is_active = ( $index === 0 ) ? 'active' : '';
        $fallback_img = get_template_directory_uri() . '/assets/images/menu-pics/product_miniature.png';
        $final_image = $image_url ? $image_url : $fallback_img;

        echo '<div class="menu-item ' . $is_active . '">';
        echo '<img src="' . esc_url($final_image) . '" height="120px" alt="' . esc_attr($category->name) . '">';
        echo '<span class="' . $is_active . '" data-page-pos="' . esc_attr($category->term_id) . '">' . esc_html($category->name) . '</span>';
        echo '</div>';
        $index++;
    }
}
?>
PHP;

// normalize line endings just in case
$target = str_replace("\r\n", "\n", $target);
$content = str_replace("\r\n", "\n", $content);

$content = str_replace($target, $replacement, $content);

file_put_contents($file, $content);
echo "Replaced menu-selector.";
