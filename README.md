# Backend Development Practicals

Complete Diploma CSE backend practical collection covering PHP, Python, and Java across all existing syllabus topic folders.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![Python](https://img.shields.io/badge/Python-3776AB?style=flat-square&logo=python&logoColor=white)
![Java](https://img.shields.io/badge/Java-ED8B00?style=flat-square&logo=openjdk&logoColor=white)

**Contents:** [Languages & Coverage](#languages--coverage) · [Topics & Subtopics](#topics--subtopics) · [How to Run](#how-to-run) · [Sample Output](#sample-output)

---

## Languages & Coverage

| Technology | Topic Folder | Covered Leaf Topics | Key Focus |
| :--- | :--- | :---: | :--- |
| **PHP** | `PHP/` | `28 / 28` (+ root & form starters) | Syntax, arrays, GET/POST forms, cookies, sessions, MySQLi prepared statements |
| **Python** | `PYTHON DEVELOPMENT/` | `89 / 89` (+ starter practical) | Basics, control flow, functions, collections, OOP, file I/O, exception handling |
| **Java** | `JAVA PROGRAMMING/` | `104 / 104` (+ starter practical) | Basics, arrays, OOP, inheritance, interfaces, packages, streams, collections, threads, AWT |

*(Preserved starter file in `Node.js/read-students.js` remains untouched.)*

## Topics & Subtopics

**PHP (`PHP/`)**
- Basics & Control: `Executing-PHP-Documents/`, `Accessing-PHP-Through-Web-Servers/`, `Combining-HTML-and-PHP/`, `PHP-Syntax/`, `PHP-Variables/`, `PHP-Constants/`, `PHP-Data-Types/`, `PHP/Addition.php`, `PHP/EvenOrOdd.php`, `PHP/Factorial.php`, `PHP/BasicFunctions.php`
- Arrays & Strings: `PHP-Arrays/` (`Indexed-Arrays/`, `Associative-Arrays/`, `Multidimensional-Arrays/`), `String-Manipulation-Functions/`
- Forms & State: `PHP-Form-Handling/` (`HTML-Form-Integration/`, `GET-Method/`, `POST-Method/`, `04-/`, `05-`), `Query-Strings/`, `Cookies/`, `Sessions/`
- Database Integration: `PHP-and-MySQL/` (`Database-Connection/`, `Inserting-Records/`, `Retrieving-Records/`, `Updating-Records/`, `Deleting-Records/`, `CRUD-Application/`)

**Python (`PYTHON DEVELOPMENT/`)**
- `01-Python-Basics/` (`02`–`10` + `student_marks.py`), `02-Control-Statements/` (`01`–`11`), `03-Python-Functions/` (`01`–`10`), `04-Strings/` (`01`–`05`), `05-Lists/` (`01`–`06`), `06-Tuples/` (`01`–`03`), `07-Sets/` (`01`–`06`), `08-Dictionaries/` (`01`–`05`), `09-Arrays/` (`01`–`02`), `10-Object-Oriented-Programming/` (`01`–`14`), `11-File-Handling/` (`01`–`08`), `12-Exception-Handling/` (`01`–`10`)

**Java (`JAVA PROGRAMMING/`)**
- `01-Java-Basics/` (`01`–`08` + `GradeCalculator.java`), `02-Arrays/` (`01`–`02`), `03-Control-Statements/` (`01`–`05`), `04-Classes-and-Objects/` (`01`–`13`), `05-Inheritance-and-Overriding/` (`01`–`06`), `06-Abstract-Classes-and-Interfaces/` (`01`–`04`), `07-Packages/` (`01`–`05`), `08-Input-Output-Streams/` (`01`–`08`), `09-Collections-Framework/` (`01`–`09`), `10-Exception-Handling/` (`01`–`09`), `11-Multithreading/` (`01`–`09`), `12-Applets/` (`01`–`02`), `13-Graphics/` (`01`–`09`), `14-AWT/` (`01`–`02`), `15-Event-Handling/` (`01`–`06`), `16-AWT-Controls/` (`01`–`07`)

## How to Run

1. **PHP:** Serve `PHP/` locally using PHP (`php -S localhost:8000`) or XAMPP `htdocs` and open the page URL in a browser.
2. **Python:** Run any practical directly:
   ```bash
   python "PYTHON DEVELOPMENT/01-Python-Basics/student_marks.py"
   ```
3. **Java:** Compile and run any practical:
   ```bash
   javac "JAVA PROGRAMMING/01-Java-Basics/GradeCalculator.java"
   java -cp "JAVA PROGRAMMING/01-Java-Basics" GradeCalculator
   ```

## Sample Output

```text
Marks: [75, 88, 92, 68, 80]
Total: 403
Average: 80.6
```
