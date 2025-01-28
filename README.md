# QuizWiz API 📋

This project is a backend API built using Laravel, designed to handle quizzes and their related functionalities such as filtering, sorting, and resource management. Additionally, an admin panel is built using Filament to provide an intuitive interface for managing quizzes, users, and other related data.

### Table of Contents

-   [Features](#features)
-   [Prerequisites](#prerequisites-)
-   [Installation](#installation)
-   [Resources](#resources-)
-   [Production](#production)

## Features 🚀

-   **Quiz Management**

    -   Fetch a list of quizzes with filtering and sorting options.
    -   Retrieve details of a specific quiz.
    -   Filter quizzes by categories, difficulty levels, and completion status.
    -   Sort quizzes alphabetically by title, by popularity and creation date.

-   **Admin Panel (Filament)**

    -   Create, update, and delete quizzes, questions, and answers.

-   **Authorization**
    -   Implements Sanctum SPA authentication for secure API access.
    -   Supports email verification for new user accounts.
    -   Includes functionality to reset forgotten passwords.

## Prerequisites ✅

-   **PHP** >= 8.2
-   **Composer** >= 2.0
-   **Laravel** >= 10.0
-   **Filament** >= 2.x
-   **Node.js** (for frontend or additional utilities)
-   A supported databases SQLite and MySQL

## Tech Stack 🛠️

-   **Laravel@11.x** - back-end framework
-   **Filament@2.x** - for admin panel

## Installation 🛠️

1. Clone the repository:

```bash
   git clone https://github.com/RedberryInternship/mate-giorbelidze-quizwiz-back.git
   cd mate-giorbelidze-quizwiz-back
```

2. Install dependencies:

```bash
    composer install
```

3. Set up the **.env** file: Copy the **.env.example** file and configure your database credentials.:

```bash
    cp .env.example .env
```

4.  Generate the application key:

```bash
    php artisan key:generate
```

5.  Link storage:

```bash
    php artisan storage:link
```

6. Create SQLite database and migrate:

```bash
    touch database/database.sqlite
    php artisan migrate
```

7. Optionally seed the database:

```bash
    php artisan db:seed
```

8. Start the development server:

```bash
    php artisan serve
```

## Resources 📚

Database schema

-   View database schema on [DrawSQL](https://drawsql.app/teams/anubis-3/diagrams/quiz-wiz)

## Production

https://api.quizwiz.mate-giorbelidze.redberryinternship.ge (/admin for admin panel)

Admin credentials

-   admin@gmail.com
-   admin123
