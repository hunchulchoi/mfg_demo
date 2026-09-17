<?php
/**
 * Core pillars section (#company) — clean energy + heavy steel OEM.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section id="company" class="py-24 bg-white border-b border-slate-200">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="scroll-reveal-title text-center max-w-3xl mx-auto mb-16 space-y-3">
			<p class="text-xs uppercase tracking-widest text-sky-600 font-mono font-bold">Two Core Pillars</p>
			<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight"><?php echo hmt_t( 'pillars_title' ); ?></h2>
			<span class="title-accent-bar"></span>
			<p class="text-slate-600 text-sm sm:text-base leading-relaxed">
				<?php echo hmt_t( 'pillars_desc' ); ?>
			</p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
			<article class="bg-slate-50 rounded-2xl p-8 border border-sky-200 shadow-tinted hover:border-sky-400 hover:shadow-tinted-lg transition group spring-btn">
				<div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition shadow-sm">
					<i class="fa-solid fa-fire-burner"></i>
				</div>
				<div class="text-xs font-mono text-sky-600 font-bold uppercase mb-1">Clean Energy Solution</div>
				<h3 class="text-xl font-bold text-slate-900 mb-3"><?php echo hmt_t( 'pillar1_h3' ); ?></h3>
				<p class="text-slate-600 text-sm leading-relaxed mb-6">
					<?php echo hmt_t( 'pillar1_p' ); ?>
				</p>
				<ul class="space-y-2.5 text-xs text-slate-700 mb-6 font-medium">
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-sky-600 mr-2"></i> <?php echo hmt_t( 'pillar1_li1' ); ?></li>
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-sky-600 mr-2"></i> <?php echo hmt_t( 'pillar1_li2' ); ?></li>
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-sky-600 mr-2"></i> <?php echo hmt_t( 'pillar1_li3' ); ?></li>
				</ul>
				<a href="#products" class="text-sky-600 hover:text-sky-700 text-xs font-bold inline-flex items-center spring-btn">
					<?php echo hmt_t( 'pillar1_link' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
				</a>
			</article>

			<article class="bg-slate-50 rounded-2xl p-8 border border-amber-200 shadow-tinted hover:border-amber-400 hover:shadow-tinted-lg transition group spring-btn">
				<div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition shadow-sm">
					<i class="fa-solid fa-industry"></i>
				</div>
				<div class="text-xs font-mono text-amber-700 font-bold uppercase mb-1">Precision Manufacturing</div>
				<h3 class="text-xl font-bold text-slate-900 mb-3"><?php echo hmt_t( 'pillar2_h3' ); ?></h3>
				<p class="text-slate-600 text-sm leading-relaxed mb-6">
					<?php echo hmt_t( 'pillar2_p' ); ?>
				</p>
				<ul class="space-y-2.5 text-xs text-slate-700 mb-6 font-medium">
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-amber-600 mr-2"></i> <?php echo hmt_t( 'pillar2_li1' ); ?></li>
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-amber-600 mr-2"></i> <?php echo hmt_t( 'pillar2_li2' ); ?></li>
					<li class="flex items-center"><i class="fa-solid fa-check-circle text-amber-600 mr-2"></i> <?php echo hmt_t( 'pillar2_li3' ); ?></li>
				</ul>
				<a href="#oem" class="text-amber-700 hover:text-amber-800 text-xs font-bold inline-flex items-center spring-btn">
					<?php echo hmt_t( 'pillar2_link' ); ?> <i class="fa-solid fa-arrow-right ml-1.5"></i>
				</a>
			</article>
		</div>
	</div>
</section>
