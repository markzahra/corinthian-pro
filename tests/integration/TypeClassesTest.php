<?php

namespace CorinthianPro\Tests;

use Corinthian\Plugin;
use CorinthianPro\Columns\Editable;
use CorinthianPro\Columns\Filterable;
use CorinthianPro\Columns\TypeClasses;
use CorinthianPro\Columns\Types\AuthorType;
use WP_UnitTestCase;

final class TypeClassesTest extends WP_UnitTestCase {

	public function test_the_free_types_are_built_from_pro_classes(): void {
		$registry = Plugin::instance()->registry;

		$this->assertInstanceOf( AuthorType::class, $registry->get( 'post.author' ) );
		$this->assertInstanceOf( Editable::class, $registry->get( 'post.slug' ) );
		$this->assertInstanceOf( Filterable::class, $registry->get( 'post.id' ) );
		$this->assertNotInstanceOf( Editable::class, $registry->get( 'post.id' ) );
		$this->assertNotInstanceOf( Filterable::class, $registry->get( 'post.guid' ) );
		$this->assertInstanceOf( Editable::class, $registry->get( 'user.email' ) );
		$this->assertNotInstanceOf( Editable::class, $registry->get( 'user.username' ) );
	}

	public function test_a_class_pro_does_not_know_is_left_alone(): void {
		$this->assertSame( \stdClass::class, TypeClasses::resolve( \stdClass::class, array() ) );
	}
}
