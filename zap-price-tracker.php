<?php
    /**
        * Plugin Name: Zap Price Tracker for Woocommerce
        * Description: Tracking zap.co.il products prices and sets them to the lowest price!
        * Version: 1.2.8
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
        deactivate_plugins('zap-price-tracker/zap-price-tracker.php');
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
        אם תרצה שהמחיר יישאר סטטי(לא ישתנה) אז השאר אפשרות זאת מכובת.',
                    'required' => 1,
                    'conditional_logic' => 0,
                    'wrapper' => array(
                        'width' => '',
                        'class' => '',
                        'id' => '',
                    ),
                    'choices' => array(
                        'false' => 'מכובה',
                        'true' => 'דלוק',
                    ),
                    'allow_null' => 0,
                    'default_value' => '',
                    'layout' => 'horizontal',
                    'return_format' => 'value',
                ),
                array(
                    'key' => 'field_632606b5d2315',
                    'label' => 'ציין מזהה מוצר מאתר zap.co.il',
                    'name' => 'zap_model',
                    'type' => 'text',
                    'instructions' => 'העתק לשדה זה את מזהה המוצר של זאפ,<br>
        לדוגמה:<br>
        <strong>943747</strong><br>
        תוכלו למצוא את זה בדף המוצר באתר זאפ במיקום הקישור, קישור לדוגמה:<br>
        https://www.zap.co.il/model.aspx?modelid=<strong>943747</strong>',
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
                    'placeholder' => 'מזהה מוצר',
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
                        'false' => 'מכובה',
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
    require_once 'simple_html_dom.php';

    // Custom filter timer for cron job for info check https://developer.wordpress.org/plugins/cron/understanding-wp-cron-scheduling/
    add_filter( 'cron_schedules', 'ZapPriceTracker_add_cron_interval' );
    function ZapPriceTracker_add_cron_interval($schedules) { 
        $schedules['ZapPriceTracker_Timer'] = array(
            'interval' => 600,
            'display'  => esc_html__( 'כל 10 דקות' ), );
        return $schedules;
    }

    // Set timestamp name as written in the custom or built in cron job
    $timestamp = 'ZapPriceTracker_Timer';

    // Checking if Cron job exist but not at the timestamp we want!
    $hookName = 'ZapPriceTracker_cron_hook';
    $hook = wp_get_scheduled_event($hookName);
    if(isset($hook) && $hook->schedule !== $timestamp) {
        wp_clear_scheduled_hook($hookName);
        wp_schedule_event(time(), $timestamp, $hookName);
    }

    if(!wp_next_scheduled($hookName)) {
        wp_schedule_event(time(), $timestamp, $hookName);
    }

    // Cron Job Setup
    add_action($hookName, 'UpdateProductsPriceByZap');
    function UpdateProductsPriceByZap() {
        set_time_limit(0);
        
        $args = array( 'post_type' => 'product', 'posts_per_page' => -1 );
        $products = get_posts($args);
        
        // locating number of products already checked.
        $option_name = 'ZapPriceTracker_Current';
        if(!get_option($option_name)) {
            add_option($option_name, 0);
        }
        
        // SiteId from Zap
        $siteid = 8953;
        
        // setting up loop limits.
        $loop_jump = 100;
        $loop_until = get_option($option_name) + $loop_jump;
        
        for($key=get_option($option_name); $key<$loop_until; $key++) {
            if($key > count($products)) {break;}
            
            $product = $products[$key];
            if(!isset($product)) {continue;}
            
            $productId = $product->ID;
            
            $checkbox = get_field('zap_checkbox', $productId);
            $modelId = get_field('zap_model', $productId);
            
            if(empty($modelId)) {
                update_field('zap_checkbox', 'false', $productId);
                continue;
            }

            if($checkbox !== 'false' && isset($modelId)) {
                $page = file_get_html("https://www.zap.co.il/model.aspx?modelid=$modelId");
                $productsDivs = $page->find('#div_RegularSale', 0);
                if(!isset($productsDivs)) {continue;}
                
                $ZapProducts = $productsDivs->find('[data-total-price]');
                if(!isset($ZapProducts) || count($ZapProducts) == 0) {continue;}
                
                $targetProduct = $ZapProducts[0];
                if($targetProduct->getAttribute('data-siteid') == $siteid && isset($siteid) && $siteid != false) {
                    $targetProduct = $ZapProducts[1];
                }
                
                $lowest_price = $targetProduct->getAttribute('data-total-price');
                if(!isset($lowest_price) || empty($lowest_price)) {continue;}

                $lowest_price = $lowest_price + get_field('zap_edit_price', $productId);
                $isSale = get_post_meta($productId, '_sale_price', true);
                
                if(get_field('zap_price_min_checkbox', $productId) !== 'false') {
                    $minPrice = get_field('zap_price_min', $productId);
                    if($lowest_price <= $minPrice) {
                        update_post_meta($productId, '_regular_price', $minPrice);
                        if($isSale == null) {
                            update_post_meta($productId, '_price', $minPrice);
                        }
                    }
                }

                update_post_meta($productId, '_regular_price', $lowest_price);
                if($isSale == null) {
                    update_post_meta($productId, '_price', $lowest_price);
                }
            }
        }
        
        update_option($option_name, $loop_until);
        
        if(get_option($option_name) > count($products)) {
            update_option($option_name, 0);
        }
    }
?>
