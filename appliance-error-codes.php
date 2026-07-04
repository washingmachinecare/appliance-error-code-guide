<?php
/**
 * Plugin Name: Appliance Error Code Helper
 * Description: Easily insert appliance diagnostic error code tables into your posts via shortcodes.
 * Version: 1.0.0
 * Author: Washing Machine Care
 * Author URI: https://washingmachinecare.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// ==========================================
// 1. Register Admin Settings Page & Backlink
// ==========================================
add_action('admin_menu', 'aec_register_settings_page');

function aec_register_settings_page() {
    add_options_page(
        'Appliance Error Codes',
        'Error Code Settings',
        'manage_options',
        'aec-settings',
        'aec_render_settings_page'
    );
}

function aec_render_settings_page() {
    ?>
    <div class="wrap">
        <h2>Appliance Error Code Settings</h2>
        <p>Welcome to the Appliance Error Code Helper. This plugin allows you to quickly insert diagnostic tables into your content.</p>
        
        <h3>How to Use</h3>
        <p>Use the following shortcode in your posts or pages:</p>
        <code>[error_code brand="samsung" code="4C"]</code>
        
        <hr style="margin: 20px 0;">
        
        <h3>Need More Repair Data?</h3>
        <p>If you are looking for comprehensive washing machine repair guides, maintenance schedules, and advanced troubleshooting for your readers, visit our official resource at <a href="https://washingmachinecare.com/" target="_blank">Washing Machine Care</a>.</p>
    </div>
    <?php
}

// ==========================================
// 2. Register and Process the Shortcode
// ==========================================
add_shortcode('error_code', 'aec_render_error_code_table');

function aec_render_error_code_table($atts) {
    // Extract shortcode attributes
    $atts = shortcode_atts(
        array(
            'brand' => 'generic',
            'code'  => 'unknown',
        ),
        $atts,
        'error_code'
    );

    $brand = strtolower(sanitize_text_field($atts['brand']));
    $code = strtoupper(sanitize_text_field($atts['code']));

    // Sample Data Array (Expand this with your programmatic data)
    $error_database = array(
        'samsung' => array(
            '4C' => array('issue' => 'Water Supply Error', 'fix' => 'Check water supply valves, ensure hoses are not kinked, and clean the mesh filter.'),
            'OE' => array('issue' => 'Overflow Error', 'fix' => 'Inspect the water level sensor and drain pump for blockages.')
        ),
        'lg' => array(
            'UE' => array('issue' => 'Unbalanced Load', 'fix' => 'Redistribute the laundry evenly and ensure the machine is level on the floor.'),
            'LE' => array('issue' => 'Motor Locked Error', 'fix' => 'Reset the machine. If the issue persists, inspect the rotor or hall sensor.')
        )
    );

    // Check if the specific brand and code exist in the array
    if (isset($error_database[$brand][$code])) {
        $issue = $error_database[$brand][$code]['issue'];
        $fix = $error_database[$brand][$code]['fix'];

        // Construct the HTML Table Output
        $output = '<table style="width:100%; border-collapse: collapse; margin-bottom: 15px;" border="1">';
        $output .= '<thead><tr>';
        $output .= '<th style="padding: 8px; text-align: left; background-color: #f8f9fa;">Brand</th>';
        $output .= '<th style="padding: 8px; text-align: left; background-color: #f8f9fa;">Error Code</th>';
        $output .= '<th style="padding: 8px; text-align: left; background-color: #f8f9fa;">Issue</th>';
        $output .= '<th style="padding: 8px; text-align: left; background-color: #f8f9fa;">Resolution Steps</th>';
        $output .= '</tr></thead>';
        $output .= '<tbody><tr>';
        $output .= '<td style="padding: 8px;">' . ucfirst($brand) . '</td>';
        $output .= '<td style="padding: 8px;"><strong>' . $code . '</strong></td>';
        $output .= '<td style="padding: 8px;">' . $issue . '</td>';
        $output .= '<td style="padding: 8px;">' . $fix . '</td>';
        $output .= '</tr></tbody></table>';
        
        return $output;
    } else {
        return '<p><em>Error code ' . esc_html($code) . ' for brand ' . esc_html(ucfirst($brand)) . ' not found in the database.</em></p>';
    }
}
?>