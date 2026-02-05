# VTC Challenge API Documentation

## Overview
RESTful API for user management and note-taking application.

## Base URL
```
http://localhost:81/api
```

## API Endpoints

### User Management

#### 1. Register User
**POST** `/users/register`

Register a new user account. Returns confirmation token.

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response (201):**
```json
{
  "message": "User registered successfully. Please confirm your account.",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "confirmed": false
  },
  "confirmToken": "1cfd857ce5c284762f0a3af1caec4fcce5ce54e49508afebfad8a4364cc56987"
}
```

#### 2. Confirm Account Page
**GET** `/users/confirm-page?token={confirmToken}`

Display confirmation page with checkbox to confirm account.

**Response:** HTML page with confirmation form

#### 3. Confirm Account API
**GET** `/users/confirm?token={confirmToken}`

Confirm user account using token from email.

**Response (200):**
```json
{
  "message": "Account confirmed successfully",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "confirmed": true
  }
}
```

#### 4. Login
**POST** `/users/login`

Authenticate user and get user information.

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "confirmed": true
  }
}
```

### Category Management

#### 5. Create Category
**POST** `/categories`

Create a new category.

**Request Body:**
```json
{
  "name": "Work"
}
```

**Response (201):**
```json
{
  "message": "Category created successfully",
  "category": {
    "id": 1,
    "name": "Work"
  }
}
```

#### 6. List Categories
**GET** `/categories`

Get all categories.

**Response (200):**
```json
{
  "categories": [
    {
      "id": 1,
      "name": "Work"
    },
    {
      "id": 2,
      "name": "Personal"
    }
  ]
}
```

### Note Management

#### 7. Create Note
**POST** `/notes`

Create a new note for a user.

**Request Body:**
```json
{
  "userId": 1,
  "title": "My First Note",
  "content": "This is the content of my note",
  "category": "Work",
  "status": "new"
}
```

**Fields:**
- `userId` (required): ID of the user
- `title` (required): Note title
- `content` (required): Note content
- `category` (optional): Category name
- `status` (optional): One of `new`, `todo`, `done` (default: `new`)

**Response (201):**
```json
{
  "message": "Note created successfully",
  "note": {
    "id": 1,
    "title": "My First Note",
    "content": "This is the content of my note",
    "status": "new",
    "category": {
      "id": 1,
      "name": "Work"
    },
    "createdAt": "2026-02-05 16:30:00",
    "updatedAt": "2026-02-05 16:30:00"
  }
}
```

#### 8. List Notes with Filters
**GET** `/notes?userId={userId}&search={text}&status={status}&categoryId={categoryId}`

Get user's notes with optional filtering.

**Query Parameters:**
- `userId` (required): User ID
- `search` (optional): Search text in title or content
- `status` (optional): Filter by status (`new`, `todo`, `done`)
- `categoryId` (optional): Filter by category ID

**Example:**
```
GET /notes?userId=1&search=important&status=todo&categoryId=1
```

**Response (200):**
```json
{
  "notes": [
    {
      "id": 1,
      "title": "Important Meeting",
      "content": "Discuss project timeline",
      "status": "todo",
      "category": {
        "id": 1,
        "name": "Work"
      },
      "createdAt": "2026-02-05 16:30:00",
      "updatedAt": "2026-02-05 16:30:00"
    }
  ]
}
```

#### 9. Get Single Note
**GET** `/notes/{id}`

Get a specific note by ID.

**Response (200):**
```json
{
  "note": {
    "id": 1,
    "title": "My First Note",
    "content": "This is the content of my note",
    "status": "new",
    "category": {
      "id": 1,
      "name": "Work"
    },
    "createdAt": "2026-02-05 16:30:00",
    "updatedAt": "2026-02-05 16:30:00"
  }
}
```

#### 10. Update Note
**PUT** `/notes/{id}`

Update an existing note.

**Request Body:** (all fields optional)
```json
{
  "title": "Updated Title",
  "content": "Updated content",
  "category": "Personal",
  "status": "done"
}
```

**Response (200):**
```json
{
  "message": "Note updated successfully",
  "note": {
    "id": 1,
    "title": "Updated Title",
    "content": "Updated content",
    "status": "done",
    "category": {
      "id": 2,
      "name": "Personal"
    },
    "createdAt": "2026-02-05 16:30:00",
    "updatedAt": "2026-02-05 17:00:00"
  }
}
```

#### 11. Delete Note
**DELETE** `/notes/{id}`

Delete a note.

**Response (200):**
```json
{
  "message": "Note deleted successfully"
}
```

## Note Statuses
- `new` - New note
- `todo` - To-do item
- `done` - Completed

## Default Categories
The following categories are pre-seeded:
- Work
- Personal
- Shopping
- Ideas
- Important

## Testing Examples

### Using cURL

**Register a user:**
```bash
curl -X POST http://localhost:81/api/users/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

**Visit confirmation page:**
```
http://localhost:81/api/users/confirm-page?token=YOUR_TOKEN_HERE
```

**Or confirm via API:**
```bash
curl "http://localhost:81/api/users/confirm?token=YOUR_TOKEN_HERE"
```

**Login:**
```bash
curl -X POST http://localhost:81/api/users/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

**Create a note:**
```bash
curl -X POST http://localhost:81/api/notes \
  -H "Content-Type: application/json" \
  -d '{"userId":1,"title":"My Note","content":"Note content","category":"Work","status":"todo"}'
```

**List notes:**
```bash
curl "http://localhost:81/api/notes?userId=1"
```

**Search notes:**
```bash
curl "http://localhost:81/api/notes?userId=1&search=meeting&status=todo"
```

**Update note:**
```bash
curl -X PUT http://localhost:81/api/notes/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"done"}'
```

**Delete note:**
```bash
curl -X DELETE http://localhost:81/api/notes/1
```

## Architecture

### Entities
- **User**: User accounts with email confirmation
- **Note**: Notes with title, content, status, and category
- **Category**: Note categories

### Services
- **UserService**: User registration, confirmation, and authentication
- **NoteService**: Note CRUD operations and filtering
- **EmailService**: Email handling (saves to file system)

### Repositories
- **UserRepository**: User data access
- **NoteRepository**: Note data access with filtering
- **CategoryRepository**: Category data access

### Controllers
- **UserController**: User API endpoints
- **NoteController**: Note API endpoints
- **CategoryController**: Category API endpoints

## Setup

