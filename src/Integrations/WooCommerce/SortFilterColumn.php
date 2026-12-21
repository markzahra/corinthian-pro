<?php

namespace CorinthianPro\Integrations\WooCommerce;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Sortable;

defined( 'ABSPATH' ) || exit;

final class SortFilterColumn extends Column implements Sortable, Filterable {

	use SortsBySpec;
	use FiltersBySpec;
}
