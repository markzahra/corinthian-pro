<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Editable;

defined( 'ABSPATH' ) || exit;

final class EditableSortablePostFieldType extends SortablePostFieldType implements Editable {

	use EditsPost;

	protected function edit_kind(): string {
		return CoreFields::edit_kind( $this->key() );
	}
}
