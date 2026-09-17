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
				<div class="text-sm font-bold text-white"><?php echo hmt_t( 'f_company_name' ); ?></div>
				<p class="text-[11px] text-slate-400"><?php echo hmt_t( 'f_tagline' ); ?></p>
				<p class="text-[11px] text-sky-400 font-semibold"><?php echo hmt_t( 'f_partner' ); ?></p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2"><?php echo hmt_t( 'f_hq' ); ?></div>
				<p><?php echo hmt_t( 'f_addr1' ); ?></p>
				<p class="mt-1 tabular-nums">TEL: 031-0000-0000 | FAX: 031-0000-0000</p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2"><?php echo hmt_t( 'f_p2' ); ?></div>
				<p><?php echo hmt_t( 'f_addr2' ); ?></p>
				<p class="mt-1">E-MAIL: contact@hanmactech.co.kr</p>
			</div>
			<div>
				<div class="text-slate-200 font-semibold mb-2"><?php echo hmt_t( 'f_certs' ); ?></div>
				<p>• <?php echo hmt_t( 'f_cert1' ); ?></p>
				<p>• <?php echo hmt_t( 'f_cert2' ); ?></p>
				<p>• <?php echo hmt_t( 'f_cert3' ); ?></p>
			</div>
		</div>
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-slate-800 pt-6 flex flex-col sm:flex-row justify-between items-center text-[11px] text-slate-500">
			<div>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Hanmac Technology Co., Ltd. All Rights Reserved.</div>
			<div class="mt-2 sm:mt-0 space-x-4">
				<?php if ( get_privacy_policy_url() ) : ?>
				<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" class="hover:text-slate-300"><?php echo hmt_t( 'f_privacy_link' ); ?></a>
				<?php endif; ?>
				<a href="#" class="hover:text-slate-300"><?php echo hmt_t( 'f_terms' ); ?></a>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
