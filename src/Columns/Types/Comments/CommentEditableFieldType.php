<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

/**
 * The comment table columns that can be edited: author name, author email and status.
 */
final class CommentEditableFieldType extends CommentFieldType implements Editable {

	use EditsComment;
}
