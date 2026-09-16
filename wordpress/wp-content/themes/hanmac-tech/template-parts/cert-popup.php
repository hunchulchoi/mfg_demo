<?php
/**
 * NeT/NeP certification layer popup — shown once per session/day on front page.
 * Visibility is controlled client-side (localStorage hmt_cert_dismissed).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="cert-popup" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="cert-popup-title">
	<div id="cert-popup-backdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

	<div class="relative bg-white rounded-2xl shadow-tinted-lg border border-slate-200 max-w-lg w-full p-6 sm:p-8 max-h-[90vh] overflow-y-auto">
		<button id="cert_popup_close" type="button" aria-label="팝업 닫기" class="absolute top-4 right-4 w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition spring-btn">
			<i class="fa-solid fa-xmark text-lg"></i>
		</button>

		<div class="text-center mb-6">
			<p class="text-[11px] uppercase tracking-widest text-emerald-600 font-mono font-bold mb-1">
				<i class="fa-solid fa-certificate mr-1"></i> National Certification
			</p>
			<h2 id="cert-popup-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
				AI기반 하이브리드 자석보일러
			</h2>
			<p class="text-sm text-slate-600 mt-1">국가 공인 기술·제품 인증 동시 획득</p>
			<span class="title-accent-bar" style="width:56px;margin-left:auto;margin-right:auto;"></span>
		</div>

		<div class="grid grid-cols-2 gap-4 mb-6">
			<!-- NeT: 신기술인증 -->
			<div class="bg-slate-50 rounded-xl border border-teal-200 p-4 text-center spring-btn hover:border-teal-400 transition">
				<img src="<?php echo esc_url( HMT_URI . '/assets/images/net_cert_badge.png' ); ?>" alt="NeT 신기술인증 마크" class="w-20 h-20 mx-auto mb-3 object-contain" onerror="this.outerHTML='<div class=\'w-20 h-20 mx-auto mb-3 rounded-full bg-gradient-to-tr from-teal-500 to-emerald-500 flex items-center justify-center text-white text-2xl shadow-md\'><i class=\'fa-solid fa-award\'></i></div>'" />
				<div class="text-sm font-extrabold text-teal-700 font-mono">NeT</div>
				<div class="text-xs font-bold text-slate-800 mb-1">신기술인증</div>
				<div class="text-[11px] text-slate-500 font-mono">제 2026-1042호</div>
				<div class="text-[10px] text-slate-400 mt-1">고주파 전자기 유도 AI 제어 열원 기술</div>
			</div>
			<!-- NeP: 신제품인증 -->
			<div class="bg-slate-50 rounded-xl border border-amber-200 p-4 text-center spring-btn hover:border-amber-400 transition">
				<img src="<?php echo esc_url( HMT_URI . '/assets/images/nep_cert_badge.png' ); ?>" alt="NeP 신제품인증 마크" class="w-20 h-20 mx-auto mb-3 object-contain" onerror="this.outerHTML='<div class=\'w-20 h-20 mx-auto mb-3 rounded-full bg-gradient-to-tr from-amber-500 to-orange-500 flex items-center justify-center text-white text-2xl shadow-md\'><i class=\'fa-solid fa-medal\'></i></div>'" />
				<div class="text-sm font-extrabold text-amber-700 font-mono">NeP</div>
				<div class="text-xs font-bold text-slate-800 mb-1">신제품인증</div>
				<div class="text-[11px] text-slate-500 font-mono">제 2026-2087호</div>
				<div class="text-[10px] text-slate-400 mt-1">HMB 시리즈 하이브리드 자석 보일러</div>
			</div>
		</div>

		<p class="text-[11px] text-slate-400 text-center mb-5">
			※ 표시된 인증 번호는 데모용 가상 데이터입니다.
		</p>

		<div class="flex items-center justify-between border-t border-slate-100 pt-4">
			<label class="flex items-center text-xs text-slate-500 cursor-pointer select-none">
				<input type="checkbox" id="cert_popup_hide_today" class="mr-1.5 text-sky-600 rounded" />
				오늘 하루 보지 않기
			</label>
			<button id="cert_popup_close_btn" type="button" class="px-5 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold spring-btn shadow-md shadow-sky-600/20">
				닫기
			</button>
		</div>
	</div>
</div>
