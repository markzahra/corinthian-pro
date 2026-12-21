<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Comments\CommentPostTitleType as BaseCommentPostTitleType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class CommentPostTitleType extends BaseCommentPostTitleType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::TEXT,
			'expr' => "(SELECT pp.post_title FROM {$wpdb->posts} pp WHERE pp.ID = {$wpdb->comments}.comment_post_ID)",
		);
	}
}
