<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Installation

1. Clone the repository and set up the environment file:
   -> Copy .env.example and rename it to .env
2. Run the following commands:
   -> Composer Install
   -> php artisan key:generate
   -> php artisan storage:link
   -> npm install && npm run dev
3. Configure your database settings in the .env file, then run:
   -> php artisan migrate --seed (seed will insert the dummy users using faker)

4. Start your Laravel application (local environment):
   -> php artisan serve

## Used Features

Back-end (Laravel)

    -> Traits – Used for Json Response

    -> Eloquent ORM Relationships – Define relationships such as hasMany, belongsTo, etc.

    -> Database Migrations – Version-controlled database schema management.

    -> Request Classes for each post request

    -> Attribute Casts 

    -> Laravel Components

    -> Service Class

    -> Laravel Logger

Front-end

    -> Laravel Blade Engine (HTML)

    -> Tailwind Css and Font Awesome Icons

    -> Jquery, ajax and Jquery Datatable


## Routes Overview

1. /login (A POST endpoint used to Login)

2. /logout (A Post endpoint used to logout)

3. /register (A Post endpoint used to Register)

4. /deposit (A Post endpoint used to deposit user balance, protected with auth)

5. /withdraw (A Post endpoint used to withdraw user balance, protected with auth)

6. /transfer (A Post endpoint used to transfer to existing users, protected with auth)

4. /statments (A Get endpoint used to get the authenticated user statements, protected with auth)


