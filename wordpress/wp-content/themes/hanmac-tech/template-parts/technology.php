<?php
/**
 * Technology & patents section (#technology) — rendered from hmt_patent CPT.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$patents = new WP_Query(
	array(
		'post_type'      => 'hmt_patent',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
?>
<section id="technology" class="py-24 bg-slate-50 border-b border-slate-200">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="scroll-reveal-title flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
			<div>
				<p class="text-xs uppercase tracking-widest text-teal-600 font-mono font-bold"><?php echo hmt_t( 'tech_kicker' ); ?></p>
				<h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1"><?php echo hmt_t( 'tech_title', $patents->post_count ); ?></h2>
				<span class="title-accent-bar" style="background: linear-gradient(90deg, #0d9488, #059669);"></span>
			</div>
			<div class="text-xs text-slate-500 font-mono font-medium"><?php echo hmt_t( 'tech_side' ); ?></div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-sky-300 transition spring-btn">
				<div class="text-sky-600 font-mono text-xs font-bold mb-2">STEP 01</div>
				<div class="text-base font-bold text-slate-900 mb-2"><?php echo hmt_t( 'tech_s1_t' ); ?></div>
				<p class="text-xs text-slate-600 leading-relaxed">
					<?php echo hmt_t( 'tech_s1_p' ); ?>
				</p>
			</div>
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-teal-300 transition spring-btn">
				<div class="text-teal-600 font-mono text-xs font-bold mb-2">STEP 02</div>
				<div class="text-base font-bold text-slate-900 mb-2"><?php echo hmt_t( 'tech_s2_t' ); ?></div>
				<p class="text-xs text-slate-600 leading-relaxed">
					<?php echo hmt_t( 'tech_s2_p' ); ?>
				</p>
			</div>
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 transition spring-btn">
				<div class="text-emerald-600 font-mono text-xs font-bold mb-2">STEP 03</div>
				<div class="text-base font-bold text-slate-900 mb-2"><?php echo hmt_t( 'tech_s3_t' ); ?></div>
				<p class="text-xs text-slate-600 leading-relaxed">
					<?php echo hmt_t( 'tech_s3_p' ); ?>
				</p>
			</div>
		</div>

		<div class="bg-white rounded-xl border border-slate-200 shadow-tinted overflow-hidden">
			<div class="p-4 bg-slate-100 border-b border-slate-200 text-xs font-bold text-slate-700 flex justify-between items-center">
				<span><?php echo hmt_t( 'tech_list_h', $patents->post_count ); ?></span>
				<span class="text-sky-700 font-mono text-[11px] font-semibold"><?php echo hmt_t( 'tech_list_side' ); ?></span>
			</div>
			<div class="divide-y divide-slate-100 text-xs">
				<?php if ( $patents->have_posts() ) : ?>
					<?php
					while ( $patents->have_posts() ) :
						$patents->the_post();
						$reg_no = get_post_meta( get_the_ID(), 'hmt_reg_no', true );
						$models = get_post_meta( get_the_ID(), 'hmt_applied_models', true );
						?>
						<div class="p-4 flex flex-col sm:flex-row justify-between sm:items-center gap-2 hover:bg-sky-50/50 transition">
							<div>
								<?php if ( $reg_no ) : ?>
								<span class="font-mono text-sky-700 font-bold mr-2 tabular-nums">[<?php echo hmt_t( 'patent_prefix', esc_html( $reg_no ) ); ?>]</span>
								<?php endif; ?>
								<span class="font-semibold text-slate-900"><?php echo esc_html( hmt_t( get_the_title() ) ); ?></span>
							</div>
							<?php if ( $models ) : ?>
							<span class="text-slate-500 font-mono text-[11px]"><?php echo esc_html( hmt_t( str_replace( array('적용 모델','적용 분야'), array(hmt_t('적용 모델'),hmt_t('적용 분야')), $models ) ) ); ?></span>
							<?php endif; ?>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				<?php else : ?>
					<div class="p-4 text-slate-500"><?php echo hmt_t( 'no_patents' ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
