<?php
/**
 * Lead-gen quote form (#contact) — posts to admin-post.php → hmt_inquiry.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$inquiry_state = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : ''; // phpcs:ignore
?>
<section id="contact" class="py-24 bg-gradient-to-b from-white to-sky-50/50">
	<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="scroll-reveal-title text-center mb-12">
			<p class="text-xs uppercase tracking-widest text-sky-600 font-mono font-bold">Direct Inquiry</p>
			<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-1">B2B 맞춤 견적 및 설치 타당성 검토 요청</h2>
			<span class="title-accent-bar"></span>
			<p class="text-slate-600 text-sm mt-2">현장 환경과 요구 사양을 남겨주시면 담당 수석 엔지니어가 24시간 내 회신드립니다.</p>
		</div>

		<div class="bg-white p-8 sm:p-12 rounded-2xl border border-sky-200 shadow-tinted-lg">
			<?php if ( 'ok' === $inquiry_state ) : ?>
			<div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
				<i class="fa-solid fa-circle-check mr-1.5"></i> 견적 신청이 정상 접수되었습니다. 담당 엔지니어가 확인 후 회신드립니다.
			</div>
			<?php elseif ( 'ratelimit' === $inquiry_state ) : ?>
			<div class="mb-6 p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold">
				<i class="fa-solid fa-clock mr-1.5"></i> 요청이 너무 많습니다. 잠시 후 다시 시도해주세요.
			</div>
			<?php elseif ( 'error' === $inquiry_state ) : ?>
			<div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
				<i class="fa-solid fa-circle-exclamation mr-1.5"></i> 필수 항목을 확인해주세요. 접수에 실패했습니다.
			</div>
			<?php endif; ?>

			<form class="space-y-6" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="hmt_quote" />
				<?php wp_nonce_field( 'hmt_quote', 'hmt_quote_nonce' ); ?>

				<div>
					<label class="block text-xs font-bold text-slate-700 mb-2">1. 문의 제품군 선택 *</label>
					<div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
						<label class="flex items-center p-3 rounded-lg bg-slate-50 border border-slate-200 cursor-pointer hover:border-sky-500 transition text-xs font-medium text-slate-800 spring-btn">
							<input type="radio" id="pt_boiler" name="product_type" value="자석 보일러" checked class="text-sky-600 mr-2" />
							<span>자석 보일러</span>
						</label>
						<label class="flex items-center p-3 rounded-lg bg-slate-50 border border-slate-200 cursor-pointer hover:border-sky-500 transition text-xs font-medium text-slate-800 spring-btn">
							<input type="radio" id="pt_bldc" name="product_type" value="BLDC 모터" class="text-sky-600 mr-2" />
							<span>BLDC 모터</span>
						</label>
						<label class="flex items-center p-3 rounded-lg bg-slate-50 border border-slate-200 cursor-pointer hover:border-sky-500 transition text-xs font-medium text-slate-800 spring-btn">
							<input type="radio" id="pt_steel" name="product_type" value="철구조물 OEM" class="text-sky-600 mr-2" />
							<span>철구조물 OEM</span>
						</label>
						<label class="flex items-center p-3 rounded-lg bg-slate-50 border border-slate-200 cursor-pointer hover:border-sky-500 transition text-xs font-medium text-slate-800 spring-btn">
							<input type="radio" id="pt_other" name="product_type" value="기타/유지보수" class="text-sky-600 mr-2" />
							<span>기타/유지보수</span>
						</label>
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label for="installation_environment" class="block text-xs font-bold text-slate-700 mb-2">설치 환경 / 현장 용도</label>
						<select id="installation_environment" name="installation_environment" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">
							<option value="스마트팜 / 농업용 온실">스마트팜 / 농업용 온실</option>
							<option value="제조 공장 / 산업 플랜트">제조 공장 / 산업 플랜트</option>
							<option value="상업 시설 / 호텔 / 기숙사">상업 시설 / 호텔 / 기숙사</option>
							<option value="기타 특수 시설">기타 특수 시설</option>
						</select>
					</div>
					<div>
						<label for="target_capacity" class="block text-xs font-bold text-slate-700 mb-2">예상 요구 용량 (선택)</label>
						<input type="text" id="target_capacity" name="target_capacity" placeholder="예: 100,000 kcal/h or 3.7 kW" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" />
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
					<div>
						<label for="company_name" class="block text-xs font-bold text-slate-700 mb-2">회사명 / 단체명 *</label>
						<input type="text" id="company_name" name="company" required placeholder="(주)선진그린텍" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" />
					</div>
					<div>
						<label for="contact_person" class="block text-xs font-bold text-slate-700 mb-2">담당자 성함 / 직책 *</label>
						<input type="text" id="contact_person" name="contact_person" required placeholder="박도현 수석연구원" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" />
					</div>
					<div>
						<label for="contact_phone" class="block text-xs font-bold text-slate-700 mb-2">연락처 *</label>
						<input type="tel" id="contact_phone" name="phone" required placeholder="010-0000-0000" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 tabular-nums" />
					</div>
				</div>

				<div>
					<label for="inquiry_message" class="block text-xs font-bold text-slate-700 mb-2">요청 사항 및 기존 열원 현황</label>
					<textarea id="inquiry_message" name="message" rows="3" placeholder="기존 사용 보일러(등유/가스) 월 연료비나 배관 상태, 또는 요구 도면 사항을 적어주시면 정확한 절감 시뮬레이션이 가능합니다." class="w-full bg-white border border-slate-300 rounded-lg p-3 text-xs text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"></textarea>
				</div>

				<div>
					<label for="file_attachment" class="block text-xs font-bold text-slate-700 mb-2">도면 / 사양서 첨부 (선택, 최대 30MB)</label>
					<input type="file" id="file_attachment" name="file_attachment" class="hidden" accept=".dwg,.pdf,.zip,.png,.jpg" />
					<label for="file_attachment" class="block border-2 border-dashed border-slate-300 bg-slate-50 rounded-lg p-5 text-center hover:border-sky-500 hover:bg-sky-50/40 transition cursor-pointer text-xs text-slate-500 spring-btn">
						<i class="fa-solid fa-cloud-arrow-up text-2xl text-sky-600 mb-1.5"></i>
						<div id="file-upload-status">CAD(.dwg), PDF, ZIP 파일 지원 (클릭하여 파일 업로드)</div>
					</label>
				</div>

				<div class="flex items-center justify-between pt-2">
					<div class="text-[11px] text-slate-500">
						<i class="fa-solid fa-shield-halved text-sky-600 mr-1"></i> 고객 정보는 견적 산출 외 목적으로 사용되지 않습니다.
					</div>
					<button type="submit" class="px-8 py-3.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm shadow-md shadow-sky-600/20 spring-btn">
						견적 요청 접수하기 <i class="fa-solid fa-paper-plane ml-1.5"></i>
					</button>
				</div>
			</form>
		</div>
	</div>
</section>
