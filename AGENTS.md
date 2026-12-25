# Project: Project Management System

## Stack
- Laravel 13, PHP 8.5, SQLite, Blade

## Commands
- Run: php artisan serve
- Test: php artisan test
- Reset demo data: php artisan migrate:fresh --seed
- Format: vendor/bin/pint

## Coding rules
- Use migrations, Eloquent relationships, Enums, Form Requests and Policies.
- Keep controllers thin. Put business rules in their own classes.
- Write tests for every business rule.
- Never put secrets in Git or in prompts.

## Roles
Admin, PM, Product Owner, Developer, QA
- Only Admin and PM can create projects and sprints.
- Developer and QA see only their own projects.

## Project profile rule
- External customer, contract, or high criticality: Formal
- Else team size <= 3 and duration <= 6 weeks: Lite
- Else: Standard


