<?php
/**
 * Custom Post Types + native meta boxes (ACF-free admin editing).
 *
 * hmt_product : 제품 카탈로그 (모델명/스펙/배지/레이아웃)
 * hmt_patent  : 특허 및 인증 (등록번호/적용모델)
 * hmt_inquiry : 견적 문의 접수 (프론트 폼 → 관리자 열람)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'hmt_register_post_types' );
function hmt_register_post_types() {
	register_post_type(
		'hmt_product',
		array(
			'labels'       => array(
				'name'          => '제품 관리',
				'singular_name' => '제품',
				'add_new_item'  => '새 제품 추가',
				'edit_item'     => '제품 수정',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-products',
			'menu_position' => 25,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'hmt_patent',
		array(
			'labels'       => array(
				'name'          => '특허/인증 관리',
				'singular_name' => '특허',
				'add_new_item'  => '새 특허 추가',
				'edit_item'     => '특허 수정',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-awards',
			'menu_position' => 26,
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);

	register_post_type(
		'hmt_inquiry',
		array(
			'labels'       => array(
				'name'          => '견적 문의',
				'singular_name' => '견적 문의',
				'edit_item'     => '문의 상세',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_icon'     => 'dashicons-email-alt',
			'menu_position' => 27,
			'supports'      => array( 'title' ),
			'capabilities'  => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'  => true,
		)
	);

	// Product meta.
	foreach ( array( 'model', 'tagline', 'badge', 'badge_tone', 'ribbon', 'cta_label', 'pdf_label', 'pdf_url', 'layout', 'accent', 'spec_lines' ) as $key ) {
		register_post_meta( 'hmt_product', 'hmt_' . $key, array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'sanitize_textarea_field', 'show_in_rest' => false ) );
	}
	// Patent meta.
	foreach ( array( 'reg_no', 'applied_models' ) as $key ) {
		register_post_meta( 'hmt_patent', 'hmt_' . $key, array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'sanitize_text_field', 'show_in_rest' => false ) );
	}
	// Inquiry meta.
	foreach ( array( 'product_type', 'environment', 'capacity', 'company', 'contact_person', 'phone', 'message', 'file' ) as $key ) {
		register_post_meta( 'hmt_inquiry', 'hmt_' . $key, array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'sanitize_textarea_field', 'show_in_rest' => false ) );
	}
}

/* ------------------------------------------------------------------------- */
/* Meta boxes                                                                 */
/* ------------------------------------------------------------------------- */

add_action( 'add_meta_boxes', 'hmt_add_meta_boxes' );
function hmt_add_meta_boxes() {
	add_meta_box( 'hmt_product_fields', '제품 스펙', 'hmt_product_meta_box', 'hmt_product', 'normal', 'high' );
	add_meta_box( 'hmt_patent_fields', '특허 정보', 'hmt_patent_meta_box', 'hmt_patent', 'normal', 'high' );
	add_meta_box( 'hmt_inquiry_fields', '문의 내용', 'hmt_inquiry_meta_box', 'hmt_inquiry', 'normal', 'high' );
}

function hmt_product_meta_box( $post ) {
	wp_nonce_field( 'hmt_product_meta', 'hmt_product_nonce' );
	$v = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, 'hmt_' . $key, true );
	};
	?>
	<style>.hmt-row{margin-bottom:10px}.hmt-row label{display:inline-block;width:140px;font-weight:600}.hmt-row input,.hmt-row select,.hmt-row textarea{width:70%}</style>
	<div class="hmt-row"><label for="hmt_model">모델명</label><input type="text" id="hmt_model" name="hmt_model" value="<?php echo esc_attr( $v( 'model' ) ); ?>" placeholder="HMB-300I"></div>
	<div class="hmt-row"><label for="hmt_tagline">슬로건/한줄 설명</label><input type="text" id="hmt_tagline" name="hmt_tagline" value="<?php echo esc_attr( $v( 'tagline' ) ); ?>"></div>
	<div class="hmt-row"><label for="hmt_badge">뱃지 라벨 (칩)</label><input type="text" id="hmt_badge" name="hmt_badge" value="<?php echo esc_attr( $v( 'badge' ) ); ?>" placeholder="공장 공정·플랜트 표준"></div>
	<div class="hmt-row"><label for="hmt_badge_tone">뱃지 칩 컬러</label>
		<select id="hmt_badge_tone" name="hmt_badge_tone">
			<?php
			foreach ( array( 'sky' => 'Sky', 'teal' => 'Teal', 'emerald' => 'Emerald', 'amber' => 'Amber' ) as $opt => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( $v( 'badge_tone' ), $opt, false ), esc_html( $label ) );
			}
			?>
		</select>
	</div>
	<div class="hmt-row"><label for="hmt_ribbon">리본 라벨 (flagship 우상단)</label><input type="text" id="hmt_ribbon" name="hmt_ribbon" value="<?php echo esc_attr( $v( 'ribbon' ) ); ?>" placeholder="Best Seller"></div>
	<div class="hmt-row"><label for="hmt_cta_label">CTA 버튼 라벨</label><input type="text" id="hmt_cta_label" name="hmt_cta_label" value="<?php echo esc_attr( $v( 'cta_label' ) ); ?>" placeholder="상세 견적 문의"></div>
	<div class="hmt-row"><label for="hmt_pdf_label">PDF 버튼 aria/타이틀</label><input type="text" id="hmt_pdf_label" name="hmt_pdf_label" value="<?php echo esc_attr( $v( 'pdf_label' ) ); ?>" placeholder="HMB-300I 제품 카탈로그 PDF 다운로드"></div>
	<div class="hmt-row"><label for="hmt_pdf_url">PDF 카탈로그 URL</label><input type="url" id="hmt_pdf_url" name="hmt_pdf_url" value="<?php echo esc_attr( $v( 'pdf_url' ) ); ?>" placeholder="미디어 라이브러리 PDF 주소 붙여넣기"></div>
	<div class="hmt-row"><label for="hmt_layout">카드 레이아웃</label>
		<select id="hmt_layout" name="hmt_layout">
			<?php
			foreach ( array( 'flagship' => 'Flagship (7열 대형)', 'secondary' => 'Secondary (5열)', 'card' => 'Card (4열 이미지)', 'text' => 'Text (4열 텍스트)' ) as $opt => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( $v( 'layout' ), $opt, false ), esc_html( $label ) );
			}
			?>
		</select>
	</div>
	<div class="hmt-row"><label for="hmt_accent">강조 컬러</label>
		<select id="hmt_accent" name="hmt_accent">
			<?php
			foreach ( array( 'sky' => 'Sky(보일러)', 'teal' => 'Teal(모터)', 'amber' => 'Amber(OEM)' ) as $opt => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( $v( 'accent' ), $opt, false ), esc_html( $label ) );
			}
			?>
		</select>
	</div>
	<div class="hmt-row"><label for="hmt_spec_lines">스펙 (줄당 <code>라벨|값</code>)</label><textarea id="hmt_spec_lines" name="hmt_spec_lines" rows="6" placeholder="정격 용량|300,000 kcal/h"><?php echo esc_textarea( $v( 'spec_lines' ) ); ?></textarea></div>
	<p class="description">본문(editor)에는 제품 상세 설명을 입력하세요. 대표이미지는 카드 상단 사진으로 사용됩니다.</p>
	<?php
}

function hmt_patent_meta_box( $post ) {
	wp_nonce_field( 'hmt_patent_meta', 'hmt_patent_nonce' );
	$reg = get_post_meta( $post->ID, 'hmt_reg_no', true );
	$app = get_post_meta( $post->ID, 'hmt_applied_models', true );
	?>
	<p><label for="hmt_reg_no" style="font-weight:600">특허 등록번호</label><br>
	<input type="text" id="hmt_reg_no" name="hmt_reg_no" value="<?php echo esc_attr( $reg ); ?>" placeholder="10-2412891" style="width:50%"></p>
	<p><label for="hmt_applied_models" style="font-weight:600">적용 모델/분야</label><br>
	<input type="text" id="hmt_applied_models" name="hmt_applied_models" value="<?php echo esc_attr( $app ); ?>" placeholder="HMB-100S, 300I" style="width:50%"></p>
	<?php
}

function hmt_inquiry_meta_box( $post ) {
	$fields = array(
		'product_type'   => '문의 제품군',
		'environment'    => '설치 환경',
		'capacity'       => '예상 요구 용량',
		'company'        => '회사명',
		'contact_person' => '담당자',
		'phone'          => '연락처',
		'message'        => '요청 사항',
		'file'           => '첨부 파일',
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, 'hmt_' . $key, true );
		if ( 'file' === $key && $value ) {
			$value = '<a href="' . esc_url( $value ) . '" target="_blank" rel="noopener">' . esc_html( basename( (string) wp_parse_url( $value, PHP_URL_PATH ) ) ) . '</a>';
			printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( $label ), wp_kses_post( $value ) );
		} else {
			printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
		}
	}
	echo '</tbody></table>';
}

add_action( 'save_post', 'hmt_save_meta', 10, 2 );
function hmt_save_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'hmt_product' === $post->post_type ) {
		if ( ! isset( $_POST['hmt_product_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hmt_product_nonce'] ), 'hmt_product_meta' ) ) {
			return;
		}
		$whitelist = array(
			'layout'     => array( 'flagship', 'secondary', 'card', 'text' ),
			'accent'     => array( 'sky', 'teal', 'amber' ),
			'badge_tone' => array( 'sky', 'teal', 'emerald', 'amber' ),
		);
		foreach ( array( 'model', 'tagline', 'badge', 'badge_tone', 'ribbon', 'cta_label', 'pdf_label', 'pdf_url', 'layout', 'accent', 'spec_lines' ) as $key ) {
			if ( ! isset( $_POST[ 'hmt_' . $key ] ) ) {
				continue;
			}
			$value = sanitize_textarea_field( wp_unslash( $_POST[ 'hmt_' . $key ] ) );
			if ( 'pdf_url' === $key ) {
				$value = esc_url_raw( $value );
			}
			if ( isset( $whitelist[ $key ] ) && ! in_array( $value, $whitelist[ $key ], true ) ) {
				$value = 'layout' === $key ? 'card' : 'sky';
			}
			update_post_meta( $post_id, 'hmt_' . $key, $value );
		}
	} elseif ( 'hmt_patent' === $post->post_type ) {
		if ( ! isset( $_POST['hmt_patent_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hmt_patent_nonce'] ), 'hmt_patent_meta' ) ) {
			return;
		}
		foreach ( array( 'reg_no', 'applied_models' ) as $key ) {
			if ( isset( $_POST[ 'hmt_' . $key ] ) ) {
				update_post_meta( $post_id, 'hmt_' . $key, sanitize_text_field( wp_unslash( $_POST[ 'hmt_' . $key ] ) ) );
			}
		}
	}
}

/**
 * hmt_spec_pairs / hmt_product_image / hmt_accent_classes live in inc/helpers.php.
 */
