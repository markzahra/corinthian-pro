<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Types\Users\UserMetaType as BaseUserMetaType;

defined( 'ABSPATH' ) || exit;

class UserMetaType extends BaseUserMetaType implements Filterable, FilterOptions, Editable {

	use MetaFiltersAndEdits;
}
