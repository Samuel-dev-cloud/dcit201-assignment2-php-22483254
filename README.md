# dcit201-assignment2-php-22483254
My assignment 2 php
Adu-Boahen Samuel
22483254
Link to my public repository 
https://github.com/Samuel-dev-cloud/dcit201-assignment2-php-22483254.git

## Encapsulation: `private` vs `readonly`

- **`private` (visibility):** Restricts access to a property so it can only be read or written from inside the class itself. External code cannot inspect  it.
- **`readonly` (immutability after initialization):** Allows a property to be initialized once  and prevents reassignment afterward. In PHP, `readonly` properties must be typed and are commonly paired with `public` for safe read-only external access.

### Why `$studentId` is `public readonly` and `$scores` is `private`

- **`$studentId` (`public readonly`):** The faculty office needs to read a student's ID without  getters, while guaranteeing it can never be altered after the record is created.
- **`$scores` (`private`):** Course scores must be validated before entering the record, and callers shouldn't be able to overwrite or wipe the entire map directly. Keeping `$scores` `private` forces all changes through `addScore()`.

### Question 1: Encapsulation (`StudentRecord`)
```bash
php q1-encapsulation/index.php
```

Question one output
Student: Ama Mensah (ID: 22486294)
array(1) {
  ["add DCIT 201 (85.0)"]=>
  bool(true)
}
array(1) {
  ["add STAT 201 (72.5)"]=>
  bool(true)
}
array(1) {
  ["add MATH 205 (58.0)"]=>
  bool(true)
}
array(1) {
  ["add >100 (105.0)"]=>
  bool(false)
}
array(1) {
  ["add duplicate DCIT 201"]=>
  bool(false)
}
array(1) {
  ["add bad code (dcit201)"]=>
  bool(false)
}
Courses: 3
Average: 71.83
Grade DCIT 201: A
Grade STAT 201: B
Grade CSCD 201 (missing): N/A
Empty name rejected: Student name cannot be empty.
$scores access blocked: Cannot access private property StudentRecord::$scores
$studentId mutation blocked: Cannot modify readonly property StudentRecord::$studentId

## How to Run Each Question

Make sure **PHP 8.x** is installed and available in your PATH (`php -v`). From the root folder of this repository (`dcit201-assignment2-php-22483254`), run:

## Question 2: Inheritance (Campus Shop Products)

### How to Run
```bash
php q2-inheritance/index.php
```

## Question 2 output
Fresh Milk 1L (FD-010) - GHS 28.00 | Expires: 2026-11-15
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Campus Kettle (EL-104) - GHS 210.00 | Warranty: 12 months
Pixel 9a (SP-302) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

--- Expiry Checks (today: 2026-12-28) ---
FD-010 expired? true
FD-001 expired? false

--- Discount on SmartPhone (10%) ---
Pixel 9a (SP-302) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

--- Inheritance Checks ---
bool(true)
bool(true)
bool(true)
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product

### Why `SmartPhone` can use `$this->name` but not `$this->sku`
- **`$this->name` (`protected`):** Promoted as `protected string $name` on `Product`, so it is accessible inside `Product` and any subclass in its inheritance chain (`FoodItem`, `ElectronicItem`, and `SmartPhone`).
- **`$this->sku` (`private`):** Promoted as `private string $sku` on `Product`, so PHP restricts access strictly to `Product` itself. `SmartPhone` (and `ElectronicItem` / `FoodItem`) cannot read or write `$this->sku` directly and must go through `getSku()` instead.

### Overriding `getSku()` in `FoodItem`
Temporarily adding an override of `getSku()` inside `FoodItem`:

```php
public function getSku(): string
{
    return 'OVERRIDE-SKU';
}


and running php q2-inheritance/index.php produces
Fatal error: Cannot override final method Product::getSku()