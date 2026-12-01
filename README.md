# Community Incident Reporting Website
This is the final project for our CIS-245, Intermediate Web Programming, course at the University of the Fraser Valley (Fall 2026). This project is intended to test our skills of PHP programming, the primary language of this course, in addition to the other web development knowledge we have.

**Authors**: Zack, Sukhjeet, and Vanas.

## Project Architecture
We are using a simplification of the concept of *seperation of concerns* to organize the project. Here is the structure guide:
- **public**: Includes index.php, pictures, stylesheets, html files, etc. This shouldn't contain files that are specific to different functions of the site such as authentication.
- **app**: Includes files that have specific functions that should be seperated for both better organization, and for website security.
- **database**: Includes any files related to database queries, snapshots, or test data.