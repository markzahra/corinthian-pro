<?php

namespace CorinthianPro\Screens;

use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class ScreenObjects {

	/**
	 * Whether the current user may see this object's data on this screen.
	 */
	public static function can_read( Screen $screen, int $id ): bool {
		if ( $screen instanceof OwnsObjects ) {
			return $screen->user_can_read( $id );
		}
		if ( $id <= 0 || $screen->network_refused() ) {
			return false;
		}
		switch ( $screen->object_type() ) {
			case 'post':
				$post = get_post( $id );
				return $post && ( '' === $screen->subtype() || $post->post_type === $screen->subtype() ) && current_user_can( 'read_post', $id ) && ( 'publish' === $post->post_status || current_user_can( 'edit_post', $id ) );
			case 'user':
				return (bool) get_userdata( $id ) && current_user_can( 'list_users' );
			case 'comment':
				return (bool) get_comment( $id ) && current_user_can( 'edit_comment', $id );
			case 'term':
				$term = get_term( $id );
				$tax  = get_taxonomy( $screen->subtype() );
				return $term instanceof \WP_Term && $term->taxonomy === $screen->subtype() && $tax && current_user_can( $tax->cap->manage_terms );
			case 'site':
				return get_site( $id ) instanceof \WP_Site && current_user_can( 'manage_sites' );
		}
		return false;
	}
}
