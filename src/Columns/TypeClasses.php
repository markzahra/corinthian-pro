<?php

namespace CorinthianPro\Columns;

use Corinthian\Columns\Types as Free;
use CorinthianPro\Columns\Types as Pro;

defined( 'ABSPATH' ) || exit;

/**
 * Swaps the free plugin's built-in column types for the Pro classes that add
 * filtering and editing to them, through the corinthian_type_class filter.
 */
final class TypeClasses {

	public static function register(): void {
		add_filter( 'corinthian_type_class', array( self::class, 'resolve' ), 10, 2 );
	}

	/**
	 * @param mixed             $type_class
	 * @param array<int, mixed> $args
	 * @return mixed
	 */
	public static function resolve( $type_class, $args ) {
		$field = is_array( $args ) && is_string( $args[0] ?? null ) ? $args[0] : '';
		$is    = static fn( string ...$fields ): bool => in_array( $field, $fields, true );

		return match ( $type_class ) {
			Free\NativeType::class                => Pro\NativeType::class,
			Free\PostMetaType::class              => Pro\PostMetaType::class,
			Free\SortablePostFieldType::class     => Pro\CoreFields::sortable_class( $field ),
			Free\PostFieldType::class             => Pro\CoreFields::plain_class( $field ),
			Free\DateType::class                  => $is( 'date' ) ? Pro\PublishedDateType::class : Pro\DateType::class,
			Free\AuthorType::class                => Pro\AuthorType::class,
			Free\TaxonomyType::class              => Pro\TaxonomyType::class,
			Free\PostFormatType::class            => Pro\PostFormatType::class,
			Free\StickyType::class                => Pro\StickyType::class,
			Free\ParentType::class                => Pro\ParentType::class,
			Free\WordCountType::class             => Pro\WordCountType::class,
			Free\ReadingTimeType::class           => Pro\ReadingTimeType::class,
			Free\ExcerptType::class               => Pro\ExcerptType::class,
			Free\FeaturedImageType::class         => Pro\FeaturedImageType::class,
			Free\HasFeaturedImageType::class      => Pro\HasFeaturedImageType::class,
			Free\Users\UserFieldType::class       => $is( 'display_name', 'email', 'website' ) ? Pro\Users\UserEditableFieldType::class : Pro\Users\UserFieldType::class,
			Free\Users\UserProfileType::class     => Pro\Users\UserProfileType::class,
			Free\Users\UserNameMetaType::class    => Pro\Users\UserNameMetaType::class,
			Free\Users\UserMetaType::class        => Pro\Users\UserMetaType::class,
			Free\Users\UserLastLoginType::class   => Pro\Users\UserLastLoginType::class,
			Free\Users\UserDateType::class        => Pro\Users\UserDateType::class,
			Free\Users\UserRolesType::class       => Pro\Users\UserRolesType::class,
			Free\Users\UserPostCountType::class   => Pro\Users\UserPostCountType::class,
			Free\Users\UserCommentCountType::class => Pro\Users\UserCommentCountType::class,
			Free\Comments\CommentDateType::class  => Pro\Comments\CommentDateType::class,
			Free\Comments\CommentPostTitleType::class => Pro\Comments\CommentPostTitleType::class,
			Free\Comments\CommentMetaType::class  => Pro\Comments\CommentMetaType::class,
			Free\Comments\CommentFieldType::class => $is( 'author', 'author_email', 'status' ) ? Pro\Comments\CommentEditableFieldType::class : Pro\Comments\CommentFieldType::class,
			Free\Comments\CommentTextType::class  => match ( true ) {
				$is( 'user_agent' )            => Pro\Comments\CommentTextFilterType::class,
				$is( 'author_url', 'excerpt' ) => Pro\Comments\CommentEditableTextType::class,
				default                        => $type_class,
			},
			Free\Terms\TermMetaType::class        => Pro\Terms\TermMetaType::class,
			Free\Terms\TermFieldType::class       => $is( 'name', 'slug', 'parent' ) ? Pro\Terms\TermEditableFieldType::class : Pro\Terms\TermFieldType::class,
			Free\Terms\TermTextType::class        => $is( 'description' ) ? Pro\Terms\TermDescriptionFilterType::class : $type_class,
			Free\Media\MediaFieldType::class      => $is( 'alt', 'attached_to' ) ? Pro\Media\MediaEditableFieldType::class : Pro\Media\MediaFieldType::class,
			Free\Media\MediaMetricType::class     => Pro\Media\MediaMetricType::class,
			Free\Media\MediaDetailType::class     => match ( true ) {
				$is( 'caption', 'description' ) => Pro\Media\MediaEditableDetailType::class,
				$is( 'featured_count' )         => Pro\Media\MediaDetailFilterType::class,
				default                         => $type_class,
			},
			Free\Sites\SiteNameType::class        => Pro\Sites\SiteNameType::class,
			Free\Sites\SiteMetaType::class        => Pro\Sites\SiteMetaType::class,
			Free\Sites\SiteFieldType::class       => Pro\Sites\SiteFieldType::class,
			Free\Sites\SiteDateType::class        => Pro\Sites\SiteDateType::class,
			Free\Sites\SiteFlagType::class        => $is( 'public', 'archived' ) ? Pro\Sites\SiteEditableFlagType::class : Pro\Sites\SiteFlagType::class,
			default                                => $type_class,
		};
	}
}
