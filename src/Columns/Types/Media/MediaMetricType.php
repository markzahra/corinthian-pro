<?php

namespace CorinthianPro\Columns\Types\Media;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Media\MediaMeta;
use Corinthian\Columns\Types\Media\MediaMetricType as BaseMediaMetricType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class MediaMetricType extends BaseMediaMetricType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		return array(
			'kind' => FilterSql::NUMBER,
			'meta' => array(
				'table'     => $wpdb->postmeta,
				'id_column' => 'post_id',
				'outer_id'  => "{$wpdb->posts}.ID",
				'key'       => self::KEYS[ $this->field ],
			),
		);
	}

	protected function before_filter(): void {
		MediaMeta::backfill();
	}
}
