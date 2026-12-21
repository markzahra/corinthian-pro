<?php

namespace CorinthianPro\Columns\Types\Media;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

/**
 * The attachment detail columns that can be edited: caption and description.
 */
final class MediaEditableDetailType extends MediaDetailFilterType implements Editable {

	use EditsMedia;
}
