<?php

namespace CorinthianPro\Columns\Types\Sites;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Sites\SiteDateType as BaseSiteDateType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class SiteDateType extends BaseSiteDateType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::DATE,
			'expr' => "{$wpdb->blogs}.{$this->field}",
		);
	}
}
