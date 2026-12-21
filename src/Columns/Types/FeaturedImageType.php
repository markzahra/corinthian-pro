<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\FeaturedImageType as BaseFeaturedImageType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class FeaturedImageType extends BaseFeaturedImageType implements Filterable, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::empty_ops();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		$has = PostFilter::meta_exists( $alias, '_thumbnail_id', "CAST({$alias}.meta_value AS UNSIGNED) > 0" );
		return PostFilter::wrap(
			match ( $op ) {
				'not_empty' => $has,
				'empty'     => "NOT {$has}",
				default     => null,
			}
		);
	}

	protected function edit_kind(): string {
		return 'featured_image';
	}
}
