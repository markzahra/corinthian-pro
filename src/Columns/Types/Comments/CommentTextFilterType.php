<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Comments\CommentTextType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

/**
 * The comment text columns that can be filtered: author URL, excerpt and user agent.
 */
class CommentTextFilterType extends CommentTextType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		$column = match ( $this->field ) {
			'author_url' => 'comment_author_url',
			'excerpt'    => 'comment_content',
			default      => 'comment_agent',
		};
		return array(
			'kind' => FilterSql::TEXT,
			'expr' => "{$wpdb->comments}.{$column}",
		);
	}
}
