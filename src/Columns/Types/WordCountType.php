<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\WordCountMeta;
use Corinthian\Columns\Types\WordCountType as BaseWordCountType;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class WordCountType extends BaseWordCountType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::number_ops( true );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$where = PostFilter::number_where( "CAST({$alias}.meta_value AS UNSIGNED)", $op, $value );
		return null === $where ? null : array(
			'join'  => $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} AS {$alias} ON ({$alias}.post_id = {$wpdb->posts}.ID AND {$alias}.meta_key = %s)", WordCountMeta::KEY ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'where' => $where,
		);
	}
}
