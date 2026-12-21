<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Types\Users\UserNameMetaType as BaseUserNameMetaType;

defined( 'ABSPATH' ) || exit;

final class UserNameMetaType extends BaseUserNameMetaType implements Filterable, Editable {

	use ProfileFiltersAndEdits;
}
