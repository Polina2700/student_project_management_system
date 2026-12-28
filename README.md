# Student Project Management System

A website where students register, submit their projects and browse the projects
that other students allowed to be shown. An administrator sees all submitted projects.

Project for the course Data Engineering and Distributed Information Systems (DEDIS),
UP FAMNIT. Author: Polina Koshkina.

## Technologies

- PHP 8.2, CakePHP 5
- MySQL / MariaDB (XAMPP)
- CakePHP Authentication plugin

## Installation

1. Clone the repository and install the dependencies:

   ```bash
   git clone https://github.com/Polina2700/student_project_management_system.git
   cd student_project_management_system
   composer install
   ```

2. Create an empty database called `student_projects`.
3. If `config/app_local.php` does not exist, copy `config/app_local.example.php` to it.
   Set `username`, `password` and `database` in the `Datasources.default` section.
4. Create the tables and start the server:

   ```bash
   bin/cake migrations migrate
   bin/cake server
   ```

5. Open http://localhost:8765

On Windows use `bin\cake` instead of `bin/cake`.

## Administrator account

Register a normal user on the website, then change the value of `role`
from `student` to `admin` in the `users` table and log in again.