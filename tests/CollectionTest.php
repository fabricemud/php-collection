<?php

namespace Tests;

use Fabricemud\Collection\Collection;
use PHPUnit\Framework\TestCase;
use stdClass;

class CollectionTest extends TestCase
{
    public function testCollectionClassInstancied()
    {
        $collection = new Collection([]);

        $this->assertInstanceOf(Collection::class, $collection);
    }

    public function testCollectionIsEmpty()
    {
        $collection = new Collection([]);
        $this->assertTrue($collection->isEmpty());

    }

    public function testCollectionIsNotEmpty()
    {
        $collection = new Collection([1, 2, 3]);
        $this->assertTrue(!$collection->isEmpty());
    }

    public function testCreateNewInstanceUsingNewInstanceMethod()
    {
        $collection1 = new Collection();
        $collection2 = $collection1->newInstance();

        $this->assertInstanceOf(Collection::class, $collection2);

        $this->assertFalse($collection1 === $collection2);
    }

    public function testConversionCollectionToArrayReturnValueOfItemsProperty()
    {
        $items = [1, 2, 3, new stdClass()];

        $collection = new Collection($items);

        $this->assertEquals($items, $collection->toArray());
    }

    public function testCollectionHasSomeKeyInItems()
    {
        $collection = new Collection([
            'name' => "fabrice",
            "gender" => "male",
            "work" => "Developer",
            "age" => 18,
        ]);

        $this->assertTrue($collection->has('name'));
        $this->assertTrue($collection->has('age'));
        $this->assertFalse($collection->has('password'));
    }

    public function testCollectionHasSomeValueInItems()
    {
        $collection = new Collection([
            'name' => "fabrice",
            "gender" => "male",
            "work" => "Developer",
            "age" => 18,
        ]);
        $this->assertTrue($collection->in('fabrice'));
        $this->assertTrue($collection->in('male'));
        $this->assertTrue($collection->in(18));
        $this->assertFalse($collection->in("18", true));
    }

    public function testCollectionSelectItem()
    {
        $collection = new Collection([
            'name' => "fabrice",
            "country" => "DRC",
            "continent" => "Africa",
        ]);

        $this->assertEquals("DRC", $collection->get('country'));
        $this->assertEquals("fabrice", $collection->get('name'));
        $this->assertNull($collection->get('gender'));

    }

    public function testInsertNewItemInCollectionBeforeOrAfterInstanciation()
    {
        $collection = new Collection([
            'driver' => 'mysql',
            'dbname' => 'collection',
        ]);
        $collection->set('dbusername', 'sudo');
        $before = $collection->toArray();


        $this->assertFalse($collection->has('password'));
        $this->assertFalse($collection->has('charset'));

        $collection->put('password', 'changeMe1234');
        $collection['charset'] = "utf-8";

        $after = $collection->toArray();

        $this->assertEquals([
            'driver' => 'mysql',
            'dbname' => 'collection',
            'dbusername' => 'sudo',
        ], $before);

        $this->assertNotEquals([
            'driver' => 'mysql',
            'dbname' => 'collection',
        ], $before);


        $this->assertEquals([
            'driver' => 'mysql',
            'dbname' => 'collection',
            'dbusername' => 'sudo',
            'password' => 'changeMe1234',
            'charset' => "utf-8",
        ], $after);

        $this->assertEquals([
            'password' => 'changeMe1234',
            'driver' => 'mysql',
            'charset' => "utf-8",
            'dbusername' => 'sudo',
            'dbname' => 'collection',
        ], $after);

        $this->assertNotEquals([
            'password' => 'changeMe1234',
            'charset' => 'utf-8',
        ], $after);

        $this->assertTrue($collection->has('password'));
        $this->assertTrue($collection->has('charset'));
    }

    public function testRemoveSomeItemeInCollection()
    {
        $framework = new Collection([
            "php" => "Laravel",
            "python" => "Django",
            "nodejs" => "AdonisJs",
            "ruby" => "Rails",
        ]);

        $after = $framework->toArray();

        $this->assertTrue($framework->has('python'));

        $framework->remove('python');

        $this->assertFalse($framework->has('python'));

        $actual = $framework->toArray();

        $framework->remove('vuejs');

        $this->assertEquals($actual, $framework->toArray());
    }

    public function testGetNumberOfItem()
    {
        $coll = new Collection([1, 2, 3, 5, 4, 6]);

        $this->assertEquals(6, $coll->count());
        $coll[] = 10;
        $this->assertEquals(7, $coll->count());
    }

    public function testGetKeysOfItems()
    {
        $coll = new Collection([
            "firstname" => "fabrice",
            "lastname" => "mud",
            "age" => 19,
            "human" => true,
        ]);

        $this->assertEquals(['firstname', 'lastname', 'age', 'human'], $coll->keys());

        $coll->remove('age');

        $this->assertNotEquals(['firstname', 'lastname', 'age', 'human'], $coll->keys());
        $this->assertEquals(['firstname', 'lastname', 'human'], $coll->keys());
    }


    public function testGetValuesOfItems()
    {
        $coll = new Collection([
            "firstname" => "fabrice",
            "lastname" => "mud",
            "age" => 19,
            "human" => true,
        ]);

        $this->assertEquals(['fabrice', 'mud', 19, true], $coll->values());
        $this->assertNotEquals([
            "firstname" => "fabrice",
            "lastname" => "mud",
            "age" => 19,
            "human" => true,
        ], $coll->values());

    }

}
