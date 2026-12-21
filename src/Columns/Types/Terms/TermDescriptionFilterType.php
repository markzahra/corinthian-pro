<?php

namespace CorinthianPro\Columns\Types\Terms;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Terms\TermTextType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class TermDescriptionFilterType extends TermTextType implements Filterable, Editable {

	use EditsTerm;
	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		return array(
			'kind' => FilterSql::TEXT,
			'expr' => 'tt.description',
		);
	}
}
