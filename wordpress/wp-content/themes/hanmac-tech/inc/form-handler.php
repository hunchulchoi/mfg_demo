<?php
/**
 * Quote inquiry form handler — admin-post.php endpoint.
 * Stores submissions as hmt_inquiry posts and notifies admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HMT_MAX_UPLOAD_BYTES', 30 * 1024 * 1024 ); // 30MB
define( 'HMT_RATE_LIMIT', 5 );                      // submissions per hour per IP

add_action( 'admin_post_hmt_quote', 'hmt_handle_quote' );
add_action( 'admin_post_nopriv_hmt_quote', 'hmt_handle_quote' );

// Allow CAD drawings in the media uploader used by the quote form.
add_filter( 'upload_mimes', 'hmt_allow_cad_mimes' );
function hmt_allow_cad_mimes( $mimes ) {
	$mimes['dwg'] = 'application/acad';
	return $mimes;
}

function hmt_quote_fail( $redirect, $code = 'error' ) {
	wp_safe_redirect( add_query_arg( 'inquiry', $code, $redirect ) . '#contact' );
	exit;
}

function hmt_handle_quote() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( 'inquiry', $redirect );

	if ( ! isset( $_POST['hmt_quote_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hmt_quote_nonce'] ), 'hmt_quote' ) ) {
		hmt_quote_fail( $redirect );
	}

	// Per-IP rate limiting (5 submissions / hour).
	$ip        = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key  = 'hmt_qrate_' . md5( $ip );
	$attempts  = (int) get_transient( $rate_key );
	if ( $attempts >= HMT_RATE_LIMIT ) {
		hmt_quote_fail( $redirect, 'ratelimit' );
	}
	set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );

	$fields = array(
		'product_type'   => isset( $_POST['product_type'] ) ? sanitize_text_field( wp_unslash( $_POST['product_type'] ) ) : '',
		'environment'    => isset( $_POST['installation_environment'] ) ? sanitize_text_field( wp_unslash( $_POST['installation_environment'] ) ) : '',
		'capacity'       => isset( $_POST['target_capacity'] ) ? sanitize_text_field( wp_unslash( $_POST['target_capacity'] ) ) : '',
		'company'        => isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '',
		'contact_person' => isset( $_POST['contact_person'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_person'] ) ) : '',
		'phone'          => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'message'        => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
	);

	if ( empty( $fields['company'] ) || empty( $fields['contact_person'] ) || empty( $fields['phone'] ) ) {
		hmt_quote_fail( $redirect );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'hmt_inquiry',
			'post_title'  => sprintf( '[%s] %s / %s', $fields['product_type'], $fields['company'], $fields['contact_person'] ),
			'post_status' => 'private',
		)
	);

	if ( ! $post_id || is_wp_error( $post_id ) ) {
		hmt_quote_fail( $redirect );
	}

	// Optional file upload (dwg/pdf/zip/images, max 30MB) → attachment of the inquiry.
	$file_note = '';
	if ( ! empty( $_FILES['file_attachment']['name'] ) ) {
		if ( isset( $_FILES['file_attachment']['size'] ) && $_FILES['file_attachment']['size'] > HMT_MAX_UPLOAD_BYTES ) {
			$file_note = '업로드 거부: 30MB 초과 (' . sanitize_file_name( $_FILES['file_attachment']['name'] ) . ')';
		} else {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$attachment_id = media_handle_upload( 'file_attachment', $post_id );
			if ( is_wp_error( $attachment_id ) ) {
				$file_note = '업로드 실패: ' . sanitize_file_name( $_FILES['file_attachment']['name'] );
			} else {
				$file_note = get_edit_post_link( $attachment_id );
			}
		}
	}
	$fields['file'] = $file_note;

	foreach ( $fields as $key => $value ) {
		update_post_meta( $post_id, 'hmt_' . $key, $value );
	}

	// Admin notification — links to the private attachment edit screen, not a public URL.
	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[한맥테크놀로지] 견적 문의 접수 - %s', $fields['company'] );
	$body    = "제품군: {$fields['product_type']}\n설치환경: {$fields['environment']}\n요구용량: {$fields['capacity']}\n회사명: {$fields['company']}\n담당자: {$fields['contact_person']}\n연락처: {$fields['phone']}\n\n요청사항:\n{$fields['message']}\n\n첨부: {$file_note}\n열람: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
	wp_mail( $to, $subject, $body );

	wp_safe_redirect( add_query_arg( 'inquiry', 'ok', $redirect ) . '#contact' );
	exit;
}
