<?php

namespace CorinthianPro\Columns\Types\Comments;

use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\Types\Users\FilterSql;
use CorinthianPro\Columns\Types\Users\FiltersField;
use Corinthian\Columns\Config;
use Corinthian\Columns\Types\Comments\CommentFieldType as BaseCommentFieldType;
use Corinthian\Screens\Screen;

defined( 'ABSPATH' ) || exit;

class CommentFieldType extends BaseCommentFieldType implements Filterable {

	use FiltersField;

	protected function filter_spec( Config $config, Screen $screen ): ?array {
		global $wpdb;
		$expr = "{$wpdb->comments}." . self::COLUMNS[ $this->field ];
		switch ( $this->field ) {
			case 'id':
				return array(
					'kind' => FilterSql::NUMBER,
					'expr' => $expr,
				);
			case 'status':
				return array(
					'kind'    => FilterSql::ENUM,
					'expr'    => $expr,
					'options' => array(
						'approved'   => __( 'Approved', 'corinthian-pro' ),
						'unapproved' => __( 'Pending', 'corinthian-pro' ),
						'spam'       => __( 'Spam', 'corinthian-pro' ),
						'trash'      => __( 'Trash', 'corinthian-pro' ),
					),
					'map'     => array(
						'approved'   => array( '1' ),
						'unapproved' => array( '0' ),
						'spam'       => array( 'spam' ),
						'trash'      => array( 'trash', 'post-trashed' ),
					),
				);
			case 'type':
				$options = array(
					'comment'   => __( 'Comment', 'corinthian-pro' ),
					'pingback'  => __( 'Pingback', 'corinthian-pro' ),
					'trackback' => __( 'Trackback', 'corinthian-pro' ),
				);
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$present = $wpdb->get_col( "SELECT DISTINCT comment_type FROM {$wpdb->comments} WHERE comment_type NOT IN ('', 'comment', 'pingback', 'trackback') ORDER BY comment_type LIMIT 100" );
				foreach ( $present as $type ) {
					$options[ (string) $type ] = (string) $type;
				}
				return array(
					'kind'    => FilterSql::ENUM,
					'expr'    => $expr,
					'options' => $options,
					'map'     => array( 'comment' => array( 'comment', '' ) ),
				);
			default:
				return array(
					'kind' => FilterSql::TEXT,
					'expr' => $expr,
				);
		}
	}
}
