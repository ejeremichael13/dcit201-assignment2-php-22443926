# DCIT 201 Assignment 2

**Name:** Michael Onyekachi Ejere

**Student ID:** 22443926

**Repository:** https://github.com/ejeremichael13/dcit201-assignment2-php-22443926

## How to run
Open a terminal in the question's folder and run `php index.php` (PHP 8.1 or newer).

## Question 1
```
Name: Ama Mensah
Add DCIT 201: true
Add DCIT 203: true
Score above 100: false
Duplicate course: false
Bad course code: false
Courses: 2
DCIT 201 score: 82
Average: 74.75
Grade DCIT 201: A
Grade DCIT 203: C+
Grade DCIT 999: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

A private property can only be used inside its own class. A readonly property can be set once and never changed, and if it is public anyone can read it. $studentId is public and readonly because others may need to see it but it must never change. $scores is private because it must only change through addScore(), which checks the values.

## Question 2
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-30
USB-C Charger (EL-001) - GHS 80.00 | Warranty: 6 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 12 months | Storage: 128 GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 12 months | Storage: 128 GB
Phone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

SmartPhone can use $this->name because it is protected, so child classes can access it. $sku is private, so only Product can use it; children call getSku().

Error when FoodItem overrides getSku():
```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/b/Products.php on line 34
```

getSku() is declared final in Product, so a subclass cannot override it.

## Question 3
```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Invalid mobile money number
```

checkout() only calls getName() and getFee() from the PaymentMethod interface. Each class has its own version, and PHP runs the one belonging to the object passed in. To add a gift voucher, I would write a GiftVoucher class that implements PaymentMethod and create an object of it. checkout() and the other payment classes would not change.

## Question 4
```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-22

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-22

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

export() is final so every report follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format must write them differently.

The interface (Exportable) says what an exporter can do. The abstract class (ReportExporter) holds the shared code and steps. The trait (Timestampable) is a reusable method that can be added to any class.
