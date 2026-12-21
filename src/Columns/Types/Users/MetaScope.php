<?php

namespace CorinthianPro\Columns\Types\Users;

use Corinthian\Screens\NetworkUserScreen;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

/**
 * A prepared JOIN on the meta table (alias "m") that keeps only objects
 * belonging to the screen, for the value picker.
 */
final class MetaScope {

	public static function sql( string $prefix, Screen $screen ): string {
		global $wpdb;
		if ( 'term' === $prefix ) {
			return $wpdb->prepare( "INNER JOIN {$wpdb->term_taxonomy} AS x ON x.term_id = m.term_id AND x.taxonomy = %s", $screen->subtype() ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
		// User meta is shared across a network, so a site's list only offers values from its own members.
		if ( 'user' !== $prefix || ! is_multisite() || $screen instanceof NetworkUserScreen ) {
			return '';
		}
		return $wpdb->prepare( "INNER JOIN {$wpdb->usermeta} AS cap ON cap.user_id = m.user_id AND cap.meta_key = %s", $wpdb->get_blog_prefix() . 'capabilities' ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}
