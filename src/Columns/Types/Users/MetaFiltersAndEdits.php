<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Types\FilterValues;
use Corinthian\Columns\Config;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

trait MetaFiltersAndEdits {

	public function filter_operators( Config $config, Screen $screen ): array {
		$display = (string) $config->setting( 'display', $this->default_display() );
		$ops     = FilterSql::meta_operators( $display );
		return FilterSql::TEXT === FilterSql::meta_kind( $display ) ? FilterValues::meta_ops( $this, $config, $screen, $ops ) : $ops;
	}

	public function filter_options( Config $config, Screen $screen, string $search, int $page, int $per_page ): array {
		$key = $this->meta_key( $config );
		if ( '' === $key || FilterSql::TEXT !== FilterSql::meta_kind( (string) $config->setting( 'display', $this->default_display() ) ) ) {
			return array(
				'options' => array(),
				'more'    => false,
			);
		}
		$group = array(
			'user' => 'users',
			'term' => 'terms',
		)[ $this->prefix() ] ?? 'comment';
		return FilterValues::meta( $this->meta_table(), $group, $key, $search, $page, $per_page, MetaScope::sql( $this->prefix(), $screen ) );
	}

	public function filter_labels( Config $config, Screen $screen, array $values ): array {
		return FilterValues::meta_labels( $values );
	}


	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		$key = $this->meta_key( $config );
		if ( '' === $key ) {
			return null;
		}
		$where = FilterSql::meta(
			in_array( $op, array( 'in', 'not_in' ), true ) ? FilterSql::ENUM : FilterSql::meta_kind( (string) $config->setting( 'display', $this->default_display() ) ),
			$op,
			$value,
			array(
				'table'     => $this->meta_table(),
				'id_column' => $this->meta_id_column(),
				'outer_id'  => $this->outer_id(),
				'key'       => $key,
			),
			$alias
		);
		return null === $where ? null : array(
			'join'  => '',
			'where' => $where,
		);
	}

	public function edit_field( Config $config, Screen $screen ): array {
		return MetaEditor::field( (string) $config->setting( 'display', $this->default_display() ) );
	}

	public function edit_value( int $object_id, Config $config, Screen $screen ): mixed {
		return MetaEditor::value( $this->prefix(), $object_id, $this->meta_key( $config ) );
	}

	public function save( int $object_id, Config $config, Screen $screen, mixed $value, string $mode = 'set' ): bool|\WP_Error {
		return MetaEditor::save( $this->prefix(), $object_id, $this->meta_key( $config ), $value, $mode, (string) $config->setting( 'display', $this->default_display() ) );
	}
}
