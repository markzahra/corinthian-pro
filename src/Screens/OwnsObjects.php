<?php

namespace CorinthianPro\Screens;

defined( 'ABSPATH' ) || exit;

/**
 * A list screen whose rows aren't posts, users, comments, terms or sites (WooCommerce
 * orders in their own tables, for example), so it answers for its own objects.
 */
interface OwnsObjects {

	public function user_can_read( int $id ): bool;

	public function can_edit_object( int $id ): bool;

	/**
	 * Ids matching compiled filter SQL, optionally limited to $within.
	 *
	 * @param array{join:string,where:string} $sql
	 * @param list<int>|null                  $within
	 * @return list<int>|null
	 */
	public function query_ids( array $sql, ?array $within, int $limit ): ?array;
}
