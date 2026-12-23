# CodeVault — Developer Snippet Manager
A 10-page software engineering web project using HTML, CSS, JavaScript, PHP and MySQL/MariaDB on XAMPP.

## 1. Installation on Windows (XAMPP)
1. Install XAMPP if you don't already have it; use a version with PHP 8.0 or newer and PDO MySQL enabled.
2. Extract the ZIP. Copy the **CodeVault** folder to `C:\xampp\htdocs\CodeVault` (or the htdocs directory of your XAMPP installation). Make sure index.php is directly inside CodeVault rather than inside a second CodeVault folder.
3. Launch XAMPP Control Panel. Start **Apache** and **MySQL**.
4. In your web browser, open `http://localhost/phpmyadmin/`. Click Import, choose `database.sql` from the project, and click Import/Go. The script creates the codevault database with three tables.
5. Open `http://localhost/CodeVault/`. You will be redirected to Sign in; choose Create an account. Tick the sample-snippets option to populate the dashboard immediately.
6. Log in and test the features. Code and data persist in MySQL across sessions.

**Database defaults:** host 127.0.0.1, port 3306, database codevault, username root, blank password. For different XAMPP credentials or port, edit includes/config.php. If Apache uses another port, include it in the URL (e.g. http://localhost:8080/CodeVault/). Do not open PHP files by double-clicking them.

## 2. Ten user-facing pages
| File | Purpose |
|---|---|
| index.php | Dashboard, statistics, recent snippets, language breakdown |
| snippets.php | Browse/search/filter/sort snippets |
| add.php | Create code snippet |
| snippet.php | View source code, copy it, favorite or delete |
| edit.php | Edit an existing snippet |
| favorites.php | Browse favorited snippets |
| categories.php | Create/read/rename/delete categories |
| login.php | Account sign-in |
| register.php | Account registration with optional sample data |
| profile.php | Update profile details and password |

logout.php is an action endpoint, not an additional content page.

## 3. CRUD operations
- Create: add.php inserts snippets; categories.php inserts collections.
- Read: index.php, snippets.php, favorites.php and snippet.php select data from MySQL.
- Update: edit.php updates snippet content, and favorite actions update the favorite field. categories.php renames collections; profile.php updates account settings.
- Delete: snippet.php deletes snippets; categories.php deletes categories (their snippets are preserved and become uncategorized).

## 4. End-to-end connection
Browser -> HTML form or link -> Apache/PHP -> parameterized PDO query -> MySQL -> PHP renders HTML -> Browser.
JavaScript adds syntax coloring, copy-to-clipboard, light/dark theme persistence, mobile navigation and delete confirmation. CSS provides responsive styling. The PHP backend performs authentication, validation, authorization and database operations. The project does not execute stored snippets or require an AI API or external JavaScript library.

## 5. Database relationships
users (1) -> (many) categories
users (1) -> (many) snippets
categories (1) -> (many) snippets (optional relationship)
Each account has an isolated private library. Code is displayed as escaped text. Passwords are hashed; forms that modify data use CSRF tokens; SQL queries use prepared statements.

## 6. Manual acceptance testing on XAMPP
1. Register a fresh account; verify sample snippets appear if selected.
2. Log out and sign in with the new email/password; test an incorrect password.
3. Add a new category, then create a snippet under it.
4. Search for the snippet by title and filter by language and category.
5. View the full source, copy it and paste into a text editor.
6. Edit title/description/code; verify changes appear on the detail page after saving.
7. Favorite the snippet; ensure it appears in Favorites. Remove favorite and check again.
8. Rename the category, then delete it; verify the snippet remains and is uncategorized.
9. Delete the snippet and reload to verify it is removed.
10. Register a second account and verify the first account's snippets cannot be accessed, including by manually changing an ID in the URL.
11. Update profile and password; log out and sign in using the new credentials.
12. Test the mobile layout and color theme switch.
13. Open phpMyAdmin > codevault and confirm users, categories and snippets contain the expected rows.

## 7. Scope and limitations
This is a local academic project. It does not implement team sharing, execution of code, cloud sync, public publishing, password recovery, email verification or production login rate limiting. Before internet deployment, configure HTTPS, a dedicated database account, deployment secrets and additional production security controls. Never store real API keys or other secrets in snippets. The syntax highlighting is intentionally lightweight, not a complete language parser.
## 👨‍💻 About the Developer

**Name:** Bilal Shah  
**University:** HITEC University, Taxila  
**Department:** Software Engineering  
**Project:** CodeVault – Developer Snippet Manager  

### Connect With Me

- **LinkedIn:** [Bilal Shah](https://linkedin.com/in/bilal-shah-5a9533425/)
- **GitHub:** [bilalshahali055-eng](https://github.com/bilalshahali055-eng)

### About This Project

CodeVault is a student project developed as part of my Software Engineering learning journey at HITEC University. It is designed to help developers save, organize, search, and manage their code snippets efficiently.

This project helped me improve my practical skills in PHP, MySQL, HTML, CSS, JavaScript, and web application development.

**Thank you for visiting my project!**
