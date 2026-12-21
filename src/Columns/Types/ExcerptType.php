<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\ExcerptType as BaseExcerptType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class ExcerptType extends BaseExcerptType implements Filterable, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::text_ops();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		return PostFilter::wrap( PostFilter::text_where( "{$wpdb->posts}.post_excerpt", $op, $value ) );
	}

	protected function edit_kind(): string {
		return 'excerpt';
	}
}
