<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="input-group">
        <input type="search" 
               class="form-control" 
               placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'eltomamas'); ?>"
               value="<?php echo get_search_query(); ?>" 
               name="s" 
               title="<?php echo esc_attr_x('Search for:', 'label', 'eltomamas'); ?>" />
        <button type="submit" class="btn btn-primary">
            <?php echo esc_html_x('Search', 'submit button', 'eltomamas'); ?>
        </button>
    </div>
</form>
