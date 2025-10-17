# Sorted Linked List

**Sorted Linked List** is a PHP library that implements a simple sorted linked list for integers or strings.  
The list maintains elements in ascending order and provides methods for inserting, deleting, searching, and displaying values.

---

## Features

- Insert integers or strings in sorted order.
- Delete values from the list.
- Search for values.
- Check if a value exists in the list.
- Display the list as a string.
- Type-safe: all values in the list must be of the same type.

---

## Requirements

- PHP >= 8.2
- Composer (for installation in projects)

---

## Installation

You can install it directly from GitHub using Composer.

1. Add the repository to your project's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/DarthPavel/sorted-linked-list.git"
        }
    ],
    "require": {
        "pavelsholokh/sorted-linked-list": "dev-main"
    }
}
```

2. Run Composer to install:
```bash
composer update
```

3. Usage:
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Pavelsholokh\SortedLinkedList\SortedLinkedList;

$list = new SortedLinkedList();

// Adding values
$list->insert(10);
$list->insert(5);
$list->insert(15);

// Displaying values
echo "List: " . $list->display() . PHP_EOL;

// Check if the value exists in the list
$valueToCheck = 10;
if ($list->isInList($valueToCheck)) {
    echo "Value $valueToCheck exists in the list." . PHP_EOL;
} else {
    echo "Value $valueToCheck does not exist." . PHP_EOL;
}

// Searching for a value
$node = $list->search(10);

// Delete a value
$list->delete(10);
echo "After deletion: " . $list->display() . PHP_EOL;
```