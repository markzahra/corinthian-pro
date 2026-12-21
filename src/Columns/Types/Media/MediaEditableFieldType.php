<?php

namespace CorinthianPro\Columns\Types\Media;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

/**
 * The attachment columns that can be edited: alt text and the parent post.
 */
final class MediaEditableFieldType extends MediaFieldType implements Editable {

	use EditsMedia;
}
