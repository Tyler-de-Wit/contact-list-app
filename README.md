# Contact List Application

## 1. Purpose

This application is a Laravel-based web application which provides users with a place to manage their contacts as well as other data related to them.

## 2. Prerequisites

Software required for the application to run:

- PHP (8.4).
- Composer.
- npm.
- MariaDB.
- Git.

Check the installed versions:

```bash
php --version
composer --version
npm --version
```

## 3. Installation and Setup

### Step 1: Clone the repository

```bash
git clone -b feat/integration-and-improvement https://github.com/NM-TAFE/at2-part-a-contact-list-application-Tyler-de-Wit.git
cd at2-part-a-contact-list-application-Tyler-de-Wit
```

### Step 2: Create the database

Create the database `contact_list` using your database management tool or command line.

```sql
CREATE DATABASE contact_list;
```

### Step 3: Run setup command

```bash
composer run setup
```

This command runs

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
npm install
npm run build
```

### Step 4: Seed the database

```bash
php artisan db:seed
```

## 4. Major Functionality

The application provides the following functionality.

### Authentication

- Authenticate users.

### Authorisation

- Authorise users.
- Only allow users to access and perform CRUD actions on resources based on their role.
- Clients can view only their own contacts. Staff and admins can view any contact.

### Contact Management

- Create and view contacts.
- Update existing contact records.
- Delete contact records where permitted.
- Associate contacts with their relevant companies and users.

### Company Management

- Create and view companies.
- Update existing company records.
- Delete company records where permitted.
- Associate companies with their relevant contacts and users.

### Topic Management

- Create and view topics.
- Update existing topic records.
- Delete topic records where permitted.
- Associate topics with their relevant messsages and users.

### Message Management

- Create and view messages.
- Update existing message records.
- Delete message records where permitted.
- Associate messages with their relevant topics and users.

### Data Validation and Database Operations

- Validate incoming requests.
- Use Eloquent models and relationships to retrieve and update records.
- Apply database migrations and seeders to maintain a consistent database structure.

## 5. Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal build the front end assets:

```bash
npm run dev
```

Open the local URL displayed in the terminal, typically:

http://127.0.0.1:8000

### User Accounts

Authenticate and Authorise with these credentials

| User          |         Email          | Password  |  Role  |     Permissions    | Admin Area | Account status        |
| :------------ | :--------------------: | :-------- | :----: | :----------------- | :--------- | :-------------------- |
| Super Admin   | supervisor@example.com | Password1 | Admin  | CRUD All resources | Can Access | Verified              |
| Administrator |   admin@example.com    | Password1 | Admin  | CRUD All resources | Can Access | Verified              |
| Staff         |   staff@example.com    | Password1 | Staff  | CRU All resources  | No Access  | Verified              |
| Client I      |   client@example.com   | Password1 | Client | CRUD Own resources | No Access  | Verified              |
| Client II     |  client2@example.com   | Password1 | Client | CRUD Own resources | No Access  | Unverified            |
| Client III    |  client3@example.com   | Password1 | Client | CRUD Own resources | No Access  | Unverified            |
| Client IV     |  client4@example.com   | Password1 | Client | CRUD Own resources | No Access  | Unverified, Suspended |

Clients II and III can sign in and use the client resource pages. The dashboard requires a verified email address. Client IV’s suspension blocks sign-in.

## 6. Running Tests

Run the complete test suite:

```bash
php artisan test
```

### Running Individual Tests

To run a specific test file:

```bash
php artisan test tests/Feature/Admin/Contact/ContactReadTest.php
```

## 7. Troubleshooting

### Database Connection Errors

- Confirm that the database server is running.
- Verify the database name, username, password and port in `.env`.
- Ensure the database exists and the configured user has the necessary permissions.

### Missing Application Key

Run:

```bash
php artisan key:generate
```

### Missing Dependencies

Run:

```bash
composer install
npm install
```

### Missing Database Tables Or Data

Run:

```bash
php artisan migrate:refresh --seed
```

### Tests Are Failing

- Review the failing test name and error message.
- Check that required migrations and seeders have been executed where appropriate.
- Run the affected test individually to isolate the problem.
