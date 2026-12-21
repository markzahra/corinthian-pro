<?php

namespace CorinthianPro\Columns\Types\Sites;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Sites\SiteMetaType as BaseSiteMetaType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class SiteMetaType extends BaseSiteMetaType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return FilterSql::meta_operators( $this->display( $config ) );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$key = $this->key_of( $config );
		if ( '' === $key ) {
			return null;
		}
		$where = FilterSql::meta(
			FilterSql::meta_kind( $this->display( $config ) ),
			$op,
			$value,
			array(
				'table'     => $wpdb->blogmeta,
				'id_column' => 'blog_id',
				'outer_id'  => "{$wpdb->blogs}.blog_id",
				'key'       => $key,
			),
			$alias
		);
		return null === $where ? null : array(
			'join'  => '',
			'where' => $where,
		);
	}
}
