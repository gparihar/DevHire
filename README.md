# DevHire

A full-stack job and internship recruitment platform built with CodeIgniter 4, PHP, MySQL and Bootstrap.

## 🚀 Live Demo

Coming soon.

## 📌 About

DevHire is a role-based recruitment platform designed to connect students with companies offering jobs and internships.

The platform provides separate dashboards and workflows for Students, Companies and Administrators.

## ✨ Features

### 👨‍🎓 Student

- Student registration and authentication
- Student dashboard
- Browse available jobs
- Search and filter jobs
- View job details
- Apply for jobs
- Track applications
- Manage profile
- Upload resume
- View uploaded resume

### 🏢 Company

- Company registration
- Company profile management
- Admin approval workflow
- Create jobs
- Edit jobs
- Delete jobs
- View applications
- Manage recruitment activity

### 👨‍💼 Admin

- Admin authentication
- Dashboard statistics
- Manage students
- Manage companies
- Approve companies
- Disable companies
- Manage jobs
- Manage applications

## 🔐 Security

- Role-based authorization
- CSRF protection
- Password hashing
- Server-side validation
- Resume file validation
- MIME-type validation
- File size restrictions
- IDOR protection
- Database foreign keys
- Unique student profile constraints
- XSS-safe output escaping
- Parameterized database queries

## 🛠️ Tech Stack

- PHP
- CodeIgniter 4
- MySQL
- Bootstrap 5
- JavaScript
- HTML5
- CSS3
- Git
- GitHub

## 📂 Project Structure

```text
app/
├── Config/
├── Controllers/
├── Database/
│   ├── Migrations/
│   └── Seeds/
├── Filters/
├── Models/
└── Views/

public/
├── uploads/
└── index.php

tests/

writable/

composer.json
composer.lock
spark
````

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/gparihar/DevHire.git
cd DevHire
```

### 2. Install dependencies

Make sure Composer is installed on your computer.

Then run:

```bash
composer install
```

### 3. Configure the environment

Create a `.env` file in the project root and configure your local database settings.

Example:

```env
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = devhire
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

Make sure the database name, username, password and port match your local MySQL configuration.

> **Note:** Never commit your `.env` file to GitHub because it may contain sensitive configuration values.

### 4. Create the database

Create a MySQL database named:

```text
devhire
```

Make sure your MySQL server is running.

### 5. Run database migrations

From the project root, run:

```bash
php spark migrate
```

This will create the required database tables and relationships.

### 6. Start the development server

Run:

```bash
php spark serve
```

Open the application in your browser:

```text
http://localhost:8080
```

## 🗄️ Database

DevHire uses MySQL as its relational database.

The main entities are:

* Users
* Students
* Companies
* Jobs
* Applications

Database migrations are located in:

```text
app/Database/Migrations/
```

The database includes relationships and integrity constraints such as:

* Student-to-user foreign key relationship
* Unique student `user_id`
* Cascading foreign key behavior
* Company-to-user relationship
* Job-to-company relationship
* Application-to-student relationship
* Application-to-job relationship

## 🔑 User Roles

| Role    | Description                                       |
| ------- | ------------------------------------------------- |
| Student | Browse jobs, apply for jobs and manage profile    |
| Company | Create jobs and manage applications               |
| Admin   | Manage students, companies, jobs and applications |

## 🔄 Application Workflow

### Student Workflow

```text
Student
   │
   ▼
Browse Jobs
   │
   ▼
View Job Details
   │
   ▼
Apply for Job
   │
   ▼
Company Reviews Application
   │
   ▼
Application Status
```

### Company Workflow

```text
Company Registration
        │
        ▼
     Pending
        │
        ▼
Admin Reviews Company
        │
   ┌────┴────┐
   ▼         ▼
Approved   Disabled
   │
   ▼
Create Jobs
   │
   ▼
Receive Applications
```

## 🛡️ Authorization

DevHire uses role-based access control to protect different areas of the application.

### Student

```text
/student/*
```

### Company

```text
/company/*
```

### Admin

```text
/admin/*
```

Unauthorized users are redirected to the appropriate dashboard.

Companies must be approved by an administrator before they can post jobs.

Only active jobs from approved companies are available to students.

## 📄 Resume Upload

Student resumes are restricted to:

* PDF files only
* Maximum file size of 2 MB
* PDF MIME-type validation
* Randomized filenames

Uploaded resumes are stored in:

```text
public/uploads/resumes/
```

## 🧪 Testing

Run the CodeIgniter test suite with:

```bash
php spark test
```

PHP syntax can also be checked with:

```bash
php -l path/to/file.php
```

## 💡 Project Highlights

DevHire was developed with a focus on:

* Role-based access control
* Secure authentication
* Job and application workflows
* Company approval and moderation
* Secure file uploads
* Database integrity
* MVC architecture
* Server-side validation
* Responsive user interfaces
* Security-focused development

## 📸 Screenshots

Screenshots of the Student, Company and Admin dashboards will be added here.

## 🔮 Future Improvements

* Email notifications
* Password reset functionality
* Advanced job search
* Resume preview
* Company analytics
* Student application notifications
* Cloud file storage
* Production deployment
* Custom domain
* Automated email communication

## 👨‍💻 Author

**Gaurav Parihar**

Frontend / Full-Stack Developer

* GitHub: [https://github.com/gparihar](https://github.com/gparihar)
* LinkedIn: Add your LinkedIn profile here

## 📜 License

This project is licensed under the MIT License.

```

**This is the complete README.** The Installation section is already attached between **Project Structure** and **Database**, and all code blocks are properly closed.

After you paste it, **save the file**. Don't add anything else underneath it.
```
