<?php
/*
Plugin Name: Classic Blocks Builder
Description: Classic Editor page builder with Bootstrap grid, Flexbox, and live previews.
Version: 1.3
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

// Enqueue admin scripts and styles
add_action('admin_enqueue_scripts', 'cbb_enqueue_admin_assets');
function cbb_enqueue_admin_assets($hook) {
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
        wp_enqueue_style('cbb-admin-style', plugin_dir_url(__FILE__) . 'style.css');
        wp_enqueue_media(); // WordPress media uploader
        wp_enqueue_script('cbb-admin-js', plugin_dir_url(__FILE__) . 'admin.js', array(), '1.0', true);
    }
}

// Add meta box
add_action('add_meta_boxes', 'cbb_add_meta_box');
function cbb_add_meta_box() {
    add_meta_box(
        'blocks_builder',
        'Blocks Builder',
        'cbb_render_meta_box',
        array('post','page'),
        'normal',
        'high'
    );
}

// Render meta box
function cbb_render_meta_box($post) {
    $rows = get_post_meta($post->ID, '_blocks_builder_data', true);
    if (!is_array($rows)) $rows = array();
    ?>
    <div id="blocks-builder-container">
        <button type="button" class="button button-primary" id="add-row">+ Add Row</button>
        <ul id="rows-list">
            <?php foreach ($rows as $row): ?>
            <li class="row-item" data-direction="<?php echo esc_attr($row['direction'] ?? 'row'); ?>" 
                data-justify="<?php echo esc_attr($row['justify'] ?? 'start'); ?>" 
                data-align="<?php echo esc_attr($row['align'] ?? 'start'); ?>">

                <button type="button" class="remove-row">× Remove Row</button>

                <div class="row-controls">
                    <label>Flex Direction:
                        <select class="row-direction">
                            <option value="row" <?php selected($row['direction'] ?? '', 'row'); ?>>Row</option>
                            <option value="column" <?php selected($row['direction'] ?? '', 'column'); ?>>Column</option>
                        </select>
                    </label>
                    <label>Justify:
                        <select class="row-justify">
                            <option value="start" <?php selected($row['justify'] ?? '', 'start'); ?>>Start</option>
                            <option value="center" <?php selected($row['justify'] ?? '', 'center'); ?>>Center</option>
                            <option value="end" <?php selected($row['justify'] ?? '', 'end'); ?>>End</option>
                            <option value="between" <?php selected($row['justify'] ?? '', 'between'); ?>>Space Between</option>
                            <option value="around" <?php selected($row['justify'] ?? '', 'around'); ?>>Space Around</option>
                        </select>
                    </label>
                    <label>Align:
                        <select class="row-align">
                            <option value="start" <?php selected($row['align'] ?? '', 'start'); ?>>Start</option>
                            <option value="center" <?php selected($row['align'] ?? '', 'center'); ?>>Center</option>
                            <option value="end" <?php selected($row['align'] ?? '', 'end'); ?>>End</option>
                            <option value="stretch" <?php selected($row['align'] ?? '', 'stretch'); ?>>Stretch</option>
                        </select>
                    </label>
                </div>

                <ul class="blocks-list">
                    <?php foreach ($row['blocks'] as $block): ?>
                    <li class="block-item" data-type="<?php echo esc_attr($block['type']); ?>">
                        <select class="block-type">
                            <option value="h1" <?php selected($block['type'], 'h1'); ?>>H1</option>
                            <option value="h2" <?php selected($block['type'], 'h2'); ?>>H2</option>
                            <option value="h3" <?php selected($block['type'], 'h3'); ?>>H3</option>
                            <option value="h4" <?php selected($block['type'], 'h4'); ?>>H4</option>
                            <option value="h5" <?php selected($block['type'], 'h5'); ?>>H5</option>
                            <option value="h6" <?php selected($block['type'], 'h6'); ?>>H6</option>
                            <option value="p" <?php selected($block['type'], 'p'); ?>>Paragraph</option>
                            <option value="img" <?php selected($block['type'], 'img'); ?>>Image</option>
                            <option value="button" <?php selected($block['type'], 'button'); ?>>Button</option>
                        </select>
                        <input type="text" class="block-content" value="<?php echo esc_attr($block['content']); ?>" placeholder="Content or URL">
                        <select class="block-col">
                            <option value="col-12" <?php selected($block['col'] ?? '', 'col-12'); ?>>Full width</option>
                            <option value="col-6" <?php selected($block['col'] ?? '', 'col-6'); ?>>Half width</option>
                            <option value="col-4" <?php selected($block['col'] ?? '', 'col-4'); ?>>One-third width</option>
                        </select>
                        <div class="block-preview-container">
                            <?php
                            switch ($block['type']) {
                                case 'h1': echo '<h1 class="block-preview">'.esc_html($block['content'] ?: 'Heading 1').'</h1>'; break;
                                case 'h2': echo '<h2 class="block-preview">'.esc_html($block['content'] ?: 'Heading 2').'</h2>'; break;
                                case 'h3': echo '<h3 class="block-preview">'.esc_html($block['content'] ?: 'Heading 3').'</h3>'; break;
                                case 'p': echo '<p class="block-preview">'.esc_html($block['content'] ?: 'Paragraph').'</p>'; break;
                                case 'img':
                                    if ($block['content']) echo '<img src="'.esc_url($block['content']).'" class="img-fluid block-preview">';
                                    else echo '<button type="button" class="select-image button">Select Image</button>';
                                    break;
                                case 'button': echo '<button class="btn btn-primary block-preview">'.esc_html($block['content'] ?: 'Button').'</button>'; break;
                            }
                            ?>
                        </div>
                        <button type="button" class="remove-block">× Remove</button>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="button add-block">+ Add Block</button>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <input type="hidden" id="blocks_builder_data" name="blocks_builder_data" value='<?php echo esc_attr(json_encode($rows)); ?>'>
    <?php
}

// Save meta box data
add_action('save_post', 'cbb_save_blocks_builder');
function cbb_save_blocks_builder($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['blocks_builder_data'])) {
        $rows = json_decode(stripslashes($_POST['blocks_builder_data']), true);
        if (is_array($rows)) update_post_meta($post_id, '_blocks_builder_data', $rows);
    }
}

// Render front-end content
add_filter('the_content', 'cbb_render_blocks_content');
function cbb_render_blocks_content($content) {
    global $post;
    $rows = get_post_meta($post->ID, '_blocks_builder_data', true);
    if (!is_array($rows) || empty($rows)) return $content;

    $output = '';
    foreach ($rows as $row) {
        $direction = $row['direction'] ?? 'row';
        $justify = $row['justify'] ?? 'start';
        $align = $row['align'] ?? 'start';
        $flexClasses = "d-flex flex-$direction justify-content-$justify align-items-$align";
        $output .= '<div class="container"><div class="row '.$flexClasses.'">';
        foreach ($row['blocks'] as $block) {
            $colClass = !empty($block['col']) ? esc_attr($block['col']) : 'col-12';
            $output .= '<div class="'.$colClass.'">';
            switch ($block['type']) {
                case 'img':
                    $output .= '<img src="'.esc_url($block['content']).'" class="img-fluid" alt="">';
                    break;
                case 'button':
                    $output .= '<a href="'.esc_url($block['content']).'" class="btn btn-primary">Click Here</a>';
                    break;
                default:
                    $output .= '<'.esc_attr($block['type']).'>'.esc_html($block['content']).'</'.esc_attr($block['type']).'>';
            }
            $output .= '</div>';
        }
        $output .= '</div></div>';
    }

    return $output . $content;
}
