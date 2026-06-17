<?php
/**
 * Plugin Name: Sweet Frontpage Predictor
 * Description: Custom front page layout for football predictions.
 * Version: 1.0
 * Author: Sweet
 */

if (!defined('ABSPATH')) exit;

class SweetFrontpagePredictor {

    public function __construct() {
        add_shortcode('sweet_frontpage', [$this, 'render_frontpage']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets() {
        wp_enqueue_style('sweet-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');
        wp_enqueue_script('sweet-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', ['jquery'], false, true);
    }

    public function render_frontpage() {
        ob_start();
        ?>
        <div class="sweet-container">
            <div class="sweet-header">
                <h1>Free Football Predictions</h1>
                <p class="sweet-date"><?php echo date('l, F j, Y'); ?></p>
                <div class="sweet-nav">
                    <button class="nav-btn">« Previous</button>
                    <button class="nav-btn">Next »</button>
                </div>
            </div>

            <div class="league">
                <h2>Spain: La Liga</h2>

                <?php echo $this->match_card("18:00", "Celta Vigo", "Levante", "1.36", "Over 1.5", "74"); ?>
                <?php echo $this->match_card("20:30", "Osasuna", "Atletico Madrid", "1.36", "Over 1.5", "74"); ?>

            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    private function match_card($time, $home, $away, $odds, $tip, $prob) {
        return "
        <div class='match-card'>
            <div class='match-time'>{$time}</div>
            <div class='teams'>
                <span class='team'>{$home}</span>
                <span class='vs'> - : - </span>
                <span class='team'>{$away}</span>
            </div>
            <div class='stats'>
                <div class='stat'>
                    <span>Odds</span>
                    <strong>{$odds}</strong>
                </div>
                <div class='stat'>
                    <span>Tips</span>
                    <strong>{$tip}</strong>
                </div>
                <div class='stat'>
                    <span>Prob.</span>
                    <strong>{$prob}</strong>
                </div>
            </div>
        </div>";
    }
}

new SweetFrontpagePredictor();
