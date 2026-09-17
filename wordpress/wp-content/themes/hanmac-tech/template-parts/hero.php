<?php
/**
 * Hero section — clean energy headline + metrics + product status card.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="relative overflow-hidden pt-16 pb-24 border-b border-slate-200">
	<div class="absolute inset-0 -z-10">
		<img src="<?php echo esc_url( HMT_URI . '/assets/images/hero_factory_lab_bg.jpg' ); ?>" alt="<?php echo esc_attr( hmt_t( 'hero_img_alt' ) ); ?>" class="w-full h-full object-cover object-center opacity-[0.35] filter contrast-[1.05] saturate-[1.05]" />
		<div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-transparent"></div>
		<div class="absolute inset-0 bg-gradient-to-b from-white/35 via-transparent to-slate-50"></div>
	</div>

	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-7 space-y-6">
				<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800 border border-sky-200">
					<span class="w-2 h-2 rounded-full bg-sky-600 animate-pulse"></span> <?php echo hmt_t( 'hero_badge' ); ?>
				</div>
				<h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-tight">
					<?php echo hmt_t( 'hero_title_1' ); ?><br/>
					<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-600 to-teal-600"><?php echo hmt_t( 'hero_title_2' ); ?></span>
				</h1>
				<span class="title-accent-bar !w-20"></span>
				<p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-2xl font-normal">
					<?php echo hmt_t( 'hero_desc' ); ?>
				</p>

				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 max-w-xl">
					<div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-tinted hover:border-sky-300 transition spring-btn">
						<div class="text-2xl sm:text-3xl font-extrabold text-sky-600 font-mono tabular-nums">45%↓</div>
						<div class="text-xs text-slate-500 mt-1 font-medium"><?php echo hmt_t( 'hero_m1' ); ?></div>
					</div>
					<div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-tinted hover:border-sky-300 transition spring-btn">
						<div class="text-2xl sm:text-3xl font-extrabold text-teal-600 font-mono tabular-nums">98.4%</div>
						<div class="text-xs text-slate-500 mt-1 font-medium"><?php echo hmt_t( 'hero_m2' ); ?></div>
					</div>
					<div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-tinted hover:border-sky-300 transition spring-btn">
						<div class="text-2xl sm:text-3xl font-extrabold text-amber-600 font-mono tabular-nums"><?php echo hmt_t( 'hero_m3_num' ); ?></div>
						<div class="text-xs text-slate-500 mt-1 font-medium"><?php echo hmt_t( 'hero_m3' ); ?></div>
					</div>
				</div>

				<div class="flex flex-wrap gap-4 pt-4">
					<a href="#products" class="px-7 py-3.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm shadow-md shadow-sky-600/20 spring-btn flex items-center">
						<i class="fa-solid fa-list-check mr-2"></i> <?php echo hmt_t( 'hero_cta1' ); ?>
					</a>
					<a href="#contact" class="px-7 py-3.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm border border-slate-300 shadow-sm spring-btn flex items-center">
						<i class="fa-solid fa-calculator mr-2 text-sky-600"></i> <?php echo hmt_t( 'hero_cta2' ); ?>
					</a>
				</div>
			</div>

			<div class="lg:col-span-5">
				<div class="relative mx-auto max-w-md rounded-2xl bg-white p-6 border border-sky-200 shadow-tinted-lg">
					<div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4 text-xs">
						<span class="text-sky-600 font-mono font-bold flex items-center"><i class="fa-solid fa-circle text-[8px] text-emerald-500 mr-2 animate-ping"></i> SYSTEM STATUS: OPTIMAL</span>
						<span class="text-slate-400 font-mono font-semibold">HMB-100S HYBRID</span>
					</div>
					<div class="rounded-xl overflow-hidden mb-4 border border-slate-200 shadow-inner group">
						<img src="<?php echo esc_url( HMT_URI . '/assets/images/hybrid_boiler_hero.jpg' ); ?>" alt="<?php echo esc_attr( hmt_t( 'hero_card_alt' ) ); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500" />
					</div>
					<div class="space-y-2 text-xs">
						<div class="flex justify-between py-1.5 border-b border-slate-100 text-slate-600">
							<span><?php echo hmt_t( 'hero_spec1' ); ?></span>
							<span class="text-slate-900 font-bold font-mono tabular-nums">100,000 kcal/h</span>
						</div>
						<div class="flex justify-between py-1.5 border-b border-slate-100 text-slate-600">
							<span><?php echo hmt_t( 'hero_spec2' ); ?></span>
							<span class="text-teal-700 font-semibold"><?php echo hmt_t( 'hero_spec2_v' ); ?></span>
						</div>
						<div class="flex justify-between py-1.5 text-slate-600">
							<span><?php echo hmt_t( 'hero_spec3' ); ?></span>
							<span class="text-slate-900 font-medium"><?php echo hmt_t( 'hero_spec3_v' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
