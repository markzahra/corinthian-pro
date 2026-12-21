<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\PostMetaType as BasePostMetaType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class PostMetaType extends BasePostMetaType implements Filterable, FilterOptions, Editable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return match ( $config->setting( 'display', 'text' ) ) {
			'number'  => array_merge( PostFilter::number_ops( false ), PostFilter::empty_ops() ),
			'date'    => array_merge( PostFilter::date_ops(), PostFilter::empty_ops() ),
			'boolean' => PostFilter::yes_no_ops( true ),
			default   => FilterValues::meta_ops( $this, $config, $screen, PostFilter::text_ops() ),
		};
	}

	/**
	 * Distinct values of a text field on this post type. Private posts count
	 * only for people who could read them in the list.
	 */
	public function filter_options( Config $config, Screen $screen, string $search, int $page, int $per_page ): array {
		$key = (string) $config->setting( 'meta_key', '' );
		if ( '' === $key || in_array( $config->setting( 'display', 'text' ), array( 'number', 'date', 'boolean' ), true ) ) {
			return array(
				'options' => array(),
				'more'    => false,
			);
		}
		global $wpdb;
		$scope     = $wpdb->prepare( "INNER JOIN {$wpdb->posts} AS p ON p.ID = m.post_id AND p.post_type = %s AND p.post_status <> 'auto-draft'", $screen->subtype() ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$post_type = get_post_type_object( $screen->subtype() );
		if ( ! $post_type || ! current_user_can( $post_type->cap->read_private_posts ) ) {
			$scope .= $wpdb->prepare( " AND (p.post_status <> 'private' OR p.post_author = %d)", get_current_user_id() );
		}
		return FilterValues::meta( $wpdb->postmeta, 'posts', $key, $search, $page, $per_page, $scope );
	}

	public function filter_labels( Config $config, Screen $screen, array $values ): array {
		return FilterValues::meta_labels( $values );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$key = (string) $config->setting( 'meta_key', '' );
		if ( '' === $key ) {
			return null;
		}
		if ( 'in' === $op || 'not_in' === $op ) {
			return PostFilter::wrap(
				Users\FilterSql::meta(
					Users\FilterSql::ENUM,
					$op,
					$value,
					array(
						'table'     => $wpdb->postmeta,
						'id_column' => 'post_id',
						'outer_id'  => "{$wpdb->posts}.ID",
						'key'       => $key,
					),
					$alias
				)
			);
		}
		// One meta row per post for the comparison; posts without the key get NULL.
		$join = $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} AS {$alias} ON ({$alias}.post_id = {$wpdb->posts}.ID AND {$alias}.meta_key = %s)", $key ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$col  = "{$alias}.meta_value";
		$num  = "CAST({$col} AS DECIMAL(30,6))";
		$v    = is_array( $value ) ? $value : (string) $value;

		if ( 'date' === $config->setting( 'display' ) && in_array( $op, PostFilter::RANGE_OPS, true ) ) {
			$where = PostFilter::meta_date_where( $col, $op, $value );
			return null === $where ? null : array(
				'join'  => $join,
				'where' => $where,
			);
		}

		// Negative ops on a LEFT JOIN must also match posts without the key.
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Every branch of the match builds its fragment with $wpdb->prepare() or a fixed literal; only the generated join alias and column expression are interpolated.
		$where = match ( $op ) {
			'empty'           => "({$col} IS NULL OR {$col} = '')",
			'not_empty'       => "({$col} IS NOT NULL AND {$col} <> '')",
			'contains'        => is_string( $v ) && '' !== $v ? $wpdb->prepare( "{$col} LIKE %s", '%' . $wpdb->esc_like( $v ) . '%' ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'not_contains'    => is_string( $v ) && '' !== $v ? $wpdb->prepare( "({$col} IS NULL OR {$col} NOT LIKE %s)", '%' . $wpdb->esc_like( $v ) . '%' ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'starts'          => is_string( $v ) && '' !== $v ? $wpdb->prepare( "{$col} LIKE %s", $wpdb->esc_like( $v ) . '%' ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'ends'            => is_string( $v ) && '' !== $v ? $wpdb->prepare( "{$col} LIKE %s", '%' . $wpdb->esc_like( $v ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'eq'              => is_string( $v ) ? ( 'number' === $config->setting( 'display' ) && is_numeric( $v ) ? $wpdb->prepare( "{$num} = %f", (float) $v ) : ( 'boolean' === $config->setting( 'display' ) ? ( '1' === $v ? "({$col} IS NOT NULL AND {$col} NOT IN ('', '0', 'false', 'no', 'off'))" : "({$col} IS NULL OR {$col} IN ('', '0', 'false', 'no', 'off'))" ) : $wpdb->prepare( "{$col} = %s", $v ) ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'neq'             => is_string( $v ) ? ( 'number' === $config->setting( 'display' ) && is_numeric( $v ) ? $wpdb->prepare( "({$col} IS NULL OR {$num} <> %f)", (float) $v ) : $wpdb->prepare( "({$col} IS NULL OR {$col} <> %s)", $v ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'gt'              => is_string( $v ) && is_numeric( $v ) ? $wpdb->prepare( "{$num} > %f", (float) $v ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'lt'              => is_string( $v ) && is_numeric( $v ) ? $wpdb->prepare( "{$num} < %f", (float) $v ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'between'         => is_array( $v ) && 2 === count( $v ) && is_numeric( $v[0] ) && is_numeric( $v[1] ) ? $wpdb->prepare( "{$num} BETWEEN %f AND %f", (float) min( $v ), (float) max( $v ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'before'          => is_string( $v ) && strtotime( $v ) ? $wpdb->prepare( "({$col} <> '' AND {$col} < %s)", gmdate( 'Y-m-d', (int) strtotime( $v ) ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'after'           => is_string( $v ) && strtotime( $v ) ? $wpdb->prepare( "{$col} > %s", gmdate( 'Y-m-d', (int) strtotime( $v ) ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'within_days'     => is_string( $v ) && ctype_digit( $v ) ? $wpdb->prepare( "{$col} >= %s", gmdate( 'Y-m-d', time() - (int) $v * DAY_IN_SECONDS ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'older_than_days' => is_string( $v ) && ctype_digit( $v ) ? $wpdb->prepare( "({$col} <> '' AND {$col} < %s)", gmdate( 'Y-m-d', time() - (int) $v * DAY_IN_SECONDS ) ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			default           => null,
		};
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return null === $where ? null : array(
			'join'  => $join,
			'where' => $where,
		);
	}

	public function edit_field( Config $config, Screen $screen ): array {
		$input = match ( $config->setting( 'display', 'text' ) ) {
			'number'  => 'number',
			'date'    => 'date',
			'boolean' => 'toggle',
			'image'   => 'media',
			default   => 'text',
		};
		return array(
			'input' => $input,
			'bulk'  => array( 'set', 'clear' ),
		);
	}

	public function edit_value( int $object_id, Config $config, Screen $screen ): mixed {
		$value = $this->value( $object_id, $config, $screen );
		return is_scalar( $value ) ? (string) $value : null;
	}

	public function save( int $object_id, Config $config, Screen $screen, mixed $value, string $mode = 'set' ): bool|\WP_Error {
		$key = (string) $config->setting( 'meta_key', '' );
		if ( '' === $key ) {
			return new \WP_Error( 'corinthian_no_key', __( 'This column has no field set.', 'corinthian-pro' ) );
		}
		$cap = 'clear' === $mode ? 'delete_post_meta' : ( metadata_exists( 'post', $object_id, $key ) ? 'edit_post_meta' : 'add_post_meta' );
		if ( ! current_user_can( $cap, $object_id, $key ) ) {
			return new \WP_Error( 'corinthian_protected', __( 'You cannot change this field.', 'corinthian-pro' ) );
		}
		$existing = get_post_meta( $object_id, $key, false );
		if ( count( $existing ) > 1 || ( $existing && ! is_scalar( $existing[0] ) ) ) {
			return new \WP_Error( 'corinthian_complex', __( 'This field holds structured data and cannot be edited here.', 'corinthian-pro' ) );
		}
		if ( 'clear' === $mode ) {
			delete_post_meta( $object_id, $key );
			return true;
		}
		if ( ! is_scalar( $value ) && null !== $value ) {
			return new \WP_Error( 'corinthian_invalid', __( 'Invalid value.', 'corinthian-pro' ) );
		}
		$value = (string) $value;
		switch ( $config->setting( 'display', 'text' ) ) {
			case 'number':
				if ( '' !== $value && ! is_numeric( $value ) ) {
					return new \WP_Error( 'corinthian_invalid', __( 'Enter a number.', 'corinthian-pro' ) );
				}
				break;
			case 'date':
				if ( '' !== $value && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
					return new \WP_Error( 'corinthian_invalid', __( 'Enter a date as YYYY-MM-DD.', 'corinthian-pro' ) );
				}
				break;
			case 'boolean':
				$value = in_array( strtolower( $value ), array( '1', 'true', 'yes', 'on' ), true ) ? '1' : '0';
				break;
			case 'image':
				$value = (string) absint( $value );
				break;
			default:
				$value = sanitize_textarea_field( $value );
		}
		if ( '' === $value ) {
			delete_post_meta( $object_id, $key );
			return true;
		}
		update_post_meta( $object_id, $key, wp_slash( $value ) );
		return true;
	}
}
