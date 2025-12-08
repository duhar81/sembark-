✔ Project setup
✔ System requirements
✔ Step-by-step installation
✔ All artisan commands
✔ Database instructions
✔ Login credentials
✔ Features list
✔ Folder structure
✔ Troubleshooting

📌 Project Overview

This is a multi-company URL Shortener system built using Laravel 10.
It includes 5 user roles:

SuperAdmin

Admin

Member

Sales

Manager

Each role has different access permissions for:

URL creation

URL visibility

Team management

Company management

Invitations

The system supports:
✔ Short URL generation
✔ Team Members invitation
✔ Client company management
✔ Role-based dashboards
✔ Bootstrap UI (no NPM/Vite required)
✔ MySQL database

🚀  System Requirements
Component	Version
PHP	8.1+
MySQL	5.7+ or MariaDB
Composer	2.x
Laravel	10.x
XAMPP/WAMP/Laragon	Supported

Configure .env File

Copy the example env:

cp .env.example .env


Update database settings:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortner
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file

Install Dependencies
composer install
composer dump-autoload

Generate Application Key
php artisan key:generate

Run Migrations
php artisan migrate


If tables already exist and throw errors ⇢ use:

php artisan migrate:fresh


Seed SuperAdmin User
php artisan db:seed --class=SuperAdminSeeder


Start the Server
php artisan serve

Features Included
✔ Fully working multi-role system
✔ Bootstrap UI (No npm/vite required)
✔ 5 User Roles:

SuperAdmin

Admin

Member

Sales

Manager

✔ URL Shortening System

Generate short URLs

No public redirection allowed

Role-based visibility

✔ Invitation System

SuperAdmin can invite Admins or Member roles

Admin can invite team members

Email, password generation (secure)

✔ Client Admin Panel

Manage team members

List URLs

Invite new members

✔ SuperAdmin Panel

Manage all companies

List clients/users

View statistics

Invite new companies or admins

✔ Role-Based Dashboard UI

Each role sees its own dashboard panels:

Short URL list

Team management

Client management

Invitation panel