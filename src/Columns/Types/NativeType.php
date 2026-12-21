<?php

namespace CorinthianPro\Columns\Types;

use CorinthianPro\Columns\Filterable;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\NativeType as BaseNativeType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

final class NativeType extends BaseNativeType implements Filterable {

	public function filter_operators( Config $config, Screen $screen ): array {
		return $this->filters_title( $config, $screen ) ? PostFilter::text_ops() : array();
	}

	public function filter_condition( Config $config, string $op, mixed $value, Screen $screen, string $alias ): ?array {
		global $wpdb;
		return $this->filters_title( $config, $screen ) ? PostFilter::wrap( PostFilter::text_where( "{$wpdb->posts}.post_title", $op, $value ) ) : null;
	}

	private function filters_title( Config $config, Screen $screen ): bool {
		return 'post' === $screen->object_type() && 'title' === $config->setting( 'key' );
	}
}
