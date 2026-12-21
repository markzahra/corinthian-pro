<?php

namespace CorinthianPro\Columns\Types\Terms;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\MetaFiltersAndEdits;
use Corinthian\Columns\Types\Terms\TermMetaType as BaseTermMetaType;

defined( 'ABSPATH' ) || exit;

final class TermMetaType extends BaseTermMetaType implements Filterable, FilterOptions, Editable {

	use MetaFiltersAndEdits;
}
