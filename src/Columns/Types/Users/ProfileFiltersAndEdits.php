<?php

namespace CorinthianPro\Columns\Types\Users;

use Corinthian\Columns\Config;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

trait ProfileFiltersAndEdits {

	use EditsUser;
	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		$sub = $this->meta_subselect( $wpdb->usermeta, 'user_id', "{$wpdb->users}.ID", $this->field );
		if ( 'rich_editing' === $this->field ) {
			return array(
				'kind'    => FilterSql::ENUM,
				'expr'    => "IF({$sub} = 'false', 'false', 'true')",
				'options' => array(
					'true'  => __( 'Yes', 'corinthian-pro' ),
					'false' => __( 'No', 'corinthian-pro' ),
				),
			);
		}
		return array(
			'kind' => FilterSql::TEXT,
			'expr' => 'admin_color' === $this->field ? "COALESCE(NULLIF({$sub}, ''), 'fresh')" : $sub,
		);
	}
}
