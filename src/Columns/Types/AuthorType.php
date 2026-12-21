<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\AuthorType as BaseAuthorType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class AuthorType extends BaseAuthorType implements Filterable, FilterOptions, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return FilterValues::in_ops( $this, $config, $screen, true );
	}

	public function filter_options( Config $config, Screen $screen, string $search, int $page, int $per_page ): array {
		return FilterValues::users( $search, $page, $per_page );
	}

	public function filter_labels( Config $config, Screen $screen, array $values ): array {
		return FilterValues::user_labels( $values );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$col = "{$wpdb->posts}.post_author";
		$has = "EXISTS (SELECT 1 FROM {$wpdb->users} AS {$alias} WHERE {$alias}.ID = {$col})";
		return PostFilter::wrap(
			match ( $op ) {
				'empty'     => "NOT {$has}",
				'not_empty' => $has,
				default     => PostFilter::in_where( $col, $op, $value, true ),
			}
		);
	}

	protected function edit_kind(): string {
		return 'author';
	}
}
