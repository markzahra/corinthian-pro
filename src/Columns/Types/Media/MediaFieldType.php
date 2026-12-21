<?php

namespace CorinthianPro\Columns\Types\Media;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Media\MediaFieldType as BaseMediaFieldType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

class MediaFieldType extends BaseMediaFieldType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		switch ( $this->field ) {
			case 'file_name':
				return array(
					'kind' => FilterSql::TEXT,
					'meta' => array(
						'table'     => $wpdb->postmeta,
						'id_column' => 'post_id',
						'outer_id'  => "{$wpdb->posts}.ID",
						'key'       => '_wp_attached_file',
						'template'  => "SUBSTRING_INDEX(__V__, '/', -1)",
					),
				);
			case 'alt':
				return array(
					'kind' => FilterSql::TEXT,
					'meta' => array(
						'table'     => $wpdb->postmeta,
						'id_column' => 'post_id',
						'outer_id'  => "{$wpdb->posts}.ID",
						'key'       => '_wp_attachment_image_alt',
					),
				);
			case 'mime_type':
				$options = array();
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery
				foreach ( $wpdb->get_col( "SELECT DISTINCT post_mime_type FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type <> '' ORDER BY post_mime_type LIMIT 500" ) as $mime ) {
					$options[ (string) $mime ] = (string) $mime;
				}
				return array(
					'kind'    => FilterSql::ENUM,
					'expr'    => "{$wpdb->posts}.post_mime_type",
					'options' => $options,
				);
			case 'attached_to':
				return array(
					'kind' => FilterSql::TEXT,
					'expr' => "(SELECT par.post_title FROM {$wpdb->posts} par WHERE par.ID = {$wpdb->posts}.post_parent AND {$wpdb->posts}.post_parent > 0)",
				);
			default:
				return array(
					'kind' => FilterSql::TEXT,
					'expr' => "(SELECT usr.display_name FROM {$wpdb->users} usr WHERE usr.ID = {$wpdb->posts}.post_author)",
				);
		}
	}
}
