<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\TaxonomyType as BaseTaxonomyType;
use Corinthian\Screens\Screen;
use WP_Post;
use WP_Term;

defined( 'ABSPATH' ) || exit;

final class TaxonomyType extends BaseTaxonomyType implements Filterable, FilterOptions, Editable {

	use EditsPost;

	public function filter_operators( Config $config, Screen $screen ): array {
		return FilterValues::in_ops( $this, $config, $screen, true );
	}

	public function filter_options( Config $config, Screen $screen, string $search, int $page, int $per_page ): array {
		return FilterValues::terms( $this->chosen( $config, $screen ), $search, $page, $per_page );
	}

	public function filter_labels( Config $config, Screen $screen, array $values ): array {
		return FilterValues::term_labels( $this->chosen( $config, $screen ), $values );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$taxonomy = $this->chosen( $config, $screen );
		if ( '' === $taxonomy ) {
			return null;
		}
		if ( 'empty' === $op || 'not_empty' === $op ) {
			$any = PostFilter::term_exists( $alias, $taxonomy );
			return PostFilter::wrap( 'empty' === $op ? "NOT {$any}" : $any );
		}
		$ids = PostFilter::list_values( $value, true );
		if ( ! $ids || ! in_array( $op, array( 'in', 'not_in' ), true ) ) {
			return null;
		}
		$marks  = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
		$exists = PostFilter::term_exists( $alias, $taxonomy, $wpdb->prepare( "{$alias}_x.term_id IN ({$marks})", $ids ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
		return PostFilter::wrap( 'in' === $op ? $exists : "NOT {$exists}" );
	}

	protected function edit_kind(): string {
		return 'taxonomy';
	}

	/**
	 * @return array{taxonomy:string,allow_create:bool}
	 */
	protected function edit_extra( Config $config, Screen $screen ): array {
		return array(
			'taxonomy'     => $this->chosen( $config, $screen ),
			'allow_create' => (bool) $config->setting( 'allow_create', false ),
		);
	}
}
