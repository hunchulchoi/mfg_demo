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
				<p class="text-xs uppercase tracking-widest text-teal-600 font-mono font-bold">Patented Technology</p>
				<h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1"><?php echo esc_html( $patents->post_count ); ?>건의 등록 특허와 실증 기술</h2>
				<span class="title-accent-bar" style="background: linear-gradient(90deg, #0d9488, #059669);"></span>
			</div>
			<div class="text-xs text-slate-500 font-mono font-medium">화성시 지정 뿌리기업 | 기업부설연구소 제2019114282호</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-sky-300 transition spring-btn">
				<div class="text-sky-600 font-mono text-xs font-bold mb-2">STEP 01</div>
				<div class="text-base font-bold text-slate-900 mb-2">고주파 자기장 유도 형성</div>
				<p class="text-xs text-slate-600 leading-relaxed">
					특허 배열된 영구자석과 고주파 유도 코일이 강력한 전자기장을 발생시켜 자성 발열 챔버 내부로 손실 없이 전달합니다.
				</p>
			</div>
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-teal-300 transition spring-btn">
				<div class="text-teal-600 font-mono text-xs font-bold mb-2">STEP 02</div>
				<div class="text-base font-bold text-slate-900 mb-2">분자 마찰 기반 초고속 발열</div>
				<p class="text-xs text-slate-600 leading-relaxed">
					전자기 유도에 의한 분자 진동 마찰열로 순환 유체를 직접 가열하여, 연소 가스 배출 없는 100% 무화염 발열을 실현합니다.
				</p>
			</div>
			<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 transition spring-btn">
				<div class="text-emerald-600 font-mono text-xs font-bold mb-2">STEP 03</div>
				<div class="text-base font-bold text-slate-900 mb-2">BLDC 무단변속 &amp; 스마트 순환</div>
				<p class="text-xs text-slate-600 leading-relaxed">
					부하에 따라 실시간 회전수를 제어하는 BLDC 모터와 다채널 센서가 요구 수온을 정밀하게 유지하고 대기 전력을 차단합니다.
				</p>
			</div>
		</div>

		<div class="bg-white rounded-xl border border-slate-200 shadow-tinted overflow-hidden">
			<div class="p-4 bg-slate-100 border-b border-slate-200 text-xs font-bold text-slate-700 flex justify-between items-center">
				<span>특허청 공식 등록 특허 목록 (<?php echo esc_html( $patents->post_count ); ?>건 전체 등록 완료)</span>
				<span class="text-sky-700 font-mono text-[11px] font-semibold">특허청 정식 등록증 보유</span>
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
								<span class="font-mono text-sky-700 font-bold mr-2 tabular-nums">[특허 <?php echo esc_html( $reg_no ); ?>]</span>
								<?php endif; ?>
								<span class="font-semibold text-slate-900"><?php the_title(); ?></span>
							</div>
							<?php if ( $models ) : ?>
							<span class="text-slate-500 font-mono text-[11px]"><?php echo esc_html( $models ); ?></span>
							<?php endif; ?>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				<?php else : ?>
					<div class="p-4 text-slate-500">등록된 특허가 없습니다. 관리자 → 특허/인증 관리에서 추가하세요.</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
