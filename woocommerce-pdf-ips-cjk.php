<?php
/**
 * Plugin Name:      PDF Invoices & Packing Slips for WooCommerce - mPDF CJK
 * Requires Plugins: woocommerce-pdf-ips-mpdf
 * Requires PHP:     8.1
 * Plugin URI:       https://github.com/wpovernight/woocommerce-pdf-ips-mpdf-cjk
 * Description:      Chinese, Japanese, and Korean font pack for the mPDF extension.
 * Version:          1.1.0
 * Update URI:       https://github.com/wpovernight/woocommerce-pdf-ips-mpdf-cjk
 * Author:           WP Overnight
 * Author URI:       https://wpovernight.com
 * License:          GPLv3
 * License URI:      https://opensource.org/licenses/gpl-license.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

// GitHub Updater requires PHP 8.1 or higher.
if ( version_compare( PHP_VERSION, '8.1', '>=' ) ) {
	$wpo_ips_mpdf_cjk_updater_file = __DIR__ . '/github-updater/GitHubUpdater.php';

	if ( ! class_exists( '\\WPO\\GitHubUpdater\\GitHubUpdater' ) && file_exists( $wpo_ips_mpdf_cjk_updater_file ) ) {
		require_once $wpo_ips_mpdf_cjk_updater_file;
	}

	if ( class_exists( '\\WPO\\GitHubUpdater\\GitHubUpdater' ) ) {
		$wpo_ips_mpdf_cjk_updater = new \WPO\GitHubUpdater\GitHubUpdater( plugin_basename( __FILE__ ) );
		$wpo_ips_mpdf_cjk_updater->setChangelog( 'CHANGELOG.md' );
		$wpo_ips_mpdf_cjk_updater->add();
	}
}

function wpo_ips_mpdf_cjk_load_fonts_dir( $mpdf ) {
	if (
		( ! $mpdf instanceof \WPO\IPS\Mpdf\Vendor\Mpdf\Mpdf && ! $mpdf instanceof \Mpdf\Mpdf ) ||
		! method_exists( $mpdf, 'AddFontDirectory' )
	) {
		wcpdf_log_error( 'wpo_ips_mpdf_cjk_load_fonts_dir: mPDF not found or AddFontDirectory method not available' );
		return $mpdf;
	}
	
	$mpdf->AddFontDirectory( __DIR__ . '/fonts' );
	$mpdf->autoScriptToLang = true;
	$mpdf->autoLangToFont   = true;
	
	// Ensures mPDF marks all non-Latin text with lang attributes.
	// This helps apply the correct font to CJK characters while ignoring regular Latin text.
	$mpdf->baseScript = 1;

	// Takes characters that the current font doesn't have, such as 〒, from another font,
	// also when there is no CJK text next to them.
	$mpdf->useSubstitutions = true;

	return $mpdf;
}

add_filter( 'wpo_wcpdf_before_mpdf_write', 'wpo_ips_mpdf_cjk_load_fonts_dir' );
