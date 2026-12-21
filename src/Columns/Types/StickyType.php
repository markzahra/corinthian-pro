<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\StickyType as BaseStickyType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class StickyType extends BaseStickyType implements Filterable, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::yes_no_ops();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$flag = PostFilter::flag( $value );
		if ( 'eq' !== $op || null === $flag ) {
			return null;
		}
		$ids = array_values( array_filter( array_map( 'absint', (array) get_option( 'sticky_posts', array() ) ) ) );
		if ( ! $ids ) {
			return PostFilter::wrap( $flag ? '1 = 0' : '1 = 1' );
		}
		return PostFilter::wrap( "{$wpdb->posts}.ID " . ( $flag ? 'IN' : 'NOT IN' ) . ' (' . implode( ',', $ids ) . ')' );
	}

	protected function edit_kind(): string {
		return 'sticky';
	}
}
