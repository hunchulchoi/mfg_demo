<?php
/**
 * Quote inquiry form handler — admin-post.php endpoint.
 * Stores submissions as hmt_inquiry posts and notifies admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_hmt_quote', 'hmt_handle_quote' );
add_action( 'admin_post_nopriv_hmt_quote', 'hmt_handle_quote' );

function hmt_handle_quote() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( 'inquiry', $redirect );

	if ( ! isset( $_POST['hmt_quote_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hmt_quote_nonce'] ), 'hmt_quote' ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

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
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

	// Optional file upload (dwg/pdf/zip/images, max 30MB).
	$file_note = '';
	if ( ! empty( $_FILES['file_attachment']['name'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$overrides = array(
			'test_form' => false,
			'mimes'     => array(
				'pdf' => 'application/pdf',
				'zip' => 'application/zip',
				'png' => 'image/png',
				'jpg' => 'image/jpeg',
				'dwg' => 'application/acad',
			),
		);
		$uploaded = wp_handle_upload( $_FILES['file_attachment'], $overrides ); // phpcs:ignore
		$file_note = isset( $uploaded['url'] ) ? $uploaded['url'] : '업로드 실패: ' . sanitize_file_name( $_FILES['file_attachment']['name'] );
	}
	$fields['file'] = $file_note;

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'hmt_inquiry',
			'post_title'  => sprintf( '[%s] %s / %s', $fields['product_type'], $fields['company'], $fields['contact_person'] ),
			'post_status' => 'private',
		)
	);

	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

	foreach ( $fields as $key => $value ) {
		update_post_meta( $post_id, 'hmt_' . $key, $value );
	}

	// Admin notification.
	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[한맥테크놀로지] 견적 문의 접수 - %s', $fields['company'] );
	$body    = "제품군: {$fields['product_type']}\n설치환경: {$fields['environment']}\n요구용량: {$fields['capacity']}\n회사명: {$fields['company']}\n담당자: {$fields['contact_person']}\n연락처: {$fields['phone']}\n\n요청사항:\n{$fields['message']}\n\n첨부: {$file_note}";
	wp_mail( $to, $subject, $body );

	wp_safe_redirect( add_query_arg( 'inquiry', 'ok', $redirect ) . '#contact' );
	exit;
}
