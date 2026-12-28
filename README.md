
# DCIT 201 Assignment 2 – PHP

## Student Information

- **Name:** Abdul Samed Yusif
- **Student ID:** 22471421
- **Course:** DCIT 201 – Programming I

## GitHub Repository

[View my GitHub repository](https://github.com/Yusif1844/dcit201-assignment2-php-22471421)

## Assignment Overview

This assignment demonstrates the four major Object-Oriented Programming (OOP) concepts in PHP.

### Question 1: Encapsulation

Folder: `q1-encapsulation`

This question demonstrates encapsulation using the `StudentRecord` class.

The class protects student scores using a private property and provides public methods to add scores, calculate averages, and determine grades.

**How to run:**

```bash
cd q1-encapsulation
php index.php
```

**Program Output:**

Paste the actual output from running the program here.

**Explanation:**

A private property can only be accessed directly from within its class. This protects the scores from being changed or accessed directly outside the class.

The student ID is public readonly because it should be accessible but must not be changed after the object is created.

The scores are private because they should only be managed through the class methods.

---

### Question 2: Inheritance

Folder: `q2-inheritance`

This question demonstrates inheritance using a parent class called `Product` and child classes called `FoodItem`, `ElectronicItem`, and `SmartPhone`.

The child classes inherit properties and methods from their parent classes.

**How to run:**

```bash
cd q2-inheritance
php index.php
```


## Program Outputs

### Question 1: Encapsulation

```text
===== STUDENT ACADEMIC RECORD =====
Student ID: 22471421
Student Name: Abdul Samed Yusif

===== ADDING VALID SCORES =====
bool(true)
bool(true)
bool(true)

===== TESTING INVALID SCORE =====
bool(false)

===== TESTING DUPLICATE COURSE =====
bool(false)

===== TESTING BAD COURSE CODE =====
bool(false)

===== ACADEMIC SUMMARY =====
Number of courses: 3
Average score: 76

===== COURSE GRADES =====
DCIT 201 Score: 85
DCIT 201 Grade: A
MATH 121 Grade: B+
STAT 111 Grade: C+
Unknown Course Grade: N/A

===== TESTING NAME VALIDATION =====
Error: Name cannot be empty.

===== TESTING PRIVATE PROPERTY =====
Error: Cannot access private scores.

===== TESTING READONLY PROPERTY =====
Error: Cannot change readonly student ID.

===== TESTING INVALID STUDENT ID =====
Error: Student ID must be exactly 8 digits.

===== END OF TESTING =====
```

### Question 2: Inheritance

```text
===== PRODUCT SUMMARIES =====
Milk (FD001) - GHS 25.00 | Expiry Date: 2025-10-15
Rice (FD002) - GHS 100.00 | Expiry Date: 2027-06-20
Laptop (EL001) - GHS 5000.00 | Warranty: 24 months
Samsung Galaxy (SP001) - GHS 3500.00 | Warranty: 12 months | Storage: 256 GB

===== FOOD EXPIRY CHECK =====
Milk expired: bool(true)
Rice expired: bool(false)

===== APPLYING DISCOUNT =====
Original phone price: GHS 3500
Phone price after 10% discount: GHS 3150

===== INHERITANCE CHECK =====
bool(true)
SmartPhone parent class: ElectronicItem

===== END OF TESTING =====
```

### Question 3: Polymorphism

```text
===== CHECKOUT PAYMENTS =====
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

===== TOTAL FEES =====
Total fees collected: GHS 10.50

===== TESTING INVALID PHONE NUMBER =====
Error: Phone number must be 10 digits starting with 0.

===== END OF TESTING =====
```

### Question 4: Abstraction

```text
===== CSV REPORT =====
Name,DCIT 201,MATH 121,STAT 111
Abdul Samed Yusif,85,78,72
Ahmed Ibrahim,90,82,88
Mariam Ali,76,80,84
Total records: 3
Generated on 2026-12-29

===== MARKDOWN REPORT =====
# Student Academic Report

| Name | DCIT 201 | MATH 121 | STAT 111 |
| --- | --- | --- | --- |
| Abdul Samed Yusif | 85 | 78 | 72 |
| Ahmed Ibrahim | 90 | 82 | 88 |
| Mariam Ali | 76 | 80 | 84 |
Total records: 3
Generated on 2026-12-29

===== SAVING REPORTS =====
CSV report saved to: output/student_scores.csv
Markdown report saved to: output/student_scores.md

===== TESTING ABSTRACT CLASS =====
Error: Cannot create an object from an abstract class.

===== END OF TESTING =====
```

**Explanation:**

The `SmartPhone` class can access `$this->name` because the property is protected in the parent class.

However, it cannot directly access `$this->sku` because that property is private. Private properties can only be accessed directly inside the class where they are declared.

Trying to override the final `getSku()` method in `FoodItem` produces an error because final methods cannot be overridden by child classes.

**Note:** The assignment instructions request that `getSummary()` be both final and overridden in child classes. These requirements conflict. In this implementation, `getSummary()` is not final so that the child classes can override it.

---

### Question 3: Polymorphism

Folder: `q3-polymorphism`

This question demonstrates polymorphism using the `PaymentMethod` interface.

The payment classes are:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

Each class implements the same interface but provides its own payment name and fee calculation.

**How to run:**

```bash
cd q3-polymorphism
php index.php
```

**Program Output:**

Paste the actual output from running the program here.

**Explanation:**

Polymorphism allows different classes to respond to the same method call in different ways.

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. It does not need to identify the specific payment class.

To add a Gift Voucher payment method, I would create a new class that implements `PaymentMethod` and provides the required methods. The existing `checkout()` function would not need to change.

---

### Question 4: Abstraction

Folder: `q4-abstraction`

This question demonstrates abstraction using an interface, an abstract class, and a trait.

The assignment creates two report exporters:

- `CsvExporter`
- `MarkdownExporter`

Both exporters follow the same general export process but format their reports differently.

**How to run:**

```bash
cd q4-abstraction
php index.php
```

**Program Output:**

Paste the actual output from running the program here.

**Generated Files:**

The program saves the reports in the `output` folder:

- `output/student_scores.csv`
- `output/student_scores.md`

**Explanation:**

The `export()` method is final because the general export process should remain the same for every exporter.

The `formatHeader()` and `formatRow()` methods are abstract because each exporter must provide its own formatting.

**Difference between an interface, abstract class, and trait:**

- **Interface:** Defines methods that a class must implement.
- **Abstract class:** Provides a common structure and can contain both completed and abstract methods.
- **Trait:** Allows reusable methods to be shared among different classes.

---

## How to Run the Assignment

PHP 8.1 or later is required.

Open PowerShell in the main project folder and run each question separately:

```bash
cd q1-encapsulation
php index.php
```

Return to the main project folder before running the next question:

```bash
cd ..
cd q2-inheritance
php index.php
```

Repeat the same process for Questions 3 and 4.

## AI Usage Statement

I used ChatGPT as a learning and development assistant to help me understand PHP concepts, interpret the assignment requirements, and develop and review parts of my code.

I reviewed the code and used the explanations to improve my understanding of Object-Oriented Programming in PHP.
