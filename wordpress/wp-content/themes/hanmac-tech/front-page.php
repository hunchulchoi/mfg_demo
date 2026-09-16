<?php
/**
 * Front page — B2B landing composed of section template parts.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/pillars' );
	get_template_part( 'template-parts/technology' );
	get_template_part( 'template-parts/products' );
	get_template_part( 'template-parts/oem' );
	get_template_part( 'template-parts/contact' );
	get_template_part( 'template-parts/cert-popup' );
	?>
</main>
<?php
get_footer();
