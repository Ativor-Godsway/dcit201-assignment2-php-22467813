# DCIT 201 Assignment 2

Name: Ativor Godsway Kwabla

Student ID: 22467813

Repository link: https://github.com/Ativor-Godsway/dcit201-assignment2-php-22467813

## How to run

You need PHP 8.1 or above. Open the folder of the question in the terminal and run php index.php

Q1 is in q1-encapsulation

Q2 is in q2-inheritance

Q3 is in q3-polymorphism

Q4 is in q4-abstraction

## Question 1

Output:

```
Student: Ama Mensah (22467813)
Average with no scores: 0

Adding scores:
DCIT 201, 82: added
DCIT 203, 76.5: added
MATH 223, 58: added
STAT 201, 40: added

Scores that should be rejected:
Above 100: rejected
Below 0: rejected
Duplicate course: rejected
Bad course code: rejected

Courses: 4
Average: 64.13
DCIT 201 score: 82

Grades:
DCIT 201: A
DCIT 203: B+
MATH 223: D+
STAT 201: F
DCIT 299: N/A

Errors that should be caught:
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

Private means only the class itself can read or change the property. Readonly means the property gets its value once and cannot be changed after that, but it can still be read.

$studentId is public and readonly because other code needs to see the ID, but nobody should change it. $scores is private because scores must only be added through addScore(), which checks them first. It cannot be readonly because we keep adding new scores to it.

## Question 2

Output:

```
Products:
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-10
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Tecno Spark (SP-001) - GHS 2000.00, 24 months warranty, 128GB storage

Expired on 2026-12-25?
Rice: no
Milk: yes

Phone after 10% discount:
Tecno Spark (SP-001) - GHS 1800.00, 24 months warranty, 128GB storage
SKU: SP-001, price: 1800
150% discount: Discount must be from 0 to 100

Is a SmartPhone a Product?
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

SmartPhone can use $this->name because name is protected, so subclasses can use it. It cannot use $this->sku because sku is private, so only Product can use it. SmartPhone has to call getSku() to get it.

Error when I try to override getSku() in FoodItem:

```
Fatal error: Cannot override final method Product::getSku() in /Users/macbookpro/Desktop/dcit201-assignment2-php-22467813/q2-inheritance/FoodItem.php on line 33
```

This happens because getSku() is final in Product. A subclass can use a final method but it cannot override it.

## Question 3

Output:

```
Amount: GHS 200.00, Method: MTN Mobile Money (0241234567), Fee: GHS 2.00, Total: GHS 202.00
Amount: GHS 200.00, Method: Card ending in 1111, Fee: GHS 5.00, Total: GHS 205.00
Amount: GHS 200.00, Method: Cash, Fee: GHS 0.00, Total: GHS 200.00
Amount: GHS 200.00, Method: Bank Transfer (GCB Bank), Fee: GHS 3.50, Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid number: Phone number must be 10 digits starting with 0
```

checkout() only calls getName() and getFee(). Every payment class has its own version of these two methods, so PHP runs the one that belongs to the object that was passed in. That is why the result changes but the code in checkout() does not.

To support a gift voucher, I would add a new class GiftVoucher that implements PaymentMethod and has its own getName() and getFee(). I would not change checkout(), the interface or the other payment classes.

## Question 4

Output:

```
CSV:
ID,Name,Score
10000001,Ama Mensah,82
10000002,Kofi Boateng,67
10000003,Efua Addo,74
Records: 3, Generated on 2026-12-25

Markdown:
# Lab 1 Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 82 |
| 10000002 | Kofi Boateng | 67 |
| 10000003 | Efua Addo | 74 |

Records: 3, Generated on 2026-12-25

Saved files:
output/lab1-scores.csv
output/lab1-scores.md

Errors that should be caught:
Cannot instantiate abstract class ReportExporter
There are no rows to export
```

export() is final because the steps must always be the same: header, rows, then footer. formatHeader() and formatRow() are abstract because each format writes them differently, so each exporter must have its own.

The interface Exportable only says which methods an exporter must have. saveReport() depends on it, so it can save any type of report. The abstract class ReportExporter has the code that the exporters share, like the title, the date and export(). The trait Timestampable has the small stamp() method, which any other class can also use even if it is not an exporter.

## AI use

Yes, I used Claude to help understand some concepts and also debug my code when I got stuck. Claude was also used to restucture this README to make it more visually appealing.
