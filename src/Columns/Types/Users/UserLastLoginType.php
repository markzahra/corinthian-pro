<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Types\Users\UserLastLoginType as BaseUserLastLoginType;

defined( 'ABSPATH' ) || exit;

final class UserLastLoginType extends BaseUserLastLoginType implements Filterable, FilterOptions, Editable {

	use MetaFiltersAndEdits;
}
