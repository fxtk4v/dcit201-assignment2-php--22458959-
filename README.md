# dcit201-assignment2-php--22458959-


Kweku Agyemfra Boateng 
22458959

link to public repository: https://github.com/fxtk4v/dcit201-assignment2-php--22458959-


Q1: ENCAPSULATION
copy of output;

DCIT 201: Added
DCIT 203: Added
DCIT 203: Rejected
DCIT 201: Rejected
Dcit207: Rejected

Average Score: 86.25

DCIT 201 Grade: A

DCIT 203 Grade: A
DCIT 299 Grade: N/A

No name entered!Error: Enter a name


-private controls who can access a property and a private property can only be read or modified from inside the class that declares it. Trying to read or write it from outside throws an Error. While readonly controls whether a property can be changed after initialization.

-$studentId is `public readonly` bacause a student ID is an identifier that external code often needs to read directly so making it `public` avoids boilerplate, but once a `StudentRecord` is created and validated as 8 digits, the ID should never change. Making it `readonly` guarantees immutability for the lifetime of the object. But, $scores is `private` bacause scores are an internal collection that must grow and change as courses are added, so `readonly` would not work and making $scores `private` forces all changes through `addScore()`, ensuring every course code matches the required format so callers use methods like `getScore()`, `getCourseCount()`, `getAverage()`, and `getGrade()`.


Q2: INHERITANCE
copy of output;
FD-442 expired: Yes
FD-172 expired: No

Even Skimmed Milk 1L (FD-442) - GHS60.00 | Expires: 2026-12-20
Nestle Milo 800g (FD-172) - GHS105.00 | Expires: 2027-06-01

Blender (EL-201) - GHS350.00 | Warranty: 12 months
Samsung Galaxy S25 (SP-718) - GHS14000.00 | Warranty: 24 months | Storage: 256GB


SmartPhone after 25% discount:
Samsung Galaxy S25 (SP-718) - GHS10500.00 | Warranty: 24 months | Storage: 256GB

$smartPhone instanceof Product: true
$smartPhone instanceof ElectronicItem: true
get_parent_class($smartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product

-SmartPhone can use $this->name because the visibility for $name is `protected`, which can be accessed ONLY by the parentclass subclasses and SmartPhone is a subclass of Product. But the visibility set for $this->sku is `private`, which means $sku is accessible only in the parentclass.

copy of getSku() override error;
Fatal error: Cannot override final method Product::getSku() in C:\Users\kweku\dcit201-assignment2-php--22458959-\q2-inheritance\FoodItem.php on line 35

-PHP throws this fatal error because getSku() is declared with the `final` keyword in Product. Which means subclasses like FoodItem still inherit and can call it, but they cannot override or redefine it. 


Q3: POLYMORPHISM
copy of output;
Method: Mobile Money (MTN - 0557082333) | Amount: GHS200.00 | Fee: GHS2.00 | Total: GHS202.00
Method: Card (********4517) | Amount: GHS200.00 | Fee: GHS5.00 | Total: GHS205.00
Method: Cash | Amount: GHS200.00 | Fee: GHS0.00 | Total: GHS200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS200.00 | Fee: GHS3.50 | Total: GHS203.50

Total Fees: GHS10.50


Invalid phone error: Invalid phone number


-checkout() gives a different result for each object because of polymorphism. Its parameter is typed as the `PaymentMethod` interface rather than a specific class, so checkout() only calls `$method->getName()` and `$method->getFee($amount)` without using `if`, `switch`, or `instanceof`. At runtime, PHP looks at the actual class of the object passed in and runs that class's own implementation, so the exact same function code produces different results for each object.

-To support a new PaymentMethod such as GiftVoucher, you would create a class, GiftVoucher implements PaymentMethod containing its required properties like $voucherCode and its own implementations of getName() and getFee(float $amount). 


Q4: ABSTRACTION
copy of output;

--- CSV Export ---

StudentID,Name,Course,Score
22458959,"Kweku Boateng","DCIT 201",88
22459012,"Ama Mensah","DCIT 203",92
22459104,"Kojo Osei","DCIT 207",76
Records: 3 | Generated on 2026-12-29

Saved to: C:\Users\kweku\dcit201-assignment2-php--22458959-\q4-abstraction/output/student-scores.csv

--- Markdown Export ---
# Student Scores Report

| StudentID | Name | Course | Score |
| --- | --- | --- | --- |
| 22458959 | Kweku Boateng | DCIT 201 | 88 |
| 22459012 | Ama Mensah | DCIT 203 | 92 |
| 22459104 | Kojo Osei | DCIT 207 | 76 |

Records: 3 | Generated on 2026-12-29

Saved to: C:\Users\kweku\dcit201-assignment2-php--22458959-\q4-abstraction/output/student-scores.md

Instantiation error: Cannot instantiate abstract class ReportExporter

-`export()` is `final` because it controls the fixed overall structure of every report (building the header from the first row's keys, formatting each row, and adding the footer with the record count and timestamp). Making it `final` prevents subclasses from overriding it and skipping steps or changing that sequence. On the other hand, `formatHeader()` and `formatRow()` are `abstract` because the exact formatting depends on the output format (`CsvExporter` separates values with commas, while `MarkdownExporter` outputs a `#` heading and a Markdown table). Making them `abstract` forces every subclass to provide its own implementation for those steps. This is the Template Method pattern.

-An interface, an abstract class, and a trait each play a different role in `q4-abstraction`:
  - `Exportable` (interface) defines a pure contract with no properties or method bodies—only what a class must provide (`export()` and `getFileExtension()`). It lets functions like `saveReport(Exportable $e, ...)` accept any compatible exporter regardless of its class hierarchy, and a class can implement multiple interfaces.
  - `ReportExporter` (abstract class) is a shared base blueprint that holds common state (`$title`, `$date`), a constructor, concrete shared methods (`formatFooter()` and `final public function export()`), and abstract methods (`formatHeader()`, `formatRow()`) that subclasses must fill in. It cannot be instantiated directly, and a class can only extend one parent class.
  - `Timestampable` (trait) provides reusable helper code (`stamp(string $date)`) that can be mixed into any class with `use`, allowing unrelated classes to share behavior without inheriting from the same parent class. A trait cannot be instantiated on its own, and a class can use multiple traits.



I used Claude while doing this assignment. I used it to:
-explain what some questions were asking
-explain PHP concepts such as arrays, interfaces, traits, abstract classes and exceptions
-find and fix errors in my code