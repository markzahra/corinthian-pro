<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Users\UserRolesType as BaseUserRolesType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class UserRolesType extends BaseUserRolesType implements Filterable, Editable {

	use EditsUser;

	public function filter_operators( Config $config, Screen $screen ): array {
		$options = array();
		foreach ( wp_roles()->get_names() as $slug => $name ) {
			$options[ $slug ] = translate_user_role( $name );
		}
		return FilterSql::operators( FilterSql::ENUM, $options );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		if ( ! in_array( $op, array( 'in', 'not_in' ), true ) ) {
			return null;
		}
		$alias = preg_replace( '/[^A-Za-z0-9_]/', '', $alias );
		$known = wp_roles()->get_names();
		$likes = array();
		foreach ( is_array( $value ) ? $value : array( $value ) as $role ) {
			if ( is_string( $role ) && isset( $known[ $role ] ) ) {
				// Roles are stored serialized as role => true in the capabilities meta.
				$likes[] = "{$alias}.meta_value LIKE " . $wpdb->prepare( '%s', '%' . $wpdb->esc_like( '"' . $role . '";b:1' ) . '%' );
			}
		}
		if ( ! $likes ) {
			return null;
		}
		$sub = $wpdb->prepare( "SELECT 1 FROM {$wpdb->usermeta} {$alias} WHERE {$alias}.user_id = {$wpdb->users}.ID AND {$alias}.meta_key = %s", $wpdb->get_blog_prefix() . 'capabilities' ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return array(
			'join'  => '',
			'where' => ( 'in' === $op ? 'EXISTS (' : 'NOT EXISTS (' ) . $sub . ' AND (' . implode( ' OR ', $likes ) . '))',
		);
	}
}
