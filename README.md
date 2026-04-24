# Group 5 - Task Management API
### Laravel API with OAuth 1.0 Authentication

## Members and Roles
Name | Role 
Angelique Elomina | Database Designer 
Lady Ayessa Gatdula | Model Developer 
Kian Rigel Perez | CRUD & Analytics API Developer 
Jabez Malaborbor | Relationship API Developer 
Charles Pulido | Documentation & Testing 

---

## System Description
A RESTful API built with Laravel for managing tasks assigned to users within projects. 
Secured with OAuth 1.0 HMAC-SHA1 authentication.

---

## Tech Stack
- **Framework:** Laravel 11
- **Database:** PostgreSQL
- **Authentication:** OAuth 1.0 (HMAC-SHA1)
- **Testing:** Postman

---

## How to Run the Project

### Requirements
- PHP 8.2 or higher
- Composer
- PostgreSQL
- Laravel 11

### Installation Steps

**Step 1 - Clone the repository:**
```bash
git clone https://github.com/kianrigel/group5_finals_output.git
cd group5_finals_output
```

**Step 2 - Install dependencies:**
```bash
composer install
```

**Step 3 - Copy the environment file:**
```bash
cp .env.example .env
```

**Step 4 - Generate application key:**
```bash
php artisan key:generate
```

**Step 5 - Configure your database in the .env file:**
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=task_management_api
DB_USERNAME=postgres
DB_PASSWORD=your_password

**Step 6 - Run migrations and seed the database:**
```bash
php artisan migrate:fresh
php artisan db:seed
```

**Step 7 - Start the server:**
```bash
php artisan serve
```

The API will be running at `http://127.0.0.1:8000`

---

## Authentication - OAuth 1.0

This API uses OAuth 1.0 authentication with HMAC-SHA1 signatures.

### Step 1 - Register to get your OAuth credentials:
- **Method:** POST
- **URL:** `http://127.0.0.1:8000/api/oauth/register`
- **No authentication required for this endpoint**

**Response:**
```json
{
    "message": "OAuth client registered successfully",
    "consumer_key": "your_consumer_key",
    "consumer_secret": "your_consumer_secret",
    "instructions": "Use these credentials in Postman under Authorization - OAuth 1.0 with HMAC-SHA1"
}
```

### Step 2 - Use your credentials on every request:
Add `?consumer_key=your_consumer_key` to every API request URL.

---

## API Endpoints

### Users
Method | Endpoint | Description 

GET | `/api/users?consumer_key=` | Get all users 
GET | `/api/users/{id}?consumer_key=` | Get user by ID 
POST | `/api/users?consumer_key=` | Create a new user 
PUT | `/api/users/{id}?consumer_key=` | Update a user 
DELETE | `/api/users/{id}?consumer_key=` | Delete a user 

### Projects
Method | Endpoint | Description 

GET | `/api/projects?consumer_key=` | Get all projects 
GET | `/api/projects/{id}?consumer_key=` | Get project by ID 
POST | `/api/projects?consumer_key=` | Create a new project 
PUT | `/api/projects/{id}?consumer_key=` | Update a project 
DELETE | `/api/projects/{id}?consumer_key=` | Delete a project 

### Tasks
Method | Endpoint | Description

GET | `/api/tasks?consumer_key=` | Get all tasks 
GET | `/api/tasks/{id}?consumer_key=` | Get task by ID 
POST | `/api/tasks?consumer_key=` | Create a new task 
PUT | `/api/tasks/{id}?consumer_key=` | Update a task 
DELETE | `/api/tasks/{id}?consumer_key=` | Delete a task 

### Relationship Queries
Method | Endpoint | Description 

GET | `/api/users/{id}/tasks?consumer_key=` | Get all tasks for a user 
GET | `/api/users/{id}/projects?consumer_key=` | Get all projects for a user 
GET | `/api/projects/{id}/tasks?consumer_key=` | Get all tasks for a project 

### Analytics
Method | Endpoint | Description 

GET | `/api/analytics/tasks-per-user?consumer_key=` | Task count per user 
GET | `/api/analytics/task-status?consumer_key=` | Completed vs pending tasks 
GET | `/api/analytics/tasks-per-project?consumer_key=` | Task count per project 

---

## Example Requests

### Create a User
**POST** `http://127.0.0.1:8000/api/users?consumer_key=your_key`
```json
{
    "name": "Juan Dela Cruz",
    "email": "juan@example.com",
    "password": "password123"
}
```

### Create a Project
**POST** `http://127.0.0.1:8000/api/projects?consumer_key=your_key`
```json
{
    "name": "Website Redesign",
    "description": "Redesign the company website",
    "user_id": 1
}
```

### Create a Task
**POST** `http://127.0.0.1:8000/api/tasks?consumer_key=your_key`
```json
{
    "title": "Design Homepage",
    "description": "Create mockups for the homepage",
    "status": "pending",
    "user_id": 1,
    "project_id": 1
}
```

### Update Task Status
**PUT** `http://127.0.0.1:8000/api/tasks/1?consumer_key=your_key`
```json
{
    "status": "completed"
}
```

---

## Database Structure

### Tables
- **users** - stores user accounts
- **projects** - stores projects owned by users
- **tasks** - stores tasks assigned to users within projects
- **oauth_clients** - stores OAuth 1.0 consumer keys and secrets

### Relationships
- A **User** has many **Projects**
- A **User** has many **Tasks**
- A **Project** belongs to a **User**
- A **Project** has many **Tasks**
- A **Task** belongs to a **User**
- A **Task** belongs to a **Project**

---

## OAuth 1.0 Authentication Flow
1. Client sends POST to `/api/oauth/register`
2. Server generates unique `consumer_key` and `consumer_secret`
3. Credentials are stored in the `oauth_clients` table
4. Client includes `consumer_key` in every subsequent request
5. Server middleware validates the key on every protected endpoint
6. Invalid or missing keys return a `401 Unauthorized` response