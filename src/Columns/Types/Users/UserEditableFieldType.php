<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

/**
 * The user table columns that can be edited: display name, email and website.
 */
final class UserEditableFieldType extends UserFieldType implements Editable {

	use EditsUser;
}
