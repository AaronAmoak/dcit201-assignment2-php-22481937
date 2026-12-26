# DCIT 201 Assignment 2 — PHP

This repository contains the PHP solutions for DCIT 201 Assignment 2.

**Student name:** Amoak Aaron  
**Student ID:** 22481937  
**Public repository:** <https://github.com/AaronAmoak/dcit201-assignment2-php-22481937>

## Requirements

Install PHP 8.1 or later. PHP 8.1 is recommended because the assignment uses backed enums, constructor property promotion, readonly properties, match expressions, interfaces, traits, and abstract classes.

Check the installation:

```bash
php --version
```

Git is optional for running the programs, but it is required for cloning the repository and pushing later work.

## Clone the repository

```bash
git clone https://github.com/AaronAmoak/dcit201-assignment2-php-22481937.git
cd dcit201-assignment2-php-22481937
```

You can also select **Code → Download ZIP** on GitHub, extract the archive, and open a terminal in the extracted directory.

## PHP file conventions

Each question is kept in its own folder and has an `index.php` entry point. Run commands from the repository root unless a command says otherwise.

The examples below assume that the PHP classes are stored beside `index.php` in the corresponding question folder. If the implementation uses multiple files, include them from `index.php` with `require_once`, or pass all source files to PHP when appropriate.

## Run Question 1 — Student Academic Record

Question 1 demonstrates encapsulation with the `StudentRecord` class.

```bash
cd question1-encapsulation
php -l index.php
php index.php
cd ..
```

`php -l` checks the file for syntax errors without executing it. `php index.php` runs the test program.

The test program should show valid scores being added, invalid scores being rejected, duplicate courses being rejected, malformed course codes being rejected, the average, and several grades. It should also use `try/catch` to demonstrate rejection of an empty name, external access to private `$scores`, and reassignment of readonly `$studentId`.

### Expected Question 1 output

Replace the placeholder below with the complete output from `php question1-encapsulation/index.php`:

```text
Name: Amoak Aaron
Valid DCIT 201 score added: true
Valid MATH 101 score added: true
Score above 100 rejected: false
Duplicate course rejected: false
Bad course code rejected: false
Course count: 2
Average: 78.00
DCIT 201 grade: A
MATH 101 grade: B
Unknown course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### Question 1 README answer

`private` controls visibility. A private property can only be accessed inside the class that declares it. `readonly` controls reassignment. A readonly property can be assigned during object construction, but it cannot be changed afterward. The public readonly `$studentId` is visible because callers may need to identify a record, but it cannot be changed because changing an ID would associate the record with the wrong student. The private `$scores` array is kept inside the class so every score passes through validation and outside code cannot insert, replace, or remove scores directly.

## Run Question 2 — Campus Shop Products

Question 2 demonstrates inheritance with `Product`, `FoodItem`, `ElectronicItem`, and `SmartPhone`.

```bash
cd question2-inheritance
php -l index.php
php index.php
cd ..
```

The test program should create two food items, an electronic item, and a smartphone. It should print summaries, check expiry dates, apply a discount to the phone, and use `instanceof` and `get_parent_class()` to show the inheritance relationships.

`SmartPhone` can use `$this->name` because `name` is protected in `Product`, so subclasses can access it. It cannot use `$this->sku` because `sku` is private in `Product`. Private data must be accessed through a public or protected method such as `getSku()`.

`getSku()` is declared final, so attempting to override it in `FoodItem` should produce a fatal error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The exact wording can vary by PHP version. Do not leave the invalid override in the final runnable program. Record the error separately in the README if required by the lecturer.

### Expected Question 2 output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2025-12-31
Milk 1L (FD-002) - GHS 18.50 - Expires: 2027-01-15
Wireless Headphones (EL-001) - GHS 450.00 - Warranty: 12 months
Campus Smartphone (PH-001) - GHS 2500.00 - Warranty: 24 months - Storage: 128 GB
Expired food: true
Fresh food expired: false
Discounted phone: Campus Smartphone (PH-001) - GHS 2250.00 - Warranty: 24 months - Storage: 128 GB
SmartPhone is Product: true
SmartPhone parent: ElectronicItem
SmartPhone SKU through getter: PH-001
```

### Question 2 README answer

Add the final explanation of protected versus private access and paste the actual final-method error produced by the PHP version used for testing.

## Run Question 3 — Checkout Payment Methods

Question 3 demonstrates polymorphism through the `PaymentMethod` interface and the `checkout()` function.

```bash
cd question3-polymorphism
php -l index.php
php index.php
cd ..
```

The test program should create one mobile-money payment, card payment, cash payment, and bank transfer in an array. It should call `checkout()` for GHS 200, print each result, total the fees, and catch an invalid mobile-money number.

`checkout()` does not need to know the concrete class. It receives a `PaymentMethod`, calls `getName()` and `getFee()`, and each object supplies its own implementation. The same checkout code therefore produces different fees and names for different objects.

To support a gift voucher, add a new class that implements `PaymentMethod` and define its `getName()` and `getFee()` methods. The existing `checkout()` function and the existing payment classes do not need to change. This is the benefit of depending on the interface rather than checking concrete types with `if`, `switch`, or `instanceof`.

### Expected Question 3 output

```text
Mobile Money (MTN, 024****567): Amount GHS 200.00, Fee GHS 2.00, Total GHS 202.00
Card (****1111): Amount GHS 200.00, Fee GHS 5.00, Total GHS 205.00
Cash: Amount GHS 200.00, Fee GHS 0.00, Total GHS 200.00
Bank Transfer (GCB Bank): Amount GHS 200.00, Fee GHS 3.50, Total GHS 203.50
Total fees: GHS 10.50
Invalid mobile money rejected: Phone number must be 10 digits starting with 0.
```

### Question 3 README answer

Add the actual output and the explanation of how the interface enables polymorphism. State how a gift-voucher class would be added without changing `checkout()`.

## Run Question 4 — Report Exporters

Question 4 demonstrates an interface, a trait, an abstract class, and two concrete exporters.

```bash
cd question4-abstraction
php -l index.php
php index.php
cd ..
```

The test program should create at least three rows of student scores, export them as CSV and Markdown, print both results, and save both files in the `output` folder.

If the implementation creates files with relative paths, run it from the question folder so that the files appear at:

```text
question4-abstraction/output/<basename>.csv
question4-abstraction/output/<basename>.md
```

The final submission should commit the generated files in the `output` folder as required by the assignment.

`export()` is final because the abstract class owns the fixed export sequence: create the header, format each row, and create the footer. Subclasses should customize formatting through `formatHeader()` and `formatRow()`, which are abstract because CSV and Markdown need different output. The interface defines the public contract, the abstract class shares the common algorithm and state, and the trait supplies reusable timestamp behavior.

### Expected Question 4 output

```text
CSV EXPORT
Student,DCIT 201,MATH 101
Amoak Aaron,82,74
Ama Mensah,91,88
Kojo Addo,67,79
Records: 3
Generated on 2026-12-26
MARKDOWN EXPORT
# Lab Scores

| Student | DCIT 201 | MATH 101 |
| --- | --- | --- |
| Amoak Aaron | 82 | 74 |
| Ama Mensah | 91 | 88 |
| Kojo Addo | 67 | 79 |
Records: 3
Generated on 2026-12-26
Saved CSV: question4-abstraction/output/lab-scores.csv
Saved Markdown: question4-abstraction/output/lab-scores.md
Abstract ReportExporter rejected: Cannot instantiate abstract class ReportExporter
```

### Question 4 README answer

Add the actual exporter output and the explanation of the interface, abstract class, trait, final method, and abstract formatting methods.

## Syntax-check all PHP files

From the repository root, run:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

On Windows PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Every file should report `No syntax errors detected`.

## Run a question through PHP's built-in server

The command-line scripts do not need a web server. If browser output is preferred, start PHP's built-in development server from a question folder:

```bash
cd question1-encapsulation
php -S localhost:8000
```

Open <http://localhost:8000/index.php> in a browser. Press `Ctrl+C` in the terminal to stop the server. Use a different port if `8000` is already in use.

## Common errors

### `php: command not found`

Install PHP and ensure the PHP executable is on the system `PATH`. Confirm the installation with `php --version`.

### `Parse error`

Check the reported file and line number. PHP 8.1 or later is required for the backed enum syntax used in Question 3.

### `Class not found`

Ensure the class file is included with `require_once`, check the file name and class name, and run the command from the correct question directory.

### Permission denied while saving a report

Run the script from the question folder and make sure the process can create the `output` directory. Do not use elevated permissions unless the operating system specifically requires them.

### A final method cannot be overridden

This is expected when testing the Question 2 requirement. Remove the invalid override before running the final version of the program.

## Commit and push changes

Commit each meaningful part of the assignment separately:

```bash
git status
git add question1-encapsulation
 git commit -m "Q1: add student academic record"
git push origin main
```

Suggested commit messages include:

```text
Q1: add student academic record
Q1: add record validation tests
Q2: add campus shop product inheritance
Q3: add checkout payment polymorphism
Q4: add report exporter abstraction
```

The assignment requires at least five commits. Commit work as it is completed instead of combining the whole assignment into one final commit.

## Final submission checklist

Before submitting, confirm that:

- The repository is public.
- `README.md` is at the repository top level.
- Your full name and student ID are present.
- All four question folders are present.
- Each question runs with the commands documented above.
- The README contains the actual output of every question.
- Every “In your README” question has been answered.
- The Question 4 generated files are committed in its `output` folder.
- The README accurately states whether AI tools were used and how.
- There are at least five clear commits.
- The downloaded ZIP contains `README.md` and all four question folders.

## AI-tool statement

AI assistance was used to create the initial repository README and explain PHP compilation, syntax checking, and execution commands. The PHP source code, test output, and final assignment answers should be reviewed and verified by the student before submission. Update this statement if additional AI assistance is used.
