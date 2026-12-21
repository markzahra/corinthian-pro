<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Users\UserDateType as BaseUserDateType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class UserDateType extends BaseUserDateType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::DATE,
			'expr' => "{$wpdb->users}.user_registered",
		);
	}
}
