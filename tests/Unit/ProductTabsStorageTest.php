<?php
/**
 * Tests for the post id guard in ProductTabs::save().
 *
 * @package Pnscripts\ProductTabs
 */

declare(strict_types=1);

namespace Pnscripts\ProductTabs\Tests\Unit;

use Brain\Monkey\Functions;
use Pnscripts\ProductTabs\Storage\ProductTabs;

final class ProductTabsStorageTest extends TestCase {

	public function test_an_id_that_cannot_be_a_post_writes_and_deletes_nothing(): void {
		Functions\expect( 'delete_post_meta' )->never();
		Functions\expect( 'update_post_meta' )->never();

		( new ProductTabs() )->save( 0, array(), array(), array() );
		( new ProductTabs() )->save( -7, array(), array(), array() );
		$this->addToAssertionCount( 1 );
	}

	public function test_a_real_id_deletes_the_empty_rows(): void {
		Functions\expect( 'delete_post_meta' )->times( 3 )->with( 42, \Mockery::type( 'string' ) );
		Functions\expect( 'update_post_meta' )->never();

		( new ProductTabs() )->save( 42, array(), array(), array() );
		$this->addToAssertionCount( 1 );
	}
}
