<?php

namespace CorinthianPro\Columns\Types\Users;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Users\UserPostCountType as BaseUserPostCountType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class UserPostCountType extends BaseUserPostCountType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::NUMBER,
			'expr' => $wpdb->prepare( "(SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_author = {$wpdb->users}.ID AND post_type = %s AND post_status = 'publish')", $this->post_type( $config ) ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		);
	}
}
