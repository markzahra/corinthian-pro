<?php

namespace CorinthianPro\Columns\Types\Terms;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Terms\TermFieldType as BaseTermFieldType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

class TermFieldType extends BaseTermFieldType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		switch ( $this->field ) {
			case 'id':
				return array(
					'kind' => FilterSql::NUMBER,
					'expr' => 't.term_id',
				);
			case 'post_count':
				return array(
					'kind' => FilterSql::NUMBER,
					'expr' => 'tt.count',
				);
			case 'parent':
				$options = array( '0' => __( 'None (top level)', 'corinthian-pro' ) );
				// A direct query: get_terms() would re-enter the screen's own terms_clauses filter.
				$rows = $wpdb->get_results( $wpdb->prepare( "SELECT t.term_id, t.name FROM {$wpdb->terms} t INNER JOIN {$wpdb->term_taxonomy} x ON x.term_id = t.term_id WHERE x.taxonomy = %s ORDER BY t.name LIMIT 500", $screen->subtype() ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.DirectDatabaseQuery -- See the comment above; the table names come from $wpdb.
				foreach ( (array) $rows as $row ) {
					$options[ (string) $row->term_id ] = (string) $row->name;
				}
				return array(
					'kind'    => FilterSql::ENUM,
					'expr'    => 'tt.parent',
					'options' => $options,
				);
			default:
				return array(
					'kind' => FilterSql::TEXT,
					'expr' => 't.' . $this->field,
				);
		}
	}
}
