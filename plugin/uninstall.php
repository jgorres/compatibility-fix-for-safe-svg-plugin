<?php
/**
 * Uninstall: removes every piece of data created by the plugin.
 *
 * Only executed when the plugin is deleted from the admin screen. The
 * filters themselves store nothing; the only data belong to the review
 * notice (installation timestamp per site, per-user decisions). On
 * multisite every site of the network is cleaned.
 *
 * @package Compatibility_Fix_For_Safe_SVG
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/*
 * The review notice class knows its own option and user meta keys; the
 * file_exists() check keeps a partial deployment from fataling the uninstall.
 */
$compatibility_fix_for_safe_svg_review_notice_file = __DIR__ . '/includes/class-compatibility-fix-for-safe-svg-review-notice.php';
if ( file_exists( $compatibility_fix_for_safe_svg_review_notice_file ) ) {
	require_once $compatibility_fix_for_safe_svg_review_notice_file;
}

/**
 * Removes the data of the current site.
 *
 * Called once on single sites and once per site inside the switch_to_blog()
 * loop on multisite.
 *
 * @return void
 */
function compatibility_fix_for_safe_svg_uninstall_site(): void {
	if ( class_exists( 'Compatibility_Fix_For_Safe_SVG_Review_Notice' ) ) {
		Compatibility_Fix_For_Safe_SVG_Review_Notice::uninstall();
	}
}

if ( is_multisite() ) {
	// 'number' => 0 lifts the default limit of 100 sites.
	$compatibility_fix_for_safe_svg_sites = get_sites(
		array(
			'fields'     => 'ids',
			'number'     => 0,
			'network_id' => get_current_network_id(),
		)
	);

	foreach ( $compatibility_fix_for_safe_svg_sites as $compatibility_fix_for_safe_svg_site_id ) {
		switch_to_blog( (int) $compatibility_fix_for_safe_svg_site_id );
		compatibility_fix_for_safe_svg_uninstall_site();
		restore_current_blog();
	}
} else {
	compatibility_fix_for_safe_svg_uninstall_site();
}
