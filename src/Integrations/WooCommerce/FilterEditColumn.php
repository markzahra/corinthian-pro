<?php

namespace CorinthianPro\Integrations\WooCommerce;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;

defined( 'ABSPATH' ) || exit;

final class FilterEditColumn extends Column implements Filterable, Editable {

	use FiltersBySpec;
	use EditsBySpec;
}
