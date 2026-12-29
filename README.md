# dcit201-assignment2-php-22480163
OOP in PHP

**Name:** Egyir, Samuela Akosua Twumwaa

**ID:** 22480163

**Repository Link:**
https://github.com/KryoScripts/dcit201-assignment2-php-22480163.git


# How to Run each question

Clone repository to local machine. 

Open a terminal in the main project folder. 

Go into each question folder

Then in the terminal, use the command {

    php index.php

}

to run it.



# Output for each question

**Q1: ENCAPSULATION**

=== VALID SCORES ===

bool(true)

bool(true)

bool(true)

<br>

=== INVALID SCORES ===

bool(false)

bool(false)

bool(false)

<br>

=== STUDENT DETAILS ===

Name: Cirrus Do

Student ID: 22440001

Course count: 3

Average: 74.67

<br> 

=== GRADES ===

DCIT 201: A

DCIT 203: B+

DCIT 207: C

DCIT 999: N/A

<br> 

=== EMPTY NAME TEST ===

Invalid name: Name cannot be empty.

<br>

=== PRIVATE SCORES TEST ===

Private scores: Cannot access private property StudentRecord::$scores

<br>

=== READONLY STUDENT ID TEST ===

Error: Cannot modify readonly property StudentRecord::$studentId

<br><br>



**Q2: INHERITANCE**

=== PRODUCT SUMMARIES ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-12-31

Fresh Milk (FD-002) - GHS 45.00 | Expiry Date: 2027-06-30

Dell Laptop (EL-001) - GHS 4500.00 | Warranty: 24

Samsung Galaxy (SP-001) - GHS 2000.00 | Warranty: 12 | Storage: 256GB

<br>

=== EXPIRY TESTS ===

Rice expired: bool(true)

Milk expired: bool(false)

<br>

=== SMARTPHONE DISCOUNT ===

Samsung Galaxy (SP-001) - GHS 1800.00 | Warranty: 12 | Storage: 256GB

<br>

=== INHERITANCE TESTS ===

bool(true)

Parent class: ElectronicItem

<br><br>


**Q3: POLYMORPHISM**


=== CHECKOUT TESTS ===

Amount: GHS 200.00 | Method: Mobile Money (MTN - 024****567) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Method: Card Payment (****5678) | Fee: GHS 5.00 | Total: GHS 205.00

Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00

Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

<br>

=== INVALID MOBILE MONEY TEST ===

Invalid number provided: Phone number must be 10 digits starting with 0.

<br><br>


**Q4: ABSTRACTION**

=== CSV REPORT ===

StudentID, Name, DCIT201

22440001, Cirrus Do, 90

22440002, Saoirse Lang, 70

22440003, Robert Smith, 55

Records: 3, Generated on 2026-12-28

<br>

=== MARKDOWN REPORT ===

Lab Scores Report

| StudentID | Name | DCIT201 |

| --- | --- | --- |

| 22440001 | Cirrus Do | 90 |

| 22440002 | Saoirse Lang | 70 |

| 22440003 | Robert Smith | 55 |

**Records:** 3 | Generated on 2026-12-28

<br>

=== SAVE REPORTS ===

CSV saved to: output/student_scores.csv

Markdown saved to: output/student_scores.md

<br>

=== ABSTRACT CLASS TEST ===

Caught error: Cannot instantiate abstract class ReportExporter





# README Answers

**Q1: ENCAPSULATION**

The difference between the **private** and **readonly** keywords is **private** controls access to a property declared in a class, while **readonly** controls the modification of a property's value after it has been initialized.

Student ID is public and readonly because other classes need to read it but the value must remain unchanged after creation, and the scores are private to prevent any unauthorized modification of academic records.

<br>

**Q2: INHERITANCE**

SmartPhone can use $this->name but not $this->sku because the property $name has a protected access modifier, which allows access to superclass and their subclasses, but the property $sku has the private access modifier; it can only be accessed within the class it has been declared in.

public function getSku(): string

{ 

    return "Food SKU";
    
}

The final keyword prevents subclasses from overriding the method; protecting original implementation.

<br>

**Q3: POLYMORPHISM**

The checkout() function accepts a PaymenthMethod Interface rather than a specific payment class. This enables each payment class to implement the methods in the interface differently even though the code stays the same.

To support a gift voucher, I would add a new class called GiftVoucher, have it implement the PaymentMethod Interface and define its own methods obtained from the Interface. I will not change the checkout function or existing payment classes.

<br>

**Q4: ABSTRACTION**

Export() is final because it defines the export process that should remain consistent across all the report exporters. FormatHeader() and formatRow() are abstract because CSV and Markdown require different formatting. It enables the subclasses to implement the required format of the methods.

The interface Exportable defines the methods that every exporter must implement.

The abstract class ReportExporter provides shared properties and functionality, including the export process and footer formatting. It also defines abstract methods that subclasses must implement.

The Timestampable trait provides reusable functionality for generating timestamps. It allows the stamp() method to be reused without requiring a separate inheritance relationship.




# AI Declaration
I declare that AI tools(Claude, ChatGPT) were used as learning assistants during the assignment. They were used to generate sample twin code to learn syntax, understand code logic line by line, aid in resolving code errors and clarify instructions as needed. 
