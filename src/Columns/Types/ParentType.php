<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\ParentType as BaseParentType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class ParentType extends BaseParentType implements Filterable, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return array(
			array(
				'op'    => 'eq',
				'label' => __( 'is', 'corinthian-pro' ),
				'input' => 'number',
			),
			array(
				'op'    => 'empty',
				'label' => __( 'is top level', 'corinthian-pro' ),
				'input' => 'none',
			),
		);
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		if ( 'empty' === $op ) {
			return PostFilter::wrap( "{$wpdb->posts}.post_parent = 0" );
		}
		$id = is_scalar( $value ) ? absint( $value ) : 0;
		return 'eq' === $op && $id > 0 ? PostFilter::wrap( $wpdb->prepare( "{$wpdb->posts}.post_parent = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	protected function edit_kind(): string {
		return 'parent';
	}
}
