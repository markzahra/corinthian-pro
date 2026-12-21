<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

/**
 * The comment text columns that can be edited: author URL and content.
 */
final class CommentEditableTextType extends CommentTextFilterType implements Editable {

	use EditsComment;
}
