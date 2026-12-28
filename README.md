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

## Question 3: Polymorphism (Checkout Payment Methods)

### How to Run
```bash
php q3-polymorphism/index.php

checkout() accepts any PaymentMethod implementation and calls $method->getName() and $method->getFee($amount) without using if, switch, or instanceof. At runtime, PHP dispatches each call to the concrete object's own implementation, so MobileMoney (1% fee + 10-digit 0-prefixed validation), CardPayment (2.5% fee + last 4 digits), CashPayment (0 fee), and BankTransfer (GHS 3.50 flat fee) each return a different result while checkout() stays unchanged.

Adding a New Payment Type (e.g., Gift Voucher)
What to add: Create a new GiftVoucher class implementing PaymentMethod (with its own getName() and getFee(float $amount) logic), and include an instance of it in the payment methods array where you test/use it (such as q3-polymorphism/index.php).

What not to change: Do not modify PaymentMethod or checkout()

Question 3 Output
```
Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 4444 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected invalid mobile money number: Phone number must be 10 digits starting with 0.

## Question 4: Abstraction (Report Exporters)

### How to Run
```bash
php q4-abstraction/index.php
```

Why export() is final while formatHeader() and formatRow() are abstract
export() defines the fixed Template Method skeleton (header → rows → footer) so subclasses cannot accidentally skip or reorder the export pipeline. formatHeader() and formatRow() are abstract because each format (csv vs md) has its own syntax and must be implemented by concrete exporters.

Exportable (interface): Defines the public export contract (export(), getFileExtension()) that any exporter must satisfy, enabling saveReport() to accept any exportable type.   ReportExporter (abstract class): Shares state ($title, $date), enforces the final export() workflow, and provides default footer formatting while delegating format-specific lines to subclasses.   Timestampable (trait): Provides reusable timestamp generation (stamp()) without forcing inheritance hierarchies.

Output for Question 4
```
=== CSV EXPORT ===
"Student","Lab1","Lab2"
"Ama Mensah","18","19"
"Kojo Boateng","15","17"
"Esi Owusu","20","19"
Records: 3 | Generated on 2026-12-28
Saved to: output/lab-scores.csv

=== MARKDOWN EXPORT ===
## Lab Scores Report

| Student | Lab1 | Lab2 |
| --- | --- | --- |
| Ama Mensah | 18 | 19 |
| Kojo Boateng | 15 | 17 |
| Esi Owusu | 20 | 19 |

*Records: 3 | Generated on 2026-12-28*
Saved to: output/lab-scores.md

Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

I used AI tools to help me uunderstand some concepts i missed in class and also help in getting the php 8.6