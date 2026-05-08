<aside id="secondary" class="widget-area">
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <?php dynamic_sidebar('sidebar-1'); ?>
    <?php else : ?>
        <!-- Default sidebar content if no widgets are added -->
        <section class="widget widget_search">
            <?php get_search_form(); ?>
        </section>
        
        <section class="widget widget_recent_entries">
            <h2 class="widget-title"><?php _e('Recent Posts', 'eltomamas'); ?></h2>
            <ul>
                <?php
                $recent_posts = wp_get_recent_posts(array(
                    'numberposts' => 5,
                    'post_status' => 'publish'
                ));
                foreach ($recent_posts as $recent) :
                ?>
                    <li>
                        <a href="<?php echo get_permalink($recent['ID']); ?>">
                            <?php echo esc_html($recent['post_title']); ?>
                        </a>
                    </li>
                <?php endforeach; wp_reset_query(); ?>
            </ul>
        </section>
        
        <section class="widget widget_categories">
            <h2 class="widget-title"><?php _e('Categories', 'eltomamas'); ?></h2>
            <ul>
                <?php wp_list_categories(array('title_li' => '')); ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
