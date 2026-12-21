<?php

namespace CorinthianPro\Columns\Types\Sites;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Sites\SiteFieldType as BaseSiteFieldType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class SiteFieldType extends BaseSiteFieldType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => 'id' === $this->field ? FilterSql::NUMBER : FilterSql::TEXT,
			'expr' => "{$wpdb->blogs}." . self::COLUMNS[ $this->field ],
		);
	}
}
