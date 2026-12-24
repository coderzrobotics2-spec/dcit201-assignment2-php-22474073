## Question 1: Encapsulation (Student Academic Record)

### How to run

```bash
cd q1-encapsulation
php index.php
```

### Output

```text
Name (trimmed): 'Sachey Selorm'
Student ID: '22474073'
Add DCIT 201 (85.5): true
Add UGBS 302 (64.5): true
Add MATH 101 (75): true
Score above 100: false
Duplicate DCIT 201: false
Bad course code: false
Course count: 3
Average: 75.0
Grade DCIT 201: 'A'
Grade UGBS 302: 'C'
Grade MATH 101: 'B+'
Grade for a course not added: 'N/A'
Grade for 80: 'A'
Grade for 79.5: 'B+'
Grade for 44.9: 'F'
Grade for 0: 'F'
Caught for 123: ID must be exactly 8 digits.
Caught for 2247407A: ID must be exactly 8 digits.
Caught for 224740731: ID must be exactly 8 digits.
Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

``private` controls who can access a property, while `readonly` prevents a property from being reassigned after initialization. `$studentId` is `public readonly` because other code needs to identify the student's record, but the ID must not be changed. `$scores` is `private` to prevent outside code from adding invalid scores or duplicate courses without using the validation in `addScore()`. My output confirms this: an invalid score is rejected, direct access to `$scores` is blocked, and changing `$studentId` is not allowed.



## Question 2: Inheritance (Campus Shop Products)

### How to run

```bash
cd q2-inheritance
php index.php
```

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-01
Expired Milk (FD-002) - GHS 25.00 - Expires: 2026-12-20
Fast Charger (EL-001) - GHS 150.00 - Warranty: 12 months
Samsung Galaxy (SP-001) - GHS 2500.00 - Warranty: 24 months - Storage: 256 GB
Rice expired? false
Expired food expired? true
Samsung Galaxy (SP-001) - GHS 2500.00 - Warranty: 24 months - Storage: 256 GB
Samsung Galaxy (SP-001) - GHS 2250.00 - Warranty: 24 months - Storage: 256 GB
Phone is Product? true
Phone is ElectronicItem? true
Phone parent class: ElectronicItem
Grandparent class: Product
```

### Compiler error

```text
PHP Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line 29
```

### Answer

`$name` is protected in `Product`, so `SmartPhone` can access it through inheritance. However, `$sku` is private, meaning only `Product` can access it directly. A subclass can still retrieve the SKU by calling the public `getSku()` method. The error occurs because `getSku()` is declared `final`, which prevents subclasses such as `FoodItem` from overriding it. This ensures that SKU retrieval remains consistent across all product types.
