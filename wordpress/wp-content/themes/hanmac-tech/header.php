<?php
/**
 * Theme header: demo banner, trust marquee, sticky GNB.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/favicon.svg' ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white' ); ?>>
<?php wp_body_open(); ?>

	<!-- Demo Notice Banner -->
	<aside aria-label="데모 안내" class="bg-amber-50 border-b border-amber-200 px-4 py-2.5 text-center text-xs text-amber-900">
		<div class="max-w-7xl mx-auto flex items-center justify-center gap-2 flex-wrap font-medium">
			<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200/80 text-amber-950 border border-amber-300">
				<i class="fa-solid fa-triangle-exclamation mr-1 text-amber-700"></i> DEMO PREVIEW
			</span>
			<span><?php echo hmt_t( 'demo_banner' ); ?></span>
		</div>
	</aside>

	<!-- Top Trust Marquee Bar -->
	<div class="bg-slate-100 border-b border-slate-200 overflow-hidden text-xs py-2.5">
		<div class="max-w-7xl mx-auto px-4 flex items-center">
			<div class="font-bold text-slate-700 whitespace-nowrap mr-6 flex items-center text-[11px] uppercase tracking-wider font-mono shrink-0">
				<span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span> CERTIFIED PARTNER
			</div>
			<div class="overflow-hidden relative w-full mask-linear">
				<div class="animate-marquee flex items-center space-x-12 text-slate-600 text-xs font-medium">
					<?php for ( $hmt_loop = 0; $hmt_loop < 2; $hmt_loop++ ) : ?>
					<div <?php echo $hmt_loop ? 'aria-hidden="true"' : ''; ?> class="flex items-center space-x-12 shrink-0">
						<span class="flex items-center text-amber-800 font-bold whitespace-nowrap"><i class="fa-solid fa-award mr-2 text-amber-600"></i><?php echo hmt_t( 'marquee_hec' ); ?></span>
						<span class="flex items-center text-sky-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-certificate mr-2 text-sky-600"></i><?php echo hmt_t( 'marquee_root' ); ?></span>
						<span class="flex items-center text-emerald-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-microscope mr-2 text-emerald-600"></i><?php echo hmt_t( 'marquee_lab' ); ?></span>
						<span class="flex items-center text-slate-700 font-semibold whitespace-nowrap"><i class="fa-solid fa-shield-halved mr-2 text-slate-500"></i><?php echo hmt_t( 'marquee_iso' ); ?></span>
						<span class="flex items-center text-indigo-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-lightbulb mr-2 text-indigo-600"></i><?php echo hmt_t( 'marquee_patents' ); ?></span>
					</div>
					<?php endfor; ?>
				</div>
			</div>
			<div class="hidden lg:flex items-center space-x-3 text-slate-600 text-xs shrink-0 ml-6 pl-6 border-l border-slate-200">
				<span class="font-medium text-slate-700 tabular-nums"><i class="fa-solid fa-phone mr-1 text-slate-400"></i> 031-0000-0000</span>
				<span class="text-slate-300">|</span>
				<a href="#contact" class="text-sky-600 hover:text-sky-700 font-semibold transition"><?php echo hmt_t( 'online_quote' ); ?> <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
			</div>
		</div>
	</div>

	<!-- Main GNB (Header) -->
	<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center space-x-3 group">
				<div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-600 to-teal-500 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-sky-600/20 group-hover:scale-105 spring-btn">
					<i class="fa-solid fa-bolt-lightning"></i>
				</div>
				<div>
					<div class="text-lg font-black tracking-tight text-slate-900 flex items-center gap-2">
						한맥테크놀로지 <span class="text-[10px] font-semibold tracking-widest px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200 font-mono">EST. 1994</span>
					</div>
					<div class="text-[11px] text-slate-500 tracking-wider uppercase font-mono">HANMAC TECH CO., LTD.</div>
				</div>
			</a>

			<nav class="hidden lg:flex items-center space-x-8 text-sm font-semibold text-slate-600" aria-label="주 메뉴">
				<a href="#company" class="hover:text-sky-600 transition spring-btn"><?php echo hmt_t( 'nav_company' ); ?></a>
				<a href="#technology" class="hover:text-sky-600 transition spring-btn"><?php echo hmt_t( 'nav_technology' ); ?></a>
				<a href="#products" class="hover:text-sky-600 transition spring-btn"><?php echo hmt_t( 'nav_products' ); ?></a>
				<a href="#oem" class="hover:text-sky-600 transition spring-btn"><?php echo hmt_t( 'nav_oem' ); ?></a>
			</nav>

			<div class="flex items-center space-x-3">
				<nav class="hidden md:flex items-center space-x-1.5 text-[11px] font-bold font-mono text-slate-500" aria-label="언어 선택">
					<?php
					$hmt_lang_labels = array( 'ko' => '🇰🇷 KO', 'en' => '🇺🇸 EN', 'zh' => '🇨🇳 中文', 'ja' => '🇯🇵 日本語' );
					foreach ( $hmt_lang_labels as $hmt_code => $hmt_label ) :
						$hmt_active = ( hmt_lang() === $hmt_code );
						?>
						<a href="<?php echo hmt_lang_url( $hmt_code ); ?>" class="px-1.5 py-1 rounded transition <?php echo $hmt_active ? 'text-sky-700 bg-sky-50 border border-sky-200' : 'hover:text-sky-600'; ?>" <?php echo $hmt_active ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $hmt_label ); ?></a>
					<?php endforeach; ?>
				</nav>
				<a href="#contact" class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-sm font-bold shadow-md shadow-sky-600/20 spring-btn">
					<i class="fa-solid fa-file-signature mr-1.5"></i> <?php echo hmt_t( 'nav_quote' ); ?>
				</a>
				<button id="mobile-menu-btn" type="button" aria-label="메뉴 열기" aria-expanded="false" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition spring-btn">
					<i class="fa-solid fa-bars text-xl"></i>
				</button>
			</div>
		</div>
		<!-- Mobile Navigation Drawer -->
		<div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
			<a href="#company" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600"><?php echo hmt_t( 'nav_company' ); ?></a>
			<a href="#technology" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600"><?php echo hmt_t( 'nav_technology' ); ?></a>
			<a href="#products" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600"><?php echo hmt_t( 'nav_products' ); ?></a>
			<a href="#oem" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600"><?php echo hmt_t( 'nav_oem' ); ?></a>
			<a href="#contact" class="block px-3 py-2.5 text-center rounded-lg bg-sky-600 text-white font-bold text-sm shadow-sm"><?php echo hmt_t( 'nav_quote' ); ?></a>
			<div class="flex justify-center space-x-2 pt-2 border-t border-slate-100 text-xs font-bold font-mono">
				<?php
				foreach ( $hmt_lang_labels as $hmt_code => $hmt_label ) :
					$hmt_active = ( hmt_lang() === $hmt_code );
					?>
					<a href="<?php echo hmt_lang_url( $hmt_code ); ?>" class="px-2.5 py-1.5 rounded <?php echo $hmt_active ? 'text-sky-700 bg-sky-50 border border-sky-200' : 'text-slate-500 hover:text-sky-600'; ?>"><?php echo esc_html( $hmt_label ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</header>
