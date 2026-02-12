<?php
/**
 * Plugin Name: SNR Scores Visualizer
 * Plugin URI: https://signal-talk.com
 * Description: A visual comparison tool for Signal-to-Noise Ratio (SNR) scores for Editorial, Experts, GAI-4, and Poll Pulse identities.
 * Version: 1.0.0
 * Author: Signal-Talk
 * Author URI: https://signal-talk.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: snr-scores-visualizer
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SNR_SCORES_VERSION', '1.0.0');
define('SNR_SCORES_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SNR_SCORES_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Enqueue plugin styles and scripts
 */
function snr_scores_enqueue_assets() {
    wp_enqueue_style(
        'snr-scores-style',
        SNR_SCORES_PLUGIN_URL . 'assets/css/snr-scores.css',
        array(),
        SNR_SCORES_VERSION
    );
    
    wp_enqueue_script(
        'snr-scores-script',
        SNR_SCORES_PLUGIN_URL . 'assets/js/snr-scores.js',
        array('jquery'),
        SNR_SCORES_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'snr_scores_enqueue_assets');

/**
 * Shortcode to display SNR scores
 * 
 * Usage: [snr_scores editorial="8" experts="7" gai4="6" pollpulse="9"]
 * 
 * @param array $atts Shortcode attributes
 * @return string HTML output
 */
function snr_scores_shortcode($atts) {
    // Default attributes
    $atts = shortcode_atts(array(
        'editorial' => '0',
        'experts' => '',
        'gai4' => '0',
        'pollpulse' => '0',
        'title' => 'Signal-to-Noise Ratio Scores',
        'show_values' => 'yes'
    ), $atts);
    
    // Validate scores (must be between 1-10)
    $editorial = max(0, min(10, floatval($atts['editorial'])));
    $gai4 = max(0, min(10, floatval($atts['gai4'])));
    $pollpulse = max(0, min(10, floatval($atts['pollpulse'])));
    $experts = $atts['experts'] !== '' ? max(0, min(10, floatval($atts['experts']))) : null;
    
    // Build the scores array
    $scores = array(
        array('label' => 'Editorial', 'score' => $editorial, 'class' => 'editorial'),
        array('label' => 'GAI-4 (LLMs)', 'score' => $gai4, 'class' => 'gai4'),
        array('label' => 'Poll Pulse', 'score' => $pollpulse, 'class' => 'pollpulse')
    );
    
    // Add experts if provided
    if ($experts !== null) {
        array_splice($scores, 1, 0, array(array('label' => 'Experts', 'score' => $experts, 'class' => 'experts')));
    }
    
    // Start output buffering
    ob_start();
    ?>
    <div class="snr-scores-container">
        <?php if (!empty($atts['title'])) : ?>
            <h3 class="snr-scores-title"><?php echo esc_html($atts['title']); ?></h3>
        <?php endif; ?>
        
        <div class="snr-scores-wrapper">
            <?php foreach ($scores as $score_data) : ?>
                <div class="snr-score-item <?php echo esc_attr($score_data['class']); ?>">
                    <div class="snr-score-label">
                        <span class="snr-label-text"><?php echo esc_html($score_data['label']); ?></span>
                        <?php if ($atts['show_values'] === 'yes') : ?>
                            <span class="snr-score-value"><?php echo number_format($score_data['score'], 1); ?>/10</span>
                        <?php endif; ?>
                    </div>
                    <div class="snr-score-bar-container">
                        <div class="snr-score-bar" 
                             data-score="<?php echo esc_attr($score_data['score']); ?>"
                             style="width: <?php echo ($score_data['score'] * 10); ?>%;">
                            <div class="snr-score-bar-inner"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="snr-scores-legend">
            <span class="snr-legend-label">Score Range:</span>
            <span class="snr-legend-min">1 (Least)</span>
            <span class="snr-legend-max">10 (Maximum)</span>
        </div>
    </div>
    <?php
    
    return ob_get_clean();
}
add_shortcode('snr_scores', 'snr_scores_shortcode');

/**
 * Plugin activation hook
 */
function snr_scores_activate() {
    // Flush rewrite rules on activation
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'snr_scores_activate');

/**
 * Plugin deactivation hook
 */
function snr_scores_deactivate() {
    // Flush rewrite rules on deactivation
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'snr_scores_deactivate');
