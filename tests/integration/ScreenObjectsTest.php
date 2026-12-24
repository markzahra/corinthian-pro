<?php

namespace CorinthianPro\Tests;

use Corinthian\Plugin;
use Corinthian\Screens\NetworkSiteScreen;
use Corinthian\Screens\NetworkUserScreen;
use Corinthian\Screens\Screen;
use Corinthian\Screens\UserScreen;
use CorinthianPro\Screens\ScreenObjects;
use WP_UnitTestCase;

/**
 * @group MultisiteTest
 */
final class ScreenObjectsTest extends WP_UnitTestCase {

	private function screen( string $key ): Screen {
		return Plugin::instance()->screens->get( $key );
	}

	private function log_in( string $role ): int {
		$id = self::factory()->user->create( array( 'role' => $role ) );
		wp_set_current_user( $id );
		return $id;
	}

	public function test_a_draft_is_readable_only_by_users_who_can_edit_it(): void {
		$draft     = self::factory()->post->create( array( 'post_status' => 'draft' ) );
		$published = self::factory()->post->create();

		$this->log_in( 'contributor' );
		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'post:post' ), $draft ) );
		$this->assertTrue( ScreenObjects::can_read( $this->screen( 'post:post' ), $published ) );

		$this->log_in( 'editor' );
		$this->assertTrue( ScreenObjects::can_read( $this->screen( 'post:post' ), $draft ) );
	}

	public function test_an_object_of_another_kind_is_refused(): void {
		$post = self::factory()->post->create();
		$tag  = self::factory()->term->create( array( 'taxonomy' => 'post_tag' ) );
		$this->log_in( 'administrator' );

		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'post:page' ), $post ) );
		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'term:category' ), $tag ) );
		$this->assertTrue( ScreenObjects::can_read( $this->screen( 'term:post_tag' ), $tag ) );
		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'post:post' ), 0 ) );
	}

	public function test_users_and_comments_need_the_list_capabilities(): void {
		$user    = self::factory()->user->create();
		$comment = self::factory()->comment->create( array( 'comment_post_ID' => self::factory()->post->create() ) );

		$this->log_in( 'subscriber' );
		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'users' ), $user ) );
		$this->assertFalse( ScreenObjects::can_read( $this->screen( 'comments' ), $comment ) );

		$this->log_in( 'administrator' );
		$this->assertTrue( ScreenObjects::can_read( $this->screen( 'users' ), $user ) );
		$this->assertTrue( ScreenObjects::can_read( $this->screen( 'comments' ), $comment ) );
	}

	/**
	 * @group ms-required
	 */
	public function test_network_screens_refuse_site_administrators(): void {
		if ( ! is_multisite() ) {
			$this->markTestSkipped( 'Needs multisite: run phpunit-multisite.xml.dist.' );
		}
		$plugin = Plugin::instance();
		$sites  = new NetworkSiteScreen( $plugin->registry, $plugin->sets );
		$users  = new NetworkUserScreen( $plugin->registry, $plugin->sets );
		$blog   = self::factory()->blog->create();

		$admin = $this->log_in( 'administrator' );
		$this->assertFalse( ScreenObjects::can_read( $sites, $blog ) );
		$this->assertFalse( ScreenObjects::can_read( $users, $admin ) );
		$this->assertTrue( ScreenObjects::can_read( new UserScreen( $plugin->registry, $plugin->sets ), $admin ), 'the single site screen still reads' );

		grant_super_admin( $admin );
		$this->assertTrue( ScreenObjects::can_read( $sites, $blog ) );
		$this->assertFalse( ScreenObjects::can_read( $sites, 99999999 ) );
		$this->assertTrue( ScreenObjects::can_read( $users, $admin ) );
	}
}
