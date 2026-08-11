# Daily Task Management System & Automation Testing

This project is a web application for managing daily tasks, built with PHP. It also includes a complete End-to-End (E2E) automated test suite to ensure the core functionalities (like creating tasks and viewing history) work correctly.

## Tech Stack
* Web App:PHP, HTML, CSS, JavaScript
* Automation Testing:Python, Playwright
* Version Control:Git, GitHub

## Automated Test Coverage
The automated script (`test_my_website.py`) performs a full user workflow:
1. Navigates through animated menus to the Daily Tasks page.
2. Fills out a dynamic task creation form using randomized data (to prevent duplicate entry errors).
3. Scopes the specific task card to update test case progress and mark it as "Done".
4. Navigates to the History page and asserts the newly created task exists in the database.

## How to Run Locally

### 1. Start the Web App
* Place the project folder in your `htdocs` directory (if using XAMPP).
* Start Apache from the XAMPP Control Panel.
* The site will be available at `http://localhost/daily-task/`.

### 2. Run the Automation Test
* Ensure Python is installed on your machine.
* Install Playwright:
  ```bash
  pip install playwright
  playwright install
  ```
* Execute the test:
  ```bash
  python test_my_website.py
  ```
```

