<?php
/**
 * Hanmac Tech (Kadence Child) — theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HMT_VERSION', '1.0.0' );
define( 'HMT_DIR', get_stylesheet_directory() );
define( 'HMT_URI', get_stylesheet_directory_uri() );

require_once HMT_DIR . '/inc/helpers.php';
require_once HMT_DIR . '/inc/i18n.php';
require_once HMT_DIR . '/inc/cpt.php';
require_once HMT_DIR . '/inc/seed.php';
require_once HMT_DIR . '/inc/form-handler.php';

/**
 * Enqueue parent + child assets.
 */
add_action( 'wp_enqueue_scripts', 'hmt_enqueue_assets' );
function hmt_enqueue_assets() {
	// Kadence parent stylesheet.
	wp_enqueue_style(
		'kadence-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'kadence' )->get( 'Version' )
	);

	// Pretendard Variable + display/mono fonts.
	wp_enqueue_style(
		'hmt-pretendard',
		'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css',
		array(),
		'1.3.9'
	);
	wp_enqueue_style(
		'hmt-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'hmt-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);

	// Tailwind CDN (demo). For production, precompile utilities instead.
	wp_enqueue_script( 'hmt-tailwind', 'https://cdn.tailwindcss.com', array(), null, false );
	wp_add_inline_script( 'hmt-tailwind', hmt_tailwind_config() );

	// Theme CSS + interactions.
	wp_enqueue_style( 'hmt-theme', HMT_URI . '/assets/css/theme.css', array( 'kadence-parent' ), HMT_VERSION );
	wp_enqueue_script( 'hmt-main', HMT_URI . '/assets/js/main.js', array(), HMT_VERSION, true );
}

function hmt_tailwind_config() {
	return <<<'JS'
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Pretendard Variable"', 'Pretendard', '-apple-system', 'BlinkMacSystemFont', 'system-ui', 'Roboto', 'sans-serif'],
        display: ['"Plus Jakarta Sans"', '"Pretendard Variable"', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      colors: {
        brand: {
          50: '#f0f7ff', 100: '#e0effe', 500: '#0284c7', 600: '#0369a1',
          700: '#075985', 800: '#0c4a6e', 900: '#0c2d48',
        },
        energy: { 400: '#34d399', 500: '#10b981', 600: '#059669' },
      },
      boxShadow: {
        'tinted': '0 12px 32px -4px rgba(2, 132, 199, 0.08), 0 4px 12px -2px rgba(15, 23, 42, 0.04)',
        'tinted-lg': '0 20px 40px -8px rgba(2, 132, 199, 0.12), 0 8px 16px -4px rgba(15, 23, 42, 0.06)',
      },
    },
  },
};
JS;
}
