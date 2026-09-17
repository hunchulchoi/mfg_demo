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
			<span>본 화면은 웹사이트 구조 및 UX 검토를 위한 <strong>데모용 페이지</strong>입니다. 표시된 기업명, 제품 스펙, 특허 번호, 납품 실적은 실제 데이터가 아닌 <strong>가상의 데이터</strong>입니다.</span>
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
						<span class="flex items-center text-amber-800 font-bold whitespace-nowrap"><i class="fa-solid fa-award mr-2 text-amber-600"></i> 현대엔지니어링 1차 협력사 (HEC-V-94021)</span>
						<span class="flex items-center text-sky-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-certificate mr-2 text-sky-600"></i> 화성시 지정 뿌리기업</span>
						<span class="flex items-center text-emerald-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-microscope mr-2 text-emerald-600"></i> 기업부설연구소 보유 (제2019114282호)</span>
						<span class="flex items-center text-slate-700 font-semibold whitespace-nowrap"><i class="fa-solid fa-shield-halved mr-2 text-slate-500"></i> ISO 9001:2015 품질인증</span>
						<span class="flex items-center text-indigo-800 font-semibold whitespace-nowrap"><i class="fa-solid fa-lightbulb mr-2 text-indigo-600"></i> 기술특허 7건 공식 등록</span>
					</div>
					<?php endfor; ?>
				</div>
			</div>
			<div class="hidden lg:flex items-center space-x-3 text-slate-600 text-xs shrink-0 ml-6 pl-6 border-l border-slate-200">
				<span class="font-medium text-slate-700 tabular-nums"><i class="fa-solid fa-phone mr-1 text-slate-400"></i> 031-0000-0000</span>
				<span class="text-slate-300">|</span>
				<a href="#contact" class="text-sky-600 hover:text-sky-700 font-semibold transition">온라인 견적 <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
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
				<a href="#company" class="hover:text-sky-600 transition spring-btn">회사소개</a>
				<a href="#technology" class="hover:text-sky-600 transition spring-btn">보유기술·특허</a>
				<a href="#products" class="hover:text-sky-600 transition spring-btn">제품 카탈로그</a>
				<a href="#oem" class="hover:text-sky-600 transition spring-btn">철구조물 OEM</a>
			</nav>

			<div class="flex items-center space-x-3">
				<a href="#contact" class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-sm font-bold shadow-md shadow-sky-600/20 spring-btn">
					<i class="fa-solid fa-file-signature mr-1.5"></i> 견적 / 도면 문의
				</a>
				<button id="mobile-menu-btn" type="button" aria-label="메뉴 열기" aria-expanded="false" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition spring-btn">
					<i class="fa-solid fa-bars text-xl"></i>
				</button>
			</div>
		</div>
		<!-- Mobile Navigation Drawer -->
		<div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2">
			<a href="#company" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600">회사소개</a>
			<a href="#technology" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600">보유기술·특허</a>
			<a href="#products" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600">제품 카탈로그</a>
			<a href="#oem" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-sky-600">철구조물 OEM</a>
			<a href="#contact" class="block px-3 py-2.5 text-center rounded-lg bg-sky-600 text-white font-bold text-sm shadow-sm">견적 / 도면 문의</a>
		</div>
	</header>
