<?php
/**
 * Plugin Name: BAC Junior Angling – First Cast
 * Version: 14.28.0
 * Description: Add [bac_first_cast] to a page to play the junior fishing game.
 */
defined('ABSPATH') || exit;
add_shortcode('bac_first_cast', static function () {
 return '<iframe allow="fullscreen" allowfullscreen data-first-cast title="First Cast junior fishing game" src="'.esc_url(plugins_url('game.html?v=14.28.0', __FILE__)).'" loading="lazy" style="display:block;width:100%;max-width:880px;height:clamp(1190px,95vh,1320px);margin:auto;border:0;border-radius:20px"></iframe>';
});
