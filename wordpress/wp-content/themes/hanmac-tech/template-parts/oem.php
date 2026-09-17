<?php
/**
 * OEM section (#oem) — heavy steel structures with factory photo.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section id="oem" class="py-24 bg-slate-50 border-b border-slate-200">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-6 space-y-6">
				<div class="scroll-reveal-title space-y-3">
					<p class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-100 text-amber-900 border border-amber-200">
						<i class="fa-solid fa-shield-halved text-amber-700"></i> <?php echo hmt_t( 'oem_kicker' ); ?>
					</p>
					<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
						<?php echo hmt_t( 'oem_title_1' ); ?><br/>
						<span class="text-amber-700"><?php echo hmt_t( 'oem_title_2' ); ?></span>
					</h2>
					<span class="title-accent-bar" style="background: linear-gradient(90deg, #b45309, #f59e0b);"></span>
				</div>
				<p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
					<?php echo hmt_t( 'oem_desc' ); ?>
				</p>
				<div class="grid grid-cols-2 gap-4 pt-2 text-xs">
					<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
						<div class="text-amber-700 font-bold mb-1"><i class="fa-solid fa-check-double mr-1"></i> <?php echo hmt_t( 'oem_b1_t' ); ?></div>
						<p class="text-slate-600"><?php echo hmt_t( 'oem_b1_p' ); ?></p>
					</div>
					<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
						<div class="text-amber-700 font-bold mb-1"><i class="fa-solid fa-file-contract mr-1"></i> <?php echo hmt_t( 'oem_b2_t' ); ?></div>
						<p class="text-slate-600"><?php echo hmt_t( 'oem_b2_p' ); ?></p>
					</div>
				</div>
			</div>
			<div class="lg:col-span-6">
				<div class="bg-white rounded-2xl p-6 border border-amber-200 shadow-tinted space-y-4">
					<div class="relative rounded-xl overflow-hidden border border-slate-200 shadow-inner group">
						<img src="<?php echo esc_url( HMT_URI . '/assets/images/heavy_steel_oem.jpg' ); ?>" alt="<?php echo esc_attr( hmt_t( 'oem_img_alt' ) ); ?>" class="w-full h-56 object-cover object-center group-hover:scale-105 transition duration-500" />
						<div class="absolute bottom-2 left-3 right-3 px-3 py-1.5 rounded-lg bg-slate-900/80 backdrop-blur-sm text-xs text-white flex justify-between items-center">
							<span><?php echo hmt_t( 'oem_img_cap' ); ?></span>
							<span class="text-amber-300 font-mono font-bold tabular-nums">월 500Ton CAPA</span>
						</div>
					</div>
					<div class="space-y-2 text-xs">
						<div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 flex justify-between items-center">
							<span class="text-slate-800 font-semibold"><?php echo hmt_t( 'oem_eq1' ); ?></span>
							<span class="text-slate-500 font-mono tabular-nums"><?php echo hmt_t( 'oem_eq1_v' ); ?></span>
						</div>
						<div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 flex justify-between items-center">
							<span class="text-slate-800 font-semibold"><?php echo hmt_t( 'oem_eq2' ); ?></span>
							<span class="text-slate-500 font-mono tabular-nums"><?php echo hmt_t( 'oem_eq2_v' ); ?></span>
						</div>
						<div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 flex justify-between items-center">
							<span class="text-slate-800 font-semibold"><?php echo hmt_t( 'oem_eq3' ); ?></span>
							<span class="text-slate-500 font-mono"><?php echo hmt_t( 'oem_eq3_v' ); ?></span>
						</div>
					</div>
					<div class="pt-2 text-right">
						<a href="#contact" class="inline-flex items-center text-xs font-bold text-amber-700 hover:text-amber-800 spring-btn">
							<?php echo hmt_t( 'oem_link' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
