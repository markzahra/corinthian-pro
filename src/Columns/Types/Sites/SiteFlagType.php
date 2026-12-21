<?php

namespace CorinthianPro\Columns\Types\Sites;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Sites\SiteFlagType as BaseSiteFlagType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

class SiteFlagType extends BaseSiteFlagType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return FilterSql::operators( FilterSql::BOOL );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$value = is_bool( $value ) ? (string) (int) $value : $value;
		if ( 'eq' !== $op || ! in_array( $value, array( '0', '1', 0, 1 ), true ) ) {
			return null;
		}
		return array(
			'join'  => '',
			'where' => $wpdb->prepare( "{$wpdb->blogs}.{$this->field} = %d", (int) $value ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		);
	}
}
