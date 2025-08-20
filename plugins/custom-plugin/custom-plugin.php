<?php
/**
 * Plugin Name: Custom Plugin
 * Plugin URI: http://example.com
 * Description: A custom plugin for development purposes.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 */

// プラグインが直接アクセスされることを防ぐ
if (!defined('ABSPATH')) {
    exit;
}

// プラグインのメインクラス
class CustomPlugin {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // 管理画面メニューを追加
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // ショートコードを登録
        add_shortcode('custom_hello', array($this, 'custom_hello_shortcode'));
    }
    
    public function activate() {
        // プラグイン有効化時の処理
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        // プラグイン無効化時の処理
        flush_rewrite_rules();
    }
    
    public function add_admin_menu() {
        add_options_page(
            'Custom Plugin Settings',
            'Custom Plugin',
            'manage_options',
            'custom-plugin',
            array($this, 'admin_page')
        );
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Custom Plugin Settings</h1>
            <p>This is a sample admin page for the custom plugin.</p>
        </div>
        <?php
    }
    
    public function custom_hello_shortcode($atts) {
        $atts = shortcode_atts(array(
            'name' => 'World'
        ), $atts);
        
        return '<p>Hello, ' . esc_html($atts['name']) . '!</p>';
    }
}

// プラグインを初期化
new CustomPlugin();
?>
