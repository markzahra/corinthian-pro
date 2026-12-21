<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\HasFeaturedImageType as BaseHasFeaturedImageType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class HasFeaturedImageType extends BaseHasFeaturedImageType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::yes_no_ops();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		$flag = PostFilter::flag( $value );
		if ( 'eq' !== $op || null === $flag ) {
			return null;
		}
		$has = PostFilter::meta_exists( $alias, '_thumbnail_id', "CAST({$alias}.meta_value AS UNSIGNED) > 0" );
		return PostFilter::wrap( $flag ? $has : "NOT {$has}" );
	}
}
