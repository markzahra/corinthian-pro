<?php

namespace CorinthianPro\Columns\Types;

use Corinthian\Columns\Config;
use Corinthian\Columns\Types\PostFieldType;
use Corinthian\Screens\Screen;
use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\FilterOptions;

defined( 'ABSPATH' ) || exit;

/**
 * A free post field column whose rules are compiled by a PostFilter.
 */
class FilterablePostFieldType extends PostFieldType implements Filterable, FilterOptions {

	public function filter_operators( Config $config, Screen $screen ): array {
		return CoreFields::filter( $this->key() )->operators( $config, $screen );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		return CoreFields::filter( $this->key() )->condition( $config, $op, $value, $screen, $alias );
	}

	public function filter_options( Config $config, Screen $screen, string $search, int $page, int $per_page ): array {
		return CoreFields::filter( $this->key() )->values()?->filter_options( $config, $screen, $search, $page, $per_page ) ?? array(
			'options' => array(),
			'more'    => false,
		);
	}

	public function filter_labels( Config $config, Screen $screen, array $values ): array {
		return CoreFields::filter( $this->key() )->values()?->filter_labels( $config, $screen, $values ) ?? array();
	}
}
