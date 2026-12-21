<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\FilterOptions;
use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\MetaFiltersAndEdits;
use Corinthian\Columns\Types\Comments\CommentMetaType as BaseCommentMetaType;

defined( 'ABSPATH' ) || exit;

final class CommentMetaType extends BaseCommentMetaType implements Filterable, FilterOptions, Editable {

	use MetaFiltersAndEdits;
}
