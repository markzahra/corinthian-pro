<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\DateType as BaseDateType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

class DateType extends BaseDateType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::date_ops();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		return PostFilter::wrap( PostFilter::date_where( $wpdb->posts . ( 'date' === $this->field ? '.post_date' : '.post_modified' ), $op, $value ) );
	}
}
