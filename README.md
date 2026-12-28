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


