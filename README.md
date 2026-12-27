# dcit201-assignment2-php-22450666

**Name:** Antwi Silas  

**Student ID:** 22450666  

**Repository:** https://github.com/kophy-antwi/dcit201-assignment2-php-22450666


## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```
Record for Antwi Silas (22450666)

--- Valid scores ---
DCIT 201, score 82: added
MATH 223, score 76.5: added
DCIT 203, score 63: added

--- Invalid scores ---
UGRC 210, score 105: rejected
DCIT 201, score 90: rejected
dcit205, score 70: rejected

Courses: 3
Average: 73.83

--- Grades ---
DCIT 201: A
MATH 223: B+
DCIT 203: C
UGRC 210: N/A

--- Protection checks ---
Empty name: Name cannot be empty.
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### Difference between private and readonly, and why $studentId is public readonly while $scores is private

private controls who can access a property. readonly controls whether it can be changed once it has a value. A private property can only be read or changed by code inside the class, but that code can change it as often as it likes. A readonly property is set once, from inside the class, and after that nothing can change it, not even the class's own methods.

$studentId is public readonly because other code needs to see it, for example to print it, but a student's ID should never change. Making it public means no getter is needed, and readonly stops anyone from overwriting it.

$scores is private because outside code shouldn't edit it directly. If it were public, someone could add a score of 150 or a badly formatted course code and skip the checks. Being private forces new scores through addScore(), which validates them first. It can't be readonly, because the array has to change every time a course is added.


## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```
--- Products ---
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, 6-month warranty
Galaxy A15 (EL-002) - GHS 1,800.00, 12-month warranty, 128 GB storage

--- Expiry check (2026-12-27) ---
FD-001: not expired
FD-002: expired

--- Phone after 10% discount ---
Galaxy A15 (EL-002) - GHS 1,620.00, 12-month warranty, 128 GB storage

--- Is a SmartPhone a Product? ---
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

```

### Why can SmartPhone use $this->name but not $this->sku?

$name is protected in Product, so the class and all its subclasses can use it. SmartPhone is a subclass of ElectronicItem, which is a subclass of Product, so $this->name works there.

$sku is private, so only code written inside Product can use it. A SmartPhone object still has a SKU, but the code in SmartPhone can't reach it directly. Reading $this->sku there would give an "Undefined property" warning and no value. Use $this->getSku() instead, which is public and runs inside Product.

### Trying to override getSku() in FoodItem

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\pc\Desktop\dcit201-assignment2-php-22450666\q2-inheritance\FoodItem.php on line 26

```

This error happens because getSku() is declared final in the Product class. A final method is inherited by subclasses but can't be overridden. When FoodItem tried to define its own getSku(), PHP stopped with a fatal error before any output was printed. This protects the SKU, because every product returns it in the same way.

**Note:** getSummary() is not final because the subclasses have to override it.


## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```
--- Checkout ---
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

--- Invalid mobile money number ---
Rejected: Phone number must be 10 digits starting with 0.
```

### How does checkout() give a different result for each object although its code never changes?

checkout() only knows that it receives a PaymentMethod, which promises two methods: getName() and getFee(). Each class writes those methods in its own way. When checkout() calls $method->getFee($amount), PHP looks at the object actually passed in while the program is running and runs that class's version. So the same line returns 1% for mobile money, 2.5% for a card, nothing for cash and GHS 3.50 for a bank transfer.

### What would a gift voucher need, and what would not change?

To support a gift voucher, a new class called GiftVoucher would be added that implements PaymentMethod. It would have its own getName() and getFee() methods. To use it in index.php, the file would be loaded with require_once and a GiftVoucher object would be added to the $methods array.

checkout(), the PaymentMethod interface, the Network enum, the four existing payment classes and the fee total loop would not need to change. checkout() accepts any PaymentMethod, so it works with the new class automatically.



## Question 4: Abstraction

### How to run
```
cd q4-abstraction
php index.php
```

### Output
```
--- csv export ---
Name,Lab 1,Lab 2
Ama Mensah,18,17
Kofi Boateng,15,19
Esi Owusu,20,16
Records: 3
Generated on 2026-12-27
Saved to: C:\Users\pc\Desktop\dcit201-assignment2-php-22450666\q4-abstraction/output/lab-scores.csv

--- md export ---
# DCIT 201 Lab Scores

| Name | Lab 1 | Lab 2 |
| --- | --- | --- |
| Ama Mensah | 18 | 17 |
| Kofi Boateng | 15 | 19 |
| Esi Owusu | 20 | 16 |

Records: 3

Generated on 2026-12-27
Saved to: C:\Users\pc\Desktop\dcit201-assignment2-php-22450666\q4-abstraction/output/lab-scores.md

--- Abstract class check ---
Cannot instantiate abstract class ReportExporter

```

### Why export() is final and the format methods are abstract
export() is final because it sets the steps that every report follows, and a subclass should not be able to change them. formatHeader() and formatRow() are abstract because these parts differ by format. CSV separates values with commas, while Markdown uses | characters, so each subclass must supply its own version.

### Interface, abstract class and trait
The interface, Exportable, is a contract that says what an exporter must be able to do, but not how to do it. The abstract class, ReportExporter, is the shared base for the exporters. It holds their common code, including export(), leaves the format methods to the subclasses and cannot be instantiated. The trait, Timestampable, holds reusable code for the timestamp, which any class can use without having to inherit from ReportExporter.


## Use of AI tools

I used Claude to guide me through the steps of the assignment, explain concepts and check my work.