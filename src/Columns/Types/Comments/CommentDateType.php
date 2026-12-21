<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Comments\CommentDateType as BaseCommentDateType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class CommentDateType extends BaseCommentDateType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::DATE,
			'expr' => "{$wpdb->comments}.comment_date_gmt",
		);
	}
}
