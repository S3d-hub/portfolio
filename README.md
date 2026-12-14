# Portfolio

My personal portfolio website, built with PHP and MySQL.

Live: https://s3dwd.xo.je

![Home](portfolio.png)

![Projects](screenshot-work.png)

## About this project

This project started as an assignment for my Web Engineering course. The task was to build a personal portfolio, but I decided to take it further than the requirements and use it to prove to myself that I really understand how a website works from start to finish.

While building it I learned:

- HTML for the structure of the page
- CSS for the design, layout and making it work on phones and tablets
- JavaScript for the projects slider and the small interactions
- PHP to connect the page to the database and show the content
- MySQL to design the tables and store all the content
- How to put a PHP and MySQL site online on free hosting

Nothing on the page is written by hand in the HTML. The profile, projects, skills and certifications all come from the database, so when I add a new project to the database it shows up on the site by itself.

## Built with

- PHP
- MySQL
- HTML, CSS, JavaScript

## Run it locally

1. Copy the files into `htdocs` in XAMPP
2. Create a database called `portfolio_db` and import `database.sql`
3. Copy `config.example.php` to `config.php` and put your database details
4. Open `http://localhost/portfolio`
