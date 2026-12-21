<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Users\UserFieldType as BaseUserFieldType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

class UserFieldType extends BaseUserFieldType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => 'id' === $this->field ? FilterSql::NUMBER : FilterSql::TEXT,
			'expr' => "{$wpdb->users}." . self::COLUMNS[ $this->field ],
		);
	}
}
