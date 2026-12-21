<?php

namespace CorinthianPro\Columns\Types;

use Corinthian\Columns\Types\PostFieldType as BasePostFieldType;
use Corinthian\Columns\Types\SortablePostFieldType as BaseSortablePostFieldType;

defined( 'ABSPATH' ) || exit;

/**
 * Filters and edit kinds for the free plugin's settings-free post columns, by type key.
 */
final class CoreFields {

	/** @var array<string,PostFilter> */
	private static array $filters = array();

	private const EDIT_KINDS = array(
		'post.slug'           => 'slug',
		'post.status'         => 'status',
		'post.menu_order'     => 'menu_order',
		'post.template'       => 'template',
		'post.comment_status' => 'comment_status',
		'post.ping_status'    => 'ping_status',
	);

	private const FILTERED = array( 'post.id', 'post.slug', 'post.status', 'post.menu_order', 'post.comment_count', 'post.template', 'post.comment_status', 'post.ping_status', 'post.last_modified_by', 'post.attachments_count', 'post.children_count', 'post.revisions_count' );

	public static function sortable_class( string $key ): string {
		if ( isset( self::EDIT_KINDS[ $key ] ) ) {
			return EditableSortablePostFieldType::class;
		}
		return in_array( $key, self::FILTERED, true ) ? SortablePostFieldType::class : BaseSortablePostFieldType::class;
	}

	public static function plain_class( string $key ): string {
		if ( isset( self::EDIT_KINDS[ $key ] ) ) {
			return EditableFilterablePostFieldType::class;
		}
		return in_array( $key, self::FILTERED, true ) ? FilterablePostFieldType::class : BasePostFieldType::class;
	}

	public static function edit_kind( string $key ): string {
		return self::EDIT_KINDS[ $key ] ?? '';
	}

	public static function filter( string $key ): PostFilter {
		if ( ! isset( self::$filters[ $key ] ) ) {
			self::$filters[ $key ] = self::build( $key );
		}
		return self::$filters[ $key ];
	}

	private static function build( string $key ): PostFilter {
		return match ( $key ) {
			'post.id'                 => PostFilter::number( 'ID', false ),
			'post.slug'               => PostFilter::text( 'post_name' ),
			'post.status'             => PostFilter::in(
				'post_status',
				static function () {
					$options = array();
					foreach ( get_post_stati( array(), 'objects' ) as $name => $status ) {
						if ( ! in_array( $name, array( 'auto-draft', 'inherit' ), true ) ) {
							$options[ $name ] = $status->label;
						}
					}
					return $options;
				}
			),
			'post.menu_order'         => PostFilter::number( 'menu_order' ),
			'post.comment_count'      => PostFilter::number( 'comment_count' ),
			'post.template'           => PostFilter::template(),
			'post.comment_status'     => PostFilter::in( 'comment_status', self::open_closed( ... ) ),
			'post.ping_status'        => PostFilter::in( 'ping_status', self::open_closed( ... ) ),
			'post.last_modified_by'   => PostFilter::meta_users( '_edit_last' ),
			'post.attachments_count'  => PostFilter::child_count( 'attachment' ),
			'post.children_count'     => PostFilter::child_count( 'children' ),
			'post.revisions_count'    => PostFilter::child_count( 'revision' ),
			default                   => new PostFilter( static fn() => array(), static fn() => null ),
		};
	}

	/**
	 * @return array<string,string>
	 */
	private static function open_closed(): array {
		return array(
			'open'   => __( 'Open', 'corinthian-pro' ),
			'closed' => __( 'Closed', 'corinthian-pro' ),
		);
	}
}
