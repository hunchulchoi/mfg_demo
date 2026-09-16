<?php
/**
 * Theme footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer class="bg-slate-900 border-t border-slate-800 py-12 text-slate-400 text-xs">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
			<div class="space-y-2">
				<div class="text-sm font-bold text-white">(주)한맥테크놀로지</div>
				<p class="text-[11px] text-slate-400">30년 철구조물 가공 신뢰와 고주파 유도 자석 보일러 기술</p>
				<p class="text-[11px] text-sky-400 font-semibold">현대엔지니어링 1차 협력사 | 화성시 뿌리기업</p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2">본사 및 제1공장</div>
				<p>경기도 화성시 남양읍 현대기아로 452번길 18</p>
				<p class="mt-1 tabular-nums">TEL: 031-0000-0000 | FAX: 031-0000-0000</p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2">제2공장 및 R&amp;D센터</div>
				<p>경기도 화성시 향남읍 발안공단로 82</p>
				<p class="mt-1">E-MAIL: contact@hanmactech.co.kr</p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2">인증 현황</div>
				<p>• ISO 9001:2015 품질인증</p>
				<p>• 기술특허 7건 공식 등록</p>
				<p>• 중소벤처기업부 벤처기업 인증</p>
			</div>
		</div>
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-slate-800 pt-6 flex flex-col sm:flex-row justify-between items-center text-[11px] text-slate-500">
			<div>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Hanmac Technology Co., Ltd. All Rights Reserved.</div>
			<div class="mt-2 sm:mt-0 space-x-4">
				<?php if ( get_privacy_policy_url() ) : ?>
				<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" class="hover:text-slate-300">개인정보처리방침</a>
				<?php endif; ?>
				<a href="#" class="hover:text-slate-300">이용약관</a>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
