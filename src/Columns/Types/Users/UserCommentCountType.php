<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Users\UserCommentCountType as BaseUserCommentCountType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class UserCommentCountType extends BaseUserCommentCountType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::NUMBER,
			'expr' => "(SELECT COUNT(*) FROM {$wpdb->comments} WHERE user_id = {$wpdb->users}.ID AND comment_approved = '1')",
		);
	}
}
