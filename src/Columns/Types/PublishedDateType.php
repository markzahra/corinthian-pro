<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

final class PublishedDateType extends DateType implements Editable {

	use EditsPost;

	protected function edit_kind(): string {
		return 'date';
	}
}
