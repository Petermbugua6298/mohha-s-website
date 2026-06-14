# Church Baptism Card Registration System

A web-based system for registering church members for baptism and managing baptism cards with unique identification numbers.

## Features

- Member registration for baptism
- Unique baptism card number generation
- Baptism date scheduling
- Member profile management
- Admin dashboard for managing records
- Print baptism cards
- Search and view baptism records
- Database backup functionality

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap, JavaScript (jQuery)
- **Backend**: PHP
- **Database**: MySQL
- **Additional**: CKEditor for content management

## Installation

1. Extract the project files to your web server
2. Create a MySQL database named `baptism_db`
3. Import the SQL file: `baptism_db.sql`
4. Update database credentials in `config/config.php`
5. Access the system via your browser

## Directory Structure

```
.
├── admin/               # Admin management panel
├── system/              # Core system files
├── templates/           # HTML templates
├── style/               # CSS files
├── js/                  # JavaScript files
├── images/              # Image assets
├── config/              # Configuration files
└── README.md            # This file
```

## User Roles

- **Admin**: Full access to all features
- **Church Staff**: Can register and manage members
- **Members**: Can view their baptism records

## Default Login

- **Username**: admin
- **Password**: admin123

## License

This project is for church use only.
