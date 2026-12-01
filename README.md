<div align="center">

# Personal Expense Tracker

### Track. Budget. Save.

A centralized web application for smarter personal financial management.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

![Status](https://img.shields.io/badge/Status-Academic_Project-2475AC?style=flat-square)
![Course](https://img.shields.io/badge/Course-CSC_540-082B40?style=flat-square)

**Southern Connecticut State University | Fall 2026**

[Overview](#overview) •
[Features](#features) •
[Screenshots](#screenshots) •
[Technologies](#technologies) •
[Team](#team-contributions)

</div>

---

<a id="overview"></a>

## Project Overview

Personal Expense Tracker is a web-based financial management application developed as a group project for CSC 540 at Southern Connecticut State University.

The application allows users to manage daily expenses, recurring payments, monthly budgets, and savings goals through a centralized and user-friendly platform.

It provides a personalized financial dashboard and role-based access for standard users and administrators.

## Motivation

Managing personal finances can be challenging, especially when tracking everyday expenses, recurring payments, and long-term financial goals.

Our goal was to develop an accessible application that helps users:

- Understand their spending habits.
- Manage monthly budgets.
- Organize recurring payments.
- Monitor savings progress.
- Make more informed financial decisions.

---

<a id="features"></a>

## Supported Features

### User Features

| Feature                | Functionality                                        |
| ---------------------- | ---------------------------------------------------- |
| Account Management     | Registration, login, and credential management       |
| Expense Management     | Add, edit, delete, search, and filter expenses       |
| Recurring Expenses     | Manage recurring payments and payment frequencies    |
| Monthly Budgets        | Create, edit, view, and delete budgets               |
| Budget Recommendations | View recommended spending limits                     |
| Savings Goals          | Create, edit, delete, and track financial goals      |
| Financial Dashboard    | View a personalized financial overview               |
| Merchant Management    | Enter custom merchants when recording expenses       |
| Dark/Light Mode Toggle | Allows users to switch between light and dark themes |

### Administrator Features

| Feature                | Functionality                     |
| ---------------------- | --------------------------------- |
| User Management        | Search and manage user accounts   |
| Category Management    | Manage expense categories         |
| Payment Methods        | Manage available payment methods  |
| Budget Recommendations | Manage recommended budget amounts |
| Role Management        | Manage user roles                 |
| Merchant Management    | Manage merchant records           |
| Currency Management    | Manage supported currencies       |
| Account Transfers      | Manage account transfers          |

---

## Added Features During Development

| Added Feature                | Description                                                      |
| ---------------------------- | ---------------------------------------------------------------- |
| Recurring Expense Management | Track regular payments based on payment frequency                |
| Personalized Dashboard       | Display monthly expenses, budgets, remaining budget, and savings |
| Budget Editing               | Modify existing monthly budget limits                            |
| Duplicate Budget Prevention  | Prevent duplicate budgets for the same category and month        |
| Savings Progress Tracking    | Visualize progress toward financial goals                        |
| Savings Fund Management      | Add and withdraw funds from savings goals                        |
| Custom Merchant Entry        | Enter new merchants directly from the expense form               |
| Enhanced UI/UX               | Consistent styling, improved layouts, and responsive design      |

---

<a id="screenshots"></a>

## Screenshots

### Login Page

![Login Page](screenshots/login.png)

### User Dashboard

![User Dashboard](screenshots/user_dashboard.png)

### Expense Management

![Expense Management](screenshots/expenses_top.png)
![Expense Management](screenshots/expenses.png)

### Recurring Expenses

![Recurring Expenses](screenshots/recurring_expenses_top.png)
![Recurring Expenses](screenshots/recurring_expenses.png)

### Monthly Budgets

![Monthly Budgets](screenshots/budget_top.png)
![Monthly Budgets](screenshots/budget.png)

### Savings Goals

![Savings Goals](screenshots/saving_goals_top.png)
![Savings Goals](screenshots/saving_goals_top.png)

### Administrator Dashboard

![Administrator Dashboard](screenshots/admin_dashboard.png)

---

<a id="technologies"></a>

## Technologies Used

| Technology   | Purpose                           |
| ------------ | --------------------------------- |
| PHP          | Backend development               |
| MariaDB      | Relational database management    |
| HTML5        | Web page structure                |
| CSS3         | Custom styling                    |
| JavaScript   | Client-side functionality         |
| Bootstrap 5  | Responsive frontend design        |
| Apache       | Local web server                  |
| XAMPP        | Development environment           |
| phpMyAdmin   | Database administration           |
| Git & GitHub | Version control and collaboration |

---

## Project Structure

```text
csc540-project/
│
├── admin/              # Administrator pages
├── user/               # User management pages
├── guest/              # Guest access
├── css/                # Custom stylesheets
├── js/                 # JavaScript files
├── img/                # Application images
├── include/            # Shared UI components
├── php/                # Backend and authentication
├── migrations/         # Database migrations
│
├── database.sql        # Database schema
├── sample_data.sql     # Sample data
├── index.php           # Application entry point
├── EXPENSES.md         # Expense documentation
├── CSC235_README.md    # Original project documentation
└── README.md           # Project documentation
```

---

## Database Structure

The application uses a relational MariaDB database.

Its main tables include:

- Users
- Roles
- Contacts
- Credentials
- Expenses
- Recurring Expenses
- Categories
- Merchants
- Payment Methods
- Currencies
- Budgets
- Budget Recommendations
- Savings Goals

---

## Security Features

- User authentication
- Role-based access control
- Session management
- Prepared SQL statements
- Input validation
- User-specific financial records
- CSRF protection on supported forms

### Password recovery

Existing databases need the additive migration in `migrations/password_recovery.sql`. From the login page, choose **Forgot Password**, enter the username and registered email, then use the emailed code within 15 minutes. A new code can be requested after one minute.

The app uses PHP mail for delivery. Configure the host's mail transport and set `CSC540_MAIL_FROM` to a sender address it accepts. For a local classroom demo, the web server can set `CSC540_RECOVERY_OUTBOX` for `forgot_pass.php` to a private directory outside the web root. In that mode, open the newest CSC540 .eml file in that folder to read the code.

---

<a id="team-contributions"></a>

## Team Contributions

This application was developed collaboratively by three students.

| Team Member | Contributions                                                                         |
| ----------- | ------------------------------------------------------------------------------------- |
| Ryan        | Recurring expense management and additional system functionalities                    |
| Luka        | Expense management, CRUD operations, search, and filtering                            |
| Faozia      | Budget management, savings goals, financial dashboard, database updates, UI/UX design |

---

## Future Improvements

The following features and improvements are proposed for future versions of the application.

| Feature                            | Description                                                                                                                        |
| ---------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| Cloud Deployment                   | Migrate the application from a local server to a cloud server, making it accessible online.                                        |
| User Invitations and Collaboration | Allow users to invite others, communicate, and share budgeting advice to improve their financial management.                       |
| Data Export                        | Allow users to export expense and budget data to CSV or Excel files for further analysis, reporting, and printing.                 |
| Expense Titles and Descriptions    | Allow users to add custom titles and descriptions to individual expenses for better identification and organization.               |
| Yearly Expense Overview            | Provide yearly expense totals in addition to monthly category totals, giving users a broader perspective on their spending habits. |

---

## Acknowledgments

This project is based on the CSC235 Login System originally developed by Professor Joshua Connor

The original system provided the foundation for authentication, session management, database connectivity, and role-based access.

[View the original CSC235 documentation](CSC235_README.md).

[View the expense management documentation](EXPENSES.md).

## Disclaimer

This application was developed for educational purposes as part of CSC 540. It is intended for learning and demonstration purposes only and is not designed for production use.

---

<div align="center">

### Developed by CSC 540 Students

**Ye Avounabo Faozia Coulibaly**  
**Luka Hegedus**  
**Ryan Mason**

Southern Connecticut State University  
Department of Computer Science  
Fall 2026

© 2026 Personal Expense Tracker

</div>
