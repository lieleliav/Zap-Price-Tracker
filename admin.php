<?php
    if(!defined('ABSPATH')) {
        exit;
    }

    function ZapPriceTracker_status_html($productId) {
        if(get_post_meta($productId, 'zap_checkbox', true) !== 'true') {
            return '<span aria-hidden="true">—</span><span class="screen-reader-text">המעקב כבוי</span>';
        }

        $price = get_post_meta($productId, '_zap_price', true);
        $error = get_post_meta($productId, '_zap_error', true);

        $html = '<div dir="rtl" style="text-align: ' . (is_rtl() ? 'right' : 'left') . ';">';
        if($price !== '') {
            $html .= '<strong>' . wc_price($price) . '</strong><br>';
            $html .= esc_html(get_post_meta($productId, '_zap_store', true)) . '<br>';
            $html .= 'עודכן ב-' . esc_html(wp_date('d/m/Y H:i', (int) get_post_meta($productId, '_zap_updated', true))) . '<br>';
        } elseif(!$error) {
            $html .= 'עוד לא עודכן<br>';
        }
        if($error) {
            $html .= '<span style="color: #b32d2e;">שגיאה: ' . esc_html($error) . '</span><br>';
        }
        $html .= '<button type="button" class="button button-small zap-update">עדכן עכשיו</button>';
        return $html . '</div>';
    }

    function ZapPriceTracker_status_box($productId) {
        echo '<div class="zap-status" data-product="' . (int) $productId . '" aria-live="polite">' . ZapPriceTracker_status_html($productId) . '</div>';
    }

    add_filter('manage_edit-product_columns', 'ZapPriceTracker_add_column', 20);
    function ZapPriceTracker_add_column($columns) {
        $new = array();
        foreach($columns as $key => $label) {
            $new[$key] = $label;
            if($key === 'price') {$new['zap_status'] = 'מחיר בזאפ';}
        }
        if(!isset($new['zap_status'])) {$new['zap_status'] = 'מחיר בזאפ';}
        return $new;
    }

    add_action('manage_product_posts_custom_column', 'ZapPriceTracker_show_column', 10, 2);
    function ZapPriceTracker_show_column($column, $productId) {
        if($column === 'zap_status') {ZapPriceTracker_status_box($productId);}
    }

    add_action('acf/render_field/key=field_zap_status', 'ZapPriceTracker_show_field');
    function ZapPriceTracker_show_field() {
        ZapPriceTracker_status_box(get_the_ID());
        echo '<p class="description">העדכון משתמש בהגדרות השמורות. אם שינית משהו, שמור קודם את המוצר.</p>';
    }

    add_action('admin_enqueue_scripts', 'ZapPriceTracker_admin_script');
    function ZapPriceTracker_admin_script() {
        if(!in_array(get_current_screen()->id, array('product', 'edit-product'))) {return;}

        wp_add_inline_style('common', '@media (min-width: 783px) { .wp-list-table .column-zap_status { width: 170px; } } #acf-group_6325f923e9f8f .inside { direction: rtl; text-align: right; } #acf-group_6325f923e9f8f .zap-status > div { text-align: right !important; }');
        wp_enqueue_script('zap-price-tracker', plugins_url('admin.js', __FILE__), array(), '1.4.1', true);
        wp_localize_script('zap-price-tracker', 'ZapPriceTracker', array(
            'url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('zap_update_product'),
        ));
    }

    add_action('wp_ajax_zap_update_product', 'ZapPriceTracker_ajax_update');
    function ZapPriceTracker_ajax_update() {
        check_ajax_referer('zap_update_product', 'nonce');

        $productId = isset($_POST['product']) ? absint($_POST['product']) : 0;
        if(get_post_type($productId) !== 'product' || !current_user_can('edit_post', $productId)) {
            wp_send_json_error(null, 403);
        }

        if(get_post_meta($productId, 'zap_checkbox', true) === 'true') {
            ZapPriceTracker_update_product($productId);
        }

        $product = wc_get_product($productId);
        wp_send_json_success(array(
            'status' => ZapPriceTracker_status_html($productId),
            'price' => $product->get_price_html(),
            'regular_price' => wc_format_localized_price($product->get_regular_price()),
            'sale_price' => wc_format_localized_price($product->get_sale_price()),
        ));
    }

    add_action('admin_menu', 'ZapPriceTracker_add_menu', 60);
    function ZapPriceTracker_add_menu() {
        add_submenu_page('woocommerce', 'Zap Price Tracker', 'Zap Price Tracker', 'manage_woocommerce', 'zap-price-tracker', 'ZapPriceTracker_settings_page');
    }

    function ZapPriceTracker_intervals() {
        return array(
            10 => 'כל 10 דקות',
            30 => 'כל חצי שעה',
            60 => 'כל שעה',
            360 => 'כל 6 שעות',
            1440 => 'פעם ביום',
        );
    }

    add_action('admin_init', 'ZapPriceTracker_register_settings');
    function ZapPriceTracker_register_settings() {
        register_setting('ZapPriceTracker', 'ZapPriceTracker_Settings', array(
            'sanitize_callback' => 'ZapPriceTracker_sanitize_settings',
        ));
    }

    add_filter('option_page_capability_ZapPriceTracker', 'ZapPriceTracker_settings_capability');
    function ZapPriceTracker_settings_capability() {
        return 'manage_woocommerce';
    }

    function ZapPriceTracker_sanitize_settings($input) {
        $site_id = isset($input['site_id']) ? absint($input['site_id']) : 0;
        $interval = isset($input['interval']) ? absint($input['interval']) : 60;

        return array(
            'site_id' => $site_id ? (string) $site_id : '',
            'interval' => array_key_exists($interval, ZapPriceTracker_intervals()) ? $interval : 60,
        );
    }

    function ZapPriceTracker_settings_page() {
        $settings = ZapPriceTracker_settings();
        $products = ZapPriceTracker_tracked_products();
        $errors = 0;
        foreach($products as $productId) {
            if(get_post_meta($productId, '_zap_error', true)) {$errors++;}
        }
        ?>
        <div class="wrap" dir="rtl">
            <style>.wrap[dir=rtl] .form-table th, .wrap[dir=rtl] .submit { text-align: right; }</style>
            <h1>Zap Price Tracker</h1>
            <?php settings_errors(); ?>
            <p>
                מוצרים במעקב: <strong><?php echo count($products); ?></strong><br>
                מוצרים עם שגיאה: <strong><?php echo $errors; ?></strong><br>
                <a href="<?php echo esc_url(admin_url('edit.php?post_type=product')); ?>">לרשימת המוצרים</a><br>
                <a href="<?php echo esc_url(admin_url('admin.php?page=wc-status&tab=action-scheduler&s=ZapPriceTracker')); ?>">לתור העדכונים</a>
            </p>
            <form method="post" action="options.php">
                <?php settings_fields('ZapPriceTracker'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="zap_site_id">מזהה החנות שלך בזאפ</label></th>
                        <td>
                            <input type="number" min="1" id="zap_site_id" name="ZapPriceTracker_Settings[site_id]" value="<?php echo esc_attr($settings['site_id']); ?>" class="regular-text" aria-describedby="zap_site_id_help">
                            <p class="description" id="zap_site_id_help">ההצעות של חנות זו לא ישפיעו על המחיר. המזהה מופיע בקישור לדף החנות בזאפ, אחרי <span dir="ltr">siteid=</span>. אם אין לך חנות בזאפ, השאר ריק.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="zap_interval">תדירות עדכון</label></th>
                        <td>
                            <select id="zap_interval" name="ZapPriceTracker_Settings[interval]" aria-describedby="zap_interval_help">
                                <?php foreach(ZapPriceTracker_intervals() as $minutes => $label) { ?>
                                    <option value="<?php echo $minutes; ?>" <?php selected($settings['interval'], $minutes); ?>><?php echo esc_html($label); ?></option>
                                <?php } ?>
                            </select>
                            <p class="description" id="zap_interval_help">כל כמה זמן לבדוק כל מוצר.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button('שמור הגדרות'); ?>
            </form>
        </div>
        <?php
    }
?>
