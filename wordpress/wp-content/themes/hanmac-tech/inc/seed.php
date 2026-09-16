<?php
/**
 * Demo seed data — populates products & patents on theme activation.
 * All content is fictional demo data (가상의 데이터).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'hmt_seed_demo_content' );
function hmt_seed_demo_content() {
	hmt_seed_front_page();

	if ( ! wp_count_posts( 'hmt_product' )->publish ) {
		foreach ( hmt_demo_products() as $i => $p ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'hmt_product',
					'post_title'   => $p['title'],
					'post_content' => $p['content'],
					'post_status'  => 'publish',
					'menu_order'   => $i,
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}
			foreach ( $p['meta'] as $key => $value ) {
				update_post_meta( $post_id, 'hmt_' . $key, $value );
			}
		}
	}

	if ( ! wp_count_posts( 'hmt_patent' )->publish ) {
		foreach ( hmt_demo_patents() as $i => $p ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'hmt_patent',
					'post_title'   => $p['title'],
					'post_content' => $p['content'],
					'post_status'  => 'publish',
					'menu_order'   => $i,
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}
			update_post_meta( $post_id, 'hmt_reg_no', $p['reg_no'] );
			update_post_meta( $post_id, 'hmt_applied_models', $p['applied_models'] );
		}
	}
}

/**
 * Create a static front page so front-page.php renders the landing.
 */
function hmt_seed_front_page() {
	if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
		return;
	}
	$page_id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_title'  => '메인',
			'post_status' => 'publish',
		)
	);
	if ( ! is_wp_error( $page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}
}

function hmt_demo_products() {
	return array(
		array(
			'title'   => '산업용 하이브리드 자석 보일러',
			'content' => '도장 라인, 부품 세척, 식품 가공 등 105℃ 고온 온수를 연속 공급하는 무화염 산업용 열원 설비',
			'meta'    => array(
				'model'      => 'HMB-300I',
				'tagline'    => '도장 라인, 부품 세척, 식품 가공 등 105℃ 고온 온수를 연속 공급하는 무화염 산업용 열원 설비',
				'badge'      => '공장 공정·플랜트 표준',
				'badge_tone' => 'sky',
				'ribbon'     => 'Best Seller',
				'cta_label'  => '상세 견적 문의',
				'pdf_label'  => 'HMB-300I 제품 카탈로그 PDF 다운로드',
				'layout'     => 'flagship',
				'accent'     => 'sky',
				'spec_lines' => "정격 용량|300,000 kcal/h\n소비 전력|82 kW\n최고 출수온도|105 ℃\n인허가 규격|압력용기 면제",
			),
		),
		array(
			'title'   => '상업·스마트팜 자석 보일러',
			'content' => '면세 등유 대비 난방비 45% 절감, 시설하우스 및 상업시설 최적화',
			'meta'    => array(
				'model'      => 'HMB-100S',
				'tagline'    => '면세 등유 대비 난방비 45% 절감, 시설하우스 및 상업시설 최적화',
				'badge'      => '스마트팜 추천',
				'badge_tone' => 'emerald',
				'cta_label'  => '견적 요청하기',
				'pdf_label'  => 'HMB-100S 제품 카탈로그 PDF 다운로드',
				'layout'     => 'secondary',
				'accent'     => 'sky',
				'spec_lines' => "정격 용량|100,000 kcal/h\n소비 전력|28 kW (3상 380V)\n실증 효율|98.4%",
			),
		),
		array(
			'title'   => '초대용량 산업 열원',
			'content' => '500,000 kcal/h 초대용량 복합 모듈, 중앙집중식 병렬 연결 지원',
			'meta'    => array(
				'model'      => 'HMB-500X',
				'tagline'    => '500,000 kcal/h 초대용량 복합 모듈, 중앙집중식 병렬 연결 지원',
				'badge'      => '지역난방·대단지',
				'cta_label'  => '맞춤 사양 설계 문의',
				'pdf_label'  => 'HMB-500X 제품 사양서 PDF 다운로드',
				'layout'     => 'text',
				'accent'     => 'sky',
				'spec_lines' => "출수 온도|120 ℃ 고압\n특허 연동|10-2601934",
			),
		),
		array(
			'title'   => '산업용 고효율 BLDC 모터',
			'content' => '정밀 서보(750W)부터 산업 펌프·공조용(3.7kW), 전력 28% 절감',
			'meta'    => array(
				'model'      => 'HMD-750 / HMD-3700',
				'tagline'    => '정밀 서보(750W)부터 산업 펌프·공조용(3.7kW), 전력 28% 절감',
				'badge'      => 'IE4 초프리미엄',
				'cta_label'  => '견적 문의',
				'pdf_label'  => 'BLDC 모터 카탈로그 PDF 다운로드',
				'layout'     => 'card',
				'accent'     => 'teal',
				'spec_lines' => "보호 등급|IP67 방진방수\n소음 수준|52 dB 이하",
			),
		),
		array(
			'title'   => '대형 플랜트 철구조물 OEM',
			'content' => '30년 가공 노하우 파이프랙·모듈러 프레임, 월 500톤 CAPA',
			'meta'    => array(
				'model'      => 'HMO-STEEL',
				'tagline'    => '30년 가공 노하우 파이프랙·모듈러 프레임, 월 500톤 CAPA',
				'badge'      => '1차 협력사 품질',
				'cta_label'  => '도면 견적',
				'pdf_label'  => '철구조물 가공 사양서 PDF 다운로드',
				'layout'     => 'card',
				'accent'     => 'amber',
				'spec_lines' => "레이저 가공|20 kW 파이버\n품질 검사|100% NDT 합격",
			),
		),
	);
}

function hmt_demo_patents() {
	return array(
		array(
			'title'          => '고주파 전자기 유도 방식의 고효율 자석 보일러 열교환기',
			'content'        => '영구자석 배열과 유도 코일을 결합하여 무화염 급속 발열 실현',
			'reg_no'         => '10-2412891',
			'applied_models' => '적용 모델: HMB-100S, 300I',
		),
		array(
			'title'          => '자성체 회전 마찰열 증폭 메커니즘 및 열매체 순환 구조',
			'content'        => '열 손실률을 3% 이내로 제어하는 3중 진공 단열 마그네틱 챔버',
			'reg_no'         => '10-2384912',
			'applied_models' => '적용 모델: HMB-300I, 500X',
		),
		array(
			'title'          => '지능형 BLDC 모터 기반 마그네틱 보일러 무단 변속 제어 시스템',
			'content'        => '부하에 따라 모터 RPM을 실시간 최적화하여 소비전력 35% 절감',
			'reg_no'         => '10-2519302',
			'applied_models' => '적용 모델: HMD-750, 3700',
		),
		array(
			'title'          => '산업용 자석 보일러의 스케일 방지 및 슬러지 자동 배출 밸브',
			'content'        => '수질에 따른 스케일 생성을 원천 차단하여 반영구적 열효율 유지',
			'reg_no'         => '10-2294819',
			'applied_models' => '적용 모델: HMB 전 라인업',
		),
		array(
			'title'          => '대형 플랜트용 모듈러 철구조물 고강도 3축 접합 브래킷',
			'content'        => '30년 OEM 노하우 기반 내진 1등급 설계 및 조립 공기 40% 단축',
			'reg_no'         => '10-2184920',
			'applied_models' => '적용 분야: HMO-STEEL 플랜트',
		),
		array(
			'title'          => 'AI 센서 기반 다채널 온도 예측 및 원격 과열 방지 안전 시스템',
			'content'        => '온열 센서 16포인트 실시간 모니터링 및 이상 발생 시 0.05초 차단',
			'reg_no'         => '10-2601934',
			'applied_models' => '적용 모델: HMB-500X 대형 열원',
		),
		array(
			'title'          => '스마트팜 시설하우스용 하이브리드 지열-자석 복합 열원 제어기',
			'content'        => '외기 영하 20℃ 극한 환경에서도 일정한 공급 온수(85℃) 유지',
			'reg_no'         => '10-2648192',
			'applied_models' => '적용 분야: HMB-100S 스마트팜',
		),
	);
}
