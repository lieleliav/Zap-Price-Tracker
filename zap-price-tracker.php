<?php
    /**
        * Plugin Name: Zap Price Tracker for Woocommerce
        * Description: Tracking zap.co.il products prices and sets them to the lowest price!
        * Version: 1.4.1
        * Author: LielXD
        * Text Domain: zap-price-tracker
    */
?>
<?php
    if(!defined('ABSPATH')) {
        exit;
    }
?>
<?php
    require_once(ABSPATH . 'wp-admin/includes/plugin.php');
    
    $dead = '';
    if(!is_plugin_active('woocommerce/woocommerce.php')) {
        if(empty($dead)) { $dead = 'הפלאגינים הבאים חייבים להיות מותקנים\מופעלים:<br>'; }
        $dead .= '<strong>Woocommerce</strong><br>';
    }
    if(!is_plugin_active('advanced-custom-fields/acf.php')) {
        if(empty($dead)) { $dead = 'הפלאגינים הבאים חייבים להיות מותקנים\מופעלים:<br>'; }
        $dead .= '<strong>Advanced Custom Fields</strong>';
    }
    
    if(isset($dead) && !empty($dead)) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error is-dismissible" style="display: grid;place-items: center;text-align: center;">
                <h1 style="border-bottom: 0.2vh solid #333;">Zap Price Tracker</h1>
                <p>'.$GLOBALS['dead'].'</p>
            </div>';
        });
        deactivate_plugins(plugin_basename(__FILE__));
        return;
    }

    if(function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_6325f923e9f8f',
            'title' => 'עדכון מחיר מוצרים לפי זאפ',
            'fields' => array(
                array(
                    'key' => 'field_6325f92cb73f7',
                    'label' => 'האם ברצונך שמחיר מוצר זה יתעדכן לפי אתר זאפ?',
                    'name' => 'zap_checkbox',
                    'type' => 'button_group',
                    'instructions' => 'בחר באפשרות זאת אם תרצה שמחיר המוצר יתעדכן לפי זאפ,<br>
        אם תרצה שהמחיר יישאר סטטי(לא ישתנה) אז השאר אפשרות זאת כבויה.',
                    'required' => 1,
                    'conditional_logic' => 0,
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'choices' => array(
                        'false' => 'כבוי',
                        'true' => 'דלוק',
                    ),
                    'allow_null' => 0,
                    'default_value' => '',
                    'layout' => 'horizontal',
                    'return_format' => 'value',
                ),
                array(
                    'key' => 'field_632606b5d2315',
                    'label' => 'קישור או מזהה מוצר מאתר zap.co.il',
                    'name' => 'zap_model',
                    'type' => 'text',
                    'instructions' => 'הדבק את הקישור לדף המוצר בזאפ, או רק את המזהה שלו.<br>
        קישור לדוגמה:<br>
        https://www.zap.co.il/model.aspx?modelid=<strong>943747</strong><br>
        אחרי השמירה יישאר בשדה רק המזהה.',
                    'required' => 1,
                    'conditional_logic' => array(
                        array(
                            array(
                                'field' => 'field_6325f92cb73f7',
                                'operator' => '==',
                                'value' => 'true',
                            ),
                        ),
                    ),
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'default_value' => '',
                    'placeholder' => 'קישור או מזהה מוצר',
                    'prepend' => '',
                    'append' => '',
                    'maxlength' => '',
                ),
                array(
                    'key' => 'field_632625693b79a',
                    'label' => 'הוספה\\הורדה של המחיר',
                    'name' => 'zap_edit_price',
                    'type' => 'number',
                    'instructions' => 'הוספה\\הורדה למחיר הנמוך ביותר מזאפ לדוגמה אם מוצר מסוים עולה 100₪ והערך כאן יהיה 10₪ אז המחיר הסופי יהיה 110₪<br>
        אותו דבר גם לגבי הורדה אם המחיר 100₪ והערך כאן יהיה -30₪ אז המחיר הסופי יהיה 70₪.<br>
        אם ערך זה יהיה נמוך מהמחיר אז המוצר יהיה <strong>חינמי</strong>!
        <br>
        <strong>השאר ערך זה ל0 אם תרצה שהמחיר לא ישתנה.</strong>',
                    'required' => 1,
                    'conditional_logic' => array(
                        array(
                            array(
                                'field' => 'field_6325f92cb73f7',
                                'operator' => '==',
                                'value' => 'true',
                            ),
                        ),
                    ),
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'default_value' => 0,
                    'placeholder' => 'כמות להוסיף\\מספר שלילי בכדי להוריד',
                    'prepend' => '',
                    'append' => '₪',
                    'min' => '',
                    'max' => '',
                    'step' => 1,
                ),
                array(
                    'key' => 'field_632627d9de0e9',
                    'label' => 'מחיר מינימלי',
                    'name' => 'zap_price_min_checkbox',
                    'type' => 'button_group',
                    'instructions' => 'האם תרצה להציב מחיר מינימלי?<br>
        מחיר מינימלי: אם המחיר הנמוך ביותר בזאפ יהיה נמוך מערך בשדה זה, אז המחיר יהיה שווה לערך זה.',
                    'required' => 1,
                    'conditional_logic' => array(
                        array(
                            array(
                                'field' => 'field_6325f92cb73f7',
                                'operator' => '==',
                                'value' => 'true',
                            ),
                        ),
                    ),
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'choices' => array(
                        'false' => 'כבוי',
                        'true' => 'דלוק',
                    ),
                    'allow_null' => 0,
                    'default_value' => '',
                    'layout' => 'horizontal',
                    'return_format' => 'value',
                ),
                array(
                    'key' => 'field_63262764de0e8',
                    'label' => 'ציין מחיר מינימלי',
                    'name' => 'zap_price_min',
                    'type' => 'number',
                    'instructions' => 'התוכנה לא תשים למוצר זה מחיר הנמוך ממחיר שתקבע בשדה זה.',
                    'required' => 1,
                    'conditional_logic' => array(
                        array(
                            array(
                                'field' => 'field_632627d9de0e9',
                                'operator' => '==',
                                'value' => 'true',
                            ),
                        ),
                    ),
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'default_value' => '',
                    'placeholder' => 'ציין מחיר',
                    'prepend' => '',
                    'append' => '₪',
                    'min' => '',
                    'max' => '',
                    'step' => '',
                ),
                array(
                    'key' => 'field_zap_status',
                    'label' => 'מצב העדכון',
                    'name' => '',
                    'type' => 'message',
                    'message' => '',
                    'conditional_logic' => array(
                        array(
                            array(
                                'field' => 'field_6325f92cb73f7',
                                'operator' => '==',
                                'value' => 'true',
                            ),
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'product',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => 'עדכון מחיר לפי אתר zap.co.il',
            'show_in_rest' => 0,
        ));
    }
?>
<?php
    defined('MAX_FILE_SIZE') || define('MAX_FILE_SIZE', 3000000);
    require_once __DIR__ . '/simple_html_dom.php';
    require_once __DIR__ . '/admin.php';

    function ZapPriceTracker_settings() {
        return wp_parse_args(get_option('ZapPriceTracker_Settings', array()), array(
            'site_id' => '',
            'interval' => 60,
        ));
    }

    function ZapPriceTracker_model_id($value) {
        $value = trim((string) $value);
        if(ctype_digit($value)) {return $value;}
        if(preg_match('/[?&]modelid=(\d+)/i', $value, $match)) {return $match[1];}
        return '';
    }

    add_filter('acf/validate_value/key=field_632606b5d2315', 'ZapPriceTracker_validate_model', 10, 2);
    function ZapPriceTracker_validate_model($valid, $value) {
        if($valid !== true || empty($value)) {return $valid;}
        if(ZapPriceTracker_model_id($value) === '') {
            return 'לא נמצא מזהה מוצר. הדבק קישור לדף מוצר בזאפ, או את המזהה עצמו.';
        }
        return $valid;
    }

    add_filter('acf/update_value/key=field_632606b5d2315', 'ZapPriceTracker_save_model');
    function ZapPriceTracker_save_model($value) {
        return ZapPriceTracker_model_id($value);
    }

    add_action('admin_init', 'ZapPriceTracker_schedule_queue');
    function ZapPriceTracker_schedule_queue() {
        if(wp_next_scheduled('ZapPriceTracker_cron_hook')) {
            wp_clear_scheduled_hook('ZapPriceTracker_cron_hook');
        }

        if(!as_has_scheduled_action('ZapPriceTracker_queue')) {
            as_schedule_recurring_action(time(), 600, 'ZapPriceTracker_queue', array(), 'zap-price-tracker', true);
        }
    }

    register_deactivation_hook(__FILE__, 'ZapPriceTracker_deactivate');
    function ZapPriceTracker_deactivate() {
        if(function_exists('as_unschedule_all_actions')) {
            as_unschedule_all_actions('', array(), 'zap-price-tracker');
        }
    }

    function ZapPriceTracker_tracked_products() {
        return get_posts(array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_key' => 'zap_checkbox',
            'meta_value' => 'true',
        ));
    }

    function ZapPriceTracker_get_offer($modelId) {
        $response = wp_remote_get("https://www.zap.co.il/model.aspx?modelid=$modelId", array(
            'timeout' => 20,
            'user-agent' => 'ZapPriceTracker/1.4.1',
        ));
        if(is_wp_error($response)) {
            return new WP_Error('connection', 'אין חיבור לזאפ');
        }

        $code = wp_remote_retrieve_response_code($response);
        if($code == 404) {return new WP_Error('not_found', 'המוצר לא נמצא בזאפ');}
        if($code == 403 || $code == 429) {return new WP_Error('blocked', 'זאפ חסמו את הבקשה');}
        if($code != 200) {return new WP_Error('http', "זאפ החזירו שגיאה $code");}

        $page = str_get_html(wp_remote_retrieve_body($response));
        if(!$page) {return new WP_Error('page', 'לא ניתן לקרוא את הדף בזאפ');}

        $ZapProducts = $page->find('.compare-items-group[data-group-sale-type=1] .compare-item-row');
        $known = $page->find('.compare-items-group, .archive-page', 0);
        $siteid = ZapPriceTracker_settings()['site_id'];

        $offer = null;
        foreach($ZapProducts as $ZapProduct) {
            if($siteid && $ZapProduct->getAttribute('data-site-id') == $siteid) {continue;}

            $price = (float) str_replace(',', '', $ZapProduct->getAttribute('data-min-price'));
            if($price > 0 && (!$offer || $price < $offer['price'])) {
                $offer = array(
                    'price' => $price,
                    'store' => html_entity_decode($ZapProduct->getAttribute('data-site-name'), ENT_QUOTES, 'UTF-8'),
                );
            }
        }
        $page->clear();

        if($offer) {return $offer;}
        if(!$known) {return new WP_Error('markup', 'מבנה הדף בזאפ השתנה, צריך לעדכן את הפלאגין');}
        return new WP_Error('no_offers', 'אין כרגע הצעות בזאפ');
    }

    function ZapPriceTracker_update_product($productId) {
        $wcProduct = wc_get_product($productId);
        $modelId = ZapPriceTracker_model_id(get_field('zap_model', $productId));

        if($wcProduct->is_type('variable')) {
            $offer = new WP_Error('variable', 'מוצר עם וריאציות לא נתמך');
        } elseif($modelId === '') {
            $offer = new WP_Error('no_model', 'חסר מזהה מוצר של זאפ');
        } else {
            $offer = ZapPriceTracker_get_offer($modelId);
        }

        update_post_meta($productId, '_zap_last_check', time());
        if(is_wp_error($offer)) {
            update_post_meta($productId, '_zap_error', $offer->get_error_message());
            return $offer;
        }

        $price = max(0, $offer['price'] + (float) get_field('zap_edit_price', $productId));
        if(get_field('zap_price_min_checkbox', $productId) === 'true') {
            $price = max($price, (float) get_field('zap_price_min', $productId));
        }

        $wcProduct->set_regular_price($price);
        $wcProduct->save();

        update_post_meta($productId, '_zap_price', $offer['price']);
        update_post_meta($productId, '_zap_store', wp_slash($offer['store']));
        update_post_meta($productId, '_zap_updated', time());
        delete_post_meta($productId, '_zap_error');
        delete_post_meta($productId, '_zap_tries');
        return true;
    }

    add_action('ZapPriceTracker_queue', 'ZapPriceTracker_queue_products');
    function ZapPriceTracker_queue_products() {
        if(get_transient('ZapPriceTracker_blocked')) {return;}

        $products = ZapPriceTracker_tracked_products();
        update_meta_cache('post', $products);

        $due_before = time() - ZapPriceTracker_settings()['interval'] * 60 + 300;
        foreach($products as $productId) {
            if((int) get_post_meta($productId, '_zap_last_check', true) > $due_before) {continue;}
            if(as_has_scheduled_action('ZapPriceTracker_update', array($productId), 'zap-price-tracker')) {continue;}

            as_enqueue_async_action('ZapPriceTracker_update', array($productId), 'zap-price-tracker');
        }
    }

    add_action('ZapPriceTracker_update', 'ZapPriceTracker_run_update');
    function ZapPriceTracker_run_update($productId) {
        if(get_transient('ZapPriceTracker_blocked')) {return;}
        if(get_post_status($productId) !== 'publish' || get_field('zap_checkbox', $productId) !== 'true') {return;}

        sleep(1);
        $result = ZapPriceTracker_update_product($productId);
        if(!is_wp_error($result)) {return;}

        $code = $result->get_error_code();
        if($code === 'blocked') {
            set_transient('ZapPriceTracker_blocked', 1, HOUR_IN_SECONDS);
        }

        $temporary = in_array($code, array('connection', 'http', 'page'));
        if($temporary) {
            $tries = (int) get_post_meta($productId, '_zap_tries', true) + 1;
            if($tries < 3) {
                update_post_meta($productId, '_zap_tries', $tries);
                as_schedule_single_action(time() + 300, 'ZapPriceTracker_update', array($productId), 'zap-price-tracker');
            } else {
                delete_post_meta($productId, '_zap_tries');
            }
        }

        if($temporary || $code === 'blocked' || $code === 'markup') {
            throw new Exception($result->get_error_message());
        }
    }
?>