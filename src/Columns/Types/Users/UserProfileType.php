<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Types\Users\UserProfileType as BaseUserProfileType;

defined( 'ABSPATH' ) || exit;

class UserProfileType extends BaseUserProfileType implements Filterable, Editable {

	use ProfileFiltersAndEdits;
}
