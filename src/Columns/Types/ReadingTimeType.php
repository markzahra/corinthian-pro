<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\ReadingTimeType as BaseReadingTimeType;
use Corinthian\Columns\Types\WordCountMeta;
use Corinthian\Screens\Screen;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class ReadingTimeType extends BaseReadingTimeType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return PostFilter::number_ops( true );
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		$wpm  = max( 1, (int) $config->setting( 'words_per_minute', 200 ) );
		$join = $wpdb->prepare( " LEFT JOIN {$wpdb->postmeta} AS {$alias} ON ({$alias}.post_id = {$wpdb->posts}.ID AND {$alias}.meta_key = %s)", WordCountMeta::KEY ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$w    = "CAST({$alias}.meta_value AS UNSIGNED)";
		// Minutes are ceil(words / wpm), so each minute value is a word range.
		$span = static fn( int $from, int $to ): string => $wpdb->prepare( "({$w} > %d AND {$w} <= %d)", ( $from - 1 ) * $wpm, $to * $wpm ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$min  = is_scalar( $value ) && is_numeric( $value ) ? (int) $value : 0;
		$both = is_array( $value ) && 2 === count( $value ) && is_numeric( $value[0] ) && is_numeric( $value[1] ) && min( $value ) >= 1;

		$where = match ( $op ) {
			'empty'   => "({$alias}.meta_value IS NULL OR {$w} = 0)",
			'eq'      => $min >= 1 ? $span( $min, $min ) : null,
			'neq'     => $min >= 1 ? "({$alias}.meta_value IS NULL OR NOT " . $span( $min, $min ) . ')' : null,
			'gt'      => $min >= 1 ? $wpdb->prepare( "{$w} > %d", $min * $wpm ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'lt'      => $min >= 1 ? $wpdb->prepare( "({$w} > 0 AND {$w} <= %d)", ( $min - 1 ) * $wpm ) : null, // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'between' => $both ? $span( (int) min( $value ), (int) max( $value ) ) : null,
			default   => null,
		};
		return null === $where ? null : array(
			'join'  => $join,
			'where' => $where,
		);
	}
}
