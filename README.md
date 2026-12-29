# dcit201-assignment2-php-22480163
OOP in PHP

**Name:** Egyir, Samuela Akosua Twumwaa

**ID:** 22480163

**Repository Link:**
https://github.com/KryoScripts/dcit201-assignment2-php-22480163.git



# Output for each question

**Q1**

=== VALID SCORES ===

bool(true)

bool(true)

bool(true)



**Q2**

=== PRODUCT SUMMARIES ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-12-31

Fresh Milk (FD-002) - GHS 45.00 | Expiry Date: 2027-06-30

Dell Laptop (EL-001) - GHS 4500.00 | Warranty: 24

Samsung Galaxy (SP-001) - GHS 2000.00 | Warranty: 12 | Storage: 256GB



=== EXPIRY TESTS ===

Rice expired: bool(true)

Milk expired: bool(false)


=== SMARTPHONE DISCOUNT ===

Samsung Galaxy (SP-001) - GHS 1800.00 | Warranty: 12 | Storage: 256GB


=== INHERITANCE TESTS ===

bool(true)

Parent class: ElectronicItem


**Q3**

**Q4**



# README Answers

**Q1**

The difference between the **private** and **readonly** keywords is **private** controls access to a property declared in a class, while **readonly** controls the modification of a property's value after it has been initialized.

Student ID is public and readonly because other classes need to read it but the value must remain unchanged after creation, and the scores are private to prevent any unauthorized modification of academic records.


**Q2**

SmartPhone can use $this->name but not $this->sku because the property $name has a protected access modifier, which allows access to superclass and their subclasses, but the property $sku has the private access modifier; it can only be accessed within the class it has been declared in.

Attempt to Override getSku() in FoodItem


**Q3**

The checkout() function accepts a PaymenthMethod Interface rather than a specific payment class. This enables each payment class to implement the methods in the interface differently even though the code stays the same.

To support a gift voucher, I would add a new class called GiftVoucher, have it implement the PaymentMethod Interface and define its own methods obtained from the Interface. I will not change the checkout function or existing payment classes.


**Q4**

Export() is final because it defines the export process that should remain consistent across all the report exporters. FormatHeader() and formatRow() are abstract because CSV and Markdown require different formatting. It enables the subclasses to implement the required format of the methods.




# AI Declaration
I declare that AI tools(Claude, ChatGPT) were used as learning assistants during the assignment. They were used to generate sample twin code to learn syntax, understand code logic line by line, aid in resolving code errors and clarify instructions as needed. 
