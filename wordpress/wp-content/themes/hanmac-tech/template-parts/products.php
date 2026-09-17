<?php
/**
 * Product catalog section (#products) — Bento grid rendered from hmt_product CPT.
 * Helpers: hmt_spec_pairs / hmt_product_image / hmt_accent_classes / hmt_badge_tone_classes (inc/helpers.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$products = new WP_Query(
	array(
		'post_type'      => 'hmt_product',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
?>
<section id="products" class="py-24 bg-white border-b border-slate-200">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="scroll-reveal-title text-center max-w-2xl mx-auto mb-16">
			<p class="text-xs uppercase tracking-widest text-sky-600 font-mono font-bold"><?php echo hmt_t( 'prod_kicker' ); ?></p>
			<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-1"><?php echo hmt_t( 'prod_title' ); ?></h2>
			<span class="title-accent-bar"></span>
			<p class="text-slate-600 text-sm mt-2"><?php echo hmt_t( 'prod_desc' ); ?></p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
			<?php
			if ( $products->have_posts() ) :
				while ( $products->have_posts() ) :
					$products->the_post();
					$pid        = get_the_ID();
					$model      = get_post_meta( $pid, 'hmt_model', true );
					$layout     = get_post_meta( $pid, 'hmt_layout', true ) ?: 'card';
					$accent     = get_post_meta( $pid, 'hmt_accent', true ) ?: 'sky';
					$a          = hmt_accent_classes( $accent );
					$badge      = hmt_t( get_post_meta( $pid, 'hmt_badge', true ) );
					$badge_tone = hmt_badge_tone_classes( get_post_meta( $pid, 'hmt_badge_tone', true ) ?: $accent );
					$ribbon     = hmt_t( get_post_meta( $pid, 'hmt_ribbon', true ) );
					$cta        = hmt_t( get_post_meta( $pid, 'hmt_cta_label', true ) ) ?: hmt_t( 'cta_default' );
					$pdf_label  = get_post_meta( $pid, 'hmt_pdf_label', true ) ?: hmt_t( 'pdf_default', get_the_title() );
					$pdf_url    = get_post_meta( $pid, 'hmt_pdf_url', true );
					$specs      = hmt_spec_pairs( get_post_meta( $pid, 'hmt_spec_lines', true ) );
					$img        = hmt_product_image( $pid, $accent );

					if ( 'flagship' === $layout ) :
						?>
						<div class="lg:col-span-7 bg-white rounded-2xl overflow-hidden border border-sky-300 shadow-tinted-lg flex flex-col justify-between relative group spring-btn">
							<div class="h-64 sm:h-72 w-full overflow-hidden relative border-b border-slate-100">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( hmt_t( 'prod_alt', $model, hmt_t( get_the_title() ) ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
								<span class="absolute top-4 left-4 px-3 py-1.5 rounded-lg bg-white/95 backdrop-blur-sm text-sky-800 font-mono text-xs font-bold border border-sky-200 shadow-sm">FLAGSHIP: <?php echo esc_html( $model ); ?></span>
								<?php if ( $ribbon ) : ?>
								<div class="absolute top-0 right-0 bg-sky-600 text-white font-bold text-xs uppercase tracking-wider px-4 py-1.5 rounded-bl-xl shadow-sm z-10"><?php echo esc_html( $ribbon ); ?></div>
								<?php endif; ?>
							</div>
							<div class="p-6 sm:p-8">
								<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
									<h3 class="text-2xl font-bold text-slate-900"><?php echo esc_html( hmt_t( get_the_title() ) ); ?></h3>
									<?php if ( $badge ) : ?>
									<span class="text-xs <?php echo esc_attr( $badge_tone ); ?> border px-2.5 py-1 rounded-full font-semibold"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
								</div>
								<p class="text-sm text-slate-600 mb-6"><?php echo esc_html( hmt_t( get_post_meta( $pid, 'hmt_tagline', true ) ) ); ?></p>
								<?php if ( $specs ) : ?>
								<div class="grid grid-cols-2 sm:grid-cols-<?php echo min( 4, count( $specs ) ); ?> gap-3 text-xs text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-200 mb-6 font-mono">
									<?php foreach ( $specs as $s ) : ?>
									<div>
										<span class="text-slate-400 block text-[11px]"><?php echo esc_html( hmt_t( $s[0] ) ); ?></span>
										<span class="text-slate-900 font-bold text-sm tabular-nums"><?php echo esc_html( hmt_t( $s[1] ) ); ?></span>
									</div>
									<?php endforeach; ?>
								</div>
								<?php endif; ?>
								<div class="flex items-center gap-3">
									<a href="#contact" class="flex-1 py-3 text-center rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm shadow-md shadow-sky-600/20 spring-btn"><?php echo esc_html( $cta ); ?></a>
									<?php if ( $pdf_url ) : ?>
									<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $pdf_label ); ?>" class="px-5 py-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold border border-slate-200 spring-btn" title="<?php echo esc_attr( hmt_t( 'pdf_title_attr' ) ); ?>">
										<i class="fa-solid fa-download mr-1.5"></i> <?php echo hmt_t( 'pdf_catalog' ); ?>
									</a>
									<?php else : ?>
									<button type="button" aria-label="<?php echo esc_attr( $pdf_label ); ?>" onclick="alert('<?php echo esc_js( hmt_t( 'pdf_pending' ) ); ?>')" class="px-5 py-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold border border-slate-200 spring-btn" title="<?php echo esc_attr( hmt_t( 'pdf_title_attr' ) ); ?>">
										<i class="fa-solid fa-download mr-1.5"></i> <?php echo hmt_t( 'pdf_catalog' ); ?>
									</button>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<?php
					elseif ( 'secondary' === $layout ) :
						?>
						<div class="lg:col-span-5 bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-tinted flex flex-col justify-between group spring-btn">
							<div class="h-48 w-full overflow-hidden relative border-b border-slate-100">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( hmt_t( 'prod_alt', $model, hmt_t( get_the_title() ) ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
								<span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-white/95 backdrop-blur-sm text-sky-800 font-mono text-xs font-bold border border-sky-200 shadow-sm"><?php echo esc_html( $model ); ?></span>
								<?php if ( $badge ) : ?>
								<span class="absolute top-3 right-3 text-[11px] <?php echo esc_attr( $badge_tone ); ?> backdrop-blur-sm px-2.5 py-0.5 rounded-full font-bold border shadow-sm"><?php echo esc_html( $badge ); ?></span>
								<?php endif; ?>
							</div>
							<div class="p-6">
								<h3 class="text-xl font-bold text-slate-900 mb-1"><?php echo esc_html( hmt_t( get_the_title() ) ); ?></h3>
								<p class="text-xs text-slate-500 mb-4"><?php echo esc_html( hmt_t( get_post_meta( $pid, 'hmt_tagline', true ) ) ); ?></p>
								<?php if ( $specs ) : ?>
								<div class="space-y-2 text-xs text-slate-700 bg-slate-50 p-3.5 rounded-xl border border-slate-200 mb-4 font-mono">
									<?php foreach ( $specs as $s ) : ?>
									<div class="flex justify-between">
										<span class="text-slate-500"><?php echo esc_html( hmt_t( $s[0] ) ); ?></span>
										<span class="text-slate-900 font-bold tabular-nums"><?php echo esc_html( hmt_t( $s[1] ) ); ?></span>
									</div>
									<?php endforeach; ?>
								</div>
								<?php endif; ?>
								<div class="flex gap-2">
									<a href="#contact" class="flex-1 py-2 text-center rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 font-bold text-xs border border-sky-200 spring-btn"><?php echo esc_html( $cta ); ?></a>
									<?php if ( $pdf_url ) : ?>
									<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $pdf_label ); ?>" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn" title="<?php echo esc_attr( $model ); ?> PDF"><i class="fa-solid fa-download"></i></a>
									<?php else : ?>
									<button type="button" aria-label="<?php echo esc_attr( $pdf_label ); ?>" onclick="alert('<?php echo esc_js( hmt_t( 'pdf_pending' ) ); ?>')" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn" title="<?php echo esc_attr( $model ); ?> PDF"><i class="fa-solid fa-download"></i></button>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<?php
					elseif ( 'text' === $layout ) :
						?>
						<div class="lg:col-span-4 bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-tinted flex flex-col justify-between group spring-btn">
							<div class="p-6">
								<div class="flex justify-between items-center mb-3">
									<span class="px-2.5 py-1 rounded bg-slate-100 text-slate-800 font-mono text-xs font-bold border border-slate-200"><?php echo esc_html( $model ); ?></span>
									<?php if ( $badge ) : ?>
									<span class="text-[11px] <?php echo esc_attr( $a['btn_text'] ); ?> font-bold"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
								</div>
								<h3 class="text-lg font-bold text-slate-900 mb-1"><?php echo esc_html( hmt_t( get_the_title() ) ); ?></h3>
								<p class="text-xs text-slate-500 mb-4"><?php echo esc_html( hmt_t( get_post_meta( $pid, 'hmt_tagline', true ) ) ); ?></p>
								<?php if ( $specs ) : ?>
								<div class="space-y-1.5 text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-200 mb-4 font-mono">
									<?php foreach ( $specs as $s ) : ?>
									<div class="flex justify-between">
										<span class="text-slate-500"><?php echo esc_html( hmt_t( $s[0] ) ); ?></span>
										<span class="text-slate-900 font-bold tabular-nums"><?php echo esc_html( hmt_t( $s[1] ) ); ?></span>
									</div>
									<?php endforeach; ?>
								</div>
								<?php endif; ?>
								<div class="flex gap-2">
									<a href="#contact" class="flex-1 py-2 text-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs border border-slate-200 spring-btn"><?php echo esc_html( $cta ); ?></a>
									<?php if ( $pdf_url ) : ?>
									<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $pdf_label ); ?>" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn"><i class="fa-solid fa-download"></i></a>
									<?php else : ?>
									<button type="button" aria-label="<?php echo esc_attr( $pdf_label ); ?>" onclick="alert('<?php echo esc_js( hmt_t( 'pdf_pending' ) ); ?>')" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn"><i class="fa-solid fa-download"></i></button>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<?php
					else :
						?>
						<div class="lg:col-span-4 bg-white rounded-2xl overflow-hidden border <?php echo esc_attr( $a['border'] ); ?> shadow-tinted flex flex-col justify-between group spring-btn">
							<div class="h-44 w-full overflow-hidden relative border-b border-slate-100">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( hmt_t( 'prod_alt', $model, hmt_t( get_the_title() ) ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
								<span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-white/95 backdrop-blur-sm <?php echo esc_attr( $a['text'] ); ?> font-mono text-xs font-bold border <?php echo esc_attr( $a['chip_border'] ); ?> shadow-sm"><?php echo esc_html( $model ); ?></span>
								<?php if ( $badge ) : ?>
								<span class="absolute top-3 right-3 text-[11px] <?php echo esc_attr( $badge_tone ); ?> backdrop-blur-sm px-2 py-0.5 rounded font-bold border shadow-sm"><?php echo esc_html( $badge ); ?></span>
								<?php endif; ?>
							</div>
							<div class="p-6">
								<h3 class="text-lg font-bold text-slate-900 mb-1"><?php echo esc_html( hmt_t( get_the_title() ) ); ?></h3>
								<p class="text-xs text-slate-500 mb-4"><?php echo esc_html( hmt_t( get_post_meta( $pid, 'hmt_tagline', true ) ) ); ?></p>
								<?php if ( $specs ) : ?>
								<div class="space-y-1.5 text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-200 mb-4 font-mono">
									<?php foreach ( $specs as $s ) : ?>
									<div class="flex justify-between">
										<span class="text-slate-500"><?php echo esc_html( hmt_t( $s[0] ) ); ?></span>
										<span class="text-slate-900 font-bold tabular-nums"><?php echo esc_html( hmt_t( $s[1] ) ); ?></span>
									</div>
									<?php endforeach; ?>
								</div>
								<?php endif; ?>
								<div class="flex gap-2">
									<a href="#contact" class="flex-1 py-2 text-center rounded-lg <?php echo esc_attr( $a['btn_bg'] . ' ' . $a['btn_hover'] . ' ' . $a['btn_text'] ); ?> font-bold text-xs border <?php echo esc_attr( $a['btn_border'] ); ?> spring-btn"><?php echo esc_html( $cta ); ?></a>
									<?php if ( $pdf_url ) : ?>
									<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $pdf_label ); ?>" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn"><i class="fa-solid fa-download"></i></a>
									<?php else : ?>
									<button type="button" aria-label="<?php echo esc_attr( $pdf_label ); ?>" onclick="alert('<?php echo esc_js( hmt_t( 'pdf_pending' ) ); ?>')" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs border border-slate-200 spring-btn"><i class="fa-solid fa-download"></i></button>
									<?php endif; ?>
								</div>
							</div>
						</div>
						<?php
					endif;
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="lg:col-span-12 text-center text-slate-500 py-12"><?php echo hmt_t( 'no_products' ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
