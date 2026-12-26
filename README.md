# CinemaShelf

A full-stack movie review web application built with **PHP and Symfony** — my personal project for practicing the same stack I used professionally as a Developer Intern at SimplyVoting.

Users can register for an account, log in, and create, view, edit, and delete their own movie reviews, with each review persisted in a relational database.

## Features

- **User accounts** — registration with email verification, login/logout, and secure password handling (Symfony Security)
- **Movie review CRUD** — create, read, update, and delete reviews through validated Symfony forms
- **Relational data model** — `User` and `MovieReview` Doctrine entities with repositories and database migrations
- **Server-rendered UI** — Twig templates with a shared base layout
- **CSRF protection** on forms and delete actions

## Tech Stack

- **Backend:** PHP, Symfony (FrameworkBundle, Security, Validator, Mailer)
- **Database:** Doctrine ORM + Doctrine Migrations
- **Frontend:** Twig, AssetMapper, Stimulus/Turbo
- **Testing:** PHPUnit
- **Tooling:** Composer, Docker Compose

## Project Structure

```
src/
  Controller/   Home, MovieReview, Registration, Security controllers
  Entity/       User and MovieReview Doctrine entities
  Form/         MovieReview and registration form types
  Repository/   Doctrine repositories
  Security/     Login authenticator and email verifier
templates/      Twig views (home, movie reviews, registration, login)
migrations/     Database migrations
tests/          PHPUnit test bootstrap
```

## Running Locally

```bash
composer install
cp .env.example .env   # then fill in your local values
php bin/console doctrine:migrations:migrate
symfony serve
```

## What I Practiced

Building CinemaShelf end to end — authentication, forms, validation, entities, migrations, and templating — deepened my understanding of the Symfony request lifecycle and MVC architecture, and made me faster and more confident in production Symfony code.

---

Built by [Tania Zbily](https://github.com/tzbily) · McGill Computer Science
