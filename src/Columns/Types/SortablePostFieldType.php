<?php

namespace CorinthianPro\Columns\Types;

use Corinthian\Columns\Config;
use Corinthian\Columns\Types\SortablePostFieldType as BaseSortablePostFieldType;
use Corinthian\Screens\Screen;
use CorinthianPro\Columns\Filterable;

defined( 'ABSPATH' ) || exit;

class SortablePostFieldType extends BaseSortablePostFieldType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return CoreFields::filter( $this->key() )->operators( $config, $screen );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		return CoreFields::filter( $this->key() )->condition( $config, $op, $value, $screen, $alias );
	}
}
