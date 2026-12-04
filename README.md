# Collection php

Maninpulation des données sous forme de collection

```php
$collection = new Collection();
$collection->has('name'); // false
$collection->isEmpty(); // true

$collection->put('name', 'fabrice');
$collection->isEmpty(); // false
$collection->has('name'); // true
$collection->count(); // 1

$collection['birthyear'] = 2000;

$collection->get('birthyear', 2010);  // 2000
$collection->get('age');  // null
$collection->get('age', 20);  // 20

$collection->toArray(); // return (array)
```