<?php

namespace CorinthianPro\Integrations\WooCommerce;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Sortable;

defined( 'ABSPATH' ) || exit;

final class FullColumn extends Column implements Sortable, Filterable, Editable {

	use SortsBySpec;
	use FiltersBySpec;
	use EditsBySpec;
}
