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