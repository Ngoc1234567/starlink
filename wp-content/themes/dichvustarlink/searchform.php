<form action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search" class="search-form">
    <label class="screen-reader-text" for="search-<?php echo esc_attr($args['input_id'] ?? 'main'); ?>">Tìm bài viết và gói cước</label>
    <input type="search" id="search-<?php echo esc_attr($args['input_id'] ?? 'main'); ?>" name="s" placeholder="Tìm bài viết, gói cước…" value="<?php echo esc_attr(get_search_query(false)); ?>" required>
    <button class="button button-primary" type="submit"><?php echo dvsl_icon('search'); ?><span class="screen-reader-text">Tìm kiếm</span></button>
</form>