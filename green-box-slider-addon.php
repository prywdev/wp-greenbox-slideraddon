<?php
/*
Plugin Name: Green Box Slider Addon
Description: Añade un slider/carrusel de banners al plugin Green Box.
Version: 1.2
Author: Tribeca Web Studio
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) exit;

class GreenBoxSliderAddon
{

    public function __construct()
    {
        add_shortcode('green_box_slider', array($this, 'render_slider'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    /**
     * Encola los assets necesarios para el slider (Swiper.js y CSS)
     */
    public function enqueue_assets()
    {
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), null, true);
        wp_enqueue_script('green-box-slider-addon', plugins_url('slider-addon.js', __FILE__), array('swiper-js', 'jquery'), null, true);
    }

    /**
     * Renderiza el slider de banners
     */
    public function render_slider($atts)
    {
        global $wpdb;
        $atts = shortcode_atts([
            'campaign_id' => '',
            'limit' => 10,
            'width' => '',
            'height' => '',
            'delay' => 10000
        ], $atts);

        $campaign_id = intval($atts['campaign_id']);
        $limit = intval($atts['limit']);
        $width = intval($atts['width']);   // 0 = sin límite de ancho
        $height = intval($atts['height']); // 0 = sin límite de alto
        $delay = intval($atts['delay']);

        if (!$campaign_id) return '<div>No campaign_id provided.</div>';

        $banners = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}lebox_banners WHERE campaign_id = %d AND status = 'active' AND deleted = '0' AND published + 86400 * lifetime >= UNIX_TIMESTAMP() ORDER BY RAND() LIMIT %d",
            $campaign_id,
            $limit
        ));
        if (!$banners) return '<div>No banners found.</div>';

        $slider_style = $width > 0 ? 'max-width: ' . $width . 'px;' : '';
        $slide_style = $height > 0 ? 'max-height: ' . $height . 'px; overflow: hidden;' : '';
        $img_style = $height > 0 ? 'max-height: ' . $height . 'px;' : '';

        ob_start();
?>
        <style>
            .green-box-slider-addon {
                max-width: 100%;
                width: 100%;
                height: auto !important;
            }

            .green-box-slider-addon .swiper-wrapper {
                height: auto !important;
            }

            .green-box-slider-addon .swiper-slide {
                display: flex;
                align-items: center;
                justify-content: center;
                height: auto !important;
            }

            .green-box-slider-addon img {
                width: 100%;
                height: auto;
                object-fit: contain;
                display: block;
                max-height: 100%;
            }
        </style>
        <div class="swiper green-box-slider-addon" data-delay="<?php echo esc_attr($delay); ?>"<?php if ($slider_style) echo ' style="' . esc_attr($slider_style) . '"'; ?>>
            <div class="swiper-wrapper">
                <?php foreach ($banners as $banner): ?>
                    <div class="swiper-slide"<?php if ($slide_style) echo ' style="' . esc_attr($slide_style) . '"'; ?>>
                        <?php
                        $source_options = json_decode($banner->source_options, true);
                        $ad_url = !empty($source_options['url']) ? esc_url($source_options['url']) : '#';
                        if ($banner->source == 'file' && !empty($source_options['file-filename'])) {
                            $img_url = content_url('uploads/green-box/' . $source_options['file-filename']);
                            echo '<a href="' . $ad_url . '" target="_blank" rel="noopener"><img src="' . esc_url($img_url) . '" alt="' . esc_attr($banner->title) . '"' . ($img_style ? ' style="' . esc_attr($img_style) . '"' : '') . '></a>';
                        } elseif ($banner->source == 'html' && !empty($source_options['html'])) {
                            echo '<a href="' . $ad_url . '" target="_blank" rel="noopener">' . $source_options['html'] . '</a>';
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
<?php
        return ob_get_clean();
    }
}

new GreenBoxSliderAddon();
