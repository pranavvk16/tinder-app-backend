# Backend Development Prompt for Tinder-like App (PHP Laravel)

This document outlines the requirements, database schema, API endpoints, and infrastructure conditions for the backend of the Tinder-like application. The backend will be built using PHP Laravel.

## 1. Technology Stack

*   **Framework:** PHP Laravel (latest stable version recommended)
*   **Database:** Relational Database (e.g., MySQL, PostgreSQL)
*   **API Documentation:** Swagger/OpenAPI

## 2. Database Schema

The application will require at least the following tables and relationships:

### `users` Table

*   `id`: Primary Key, auto-increment, UNSIGNED BIGINT
*   `name`: VARCHAR(255), NOT NULL
*   `age`: TINYINT UNSIGNED, NOT NULL (e.g., 18-99)
*   `location`: VARCHAR(255), NOT NULL (e.g., city/region)
*   `email`: VARCHAR(255), UNIQUE, NOT NULL (for admin notifications)
*   `password`: VARCHAR(255), NOT NULL (hashed, for user authentication - basic auth implied)
*   `created_at`: TIMESTAMP
*   `updated_at`: TIMESTAMP

### `user_images` Table

*   `id`: Primary Key, auto-increment, UNSIGNED BIGINT
*   `user_id`: Foreign Key to `users.id`, UNSIGNED BIGINT, NOT NULL
*   `image_url`: VARCHAR(255), NOT NULL (URL to the image)
*   `order`: TINYINT UNSIGNED, DEFAULT 0 (to define display order of images for a user)
*   `created_at`: TIMESTAMP
*   `updated_at`: TIMESTAMP
*   **Relationship:** One-to-Many (`users` has many `user_images`)

### `user_interactions` Table

*   `id`: Primary Key, auto-increment, UNSIGNED BIGINT
*   `swiper_id`: Foreign Key to `users.id`, UNSIGNED BIGINT, NOT NULL (The user performing the swipe)
*   `swiped_id`: Foreign Key to `users.id`, UNSIGNED BIGINT, NOT NULL (The user being swiped on)
*   `type`: ENUM('like', 'dislike'), NOT NULL
*   `created_at`: TIMESTAMP
*   **Indexes:** Add indexes on `swiper_id`, `swiped_id`, and `type` for performance.
*   **Unique Constraint:** A composite unique constraint on `swiper_id` and `swiped_id` to ensure a user can only interact with another user once in a specific direction (`like` or `dislike`).
*   **Relationship:** Many-to-Many through this pivot table.

## 3. API Endpoints

All API endpoints should be protected by appropriate authentication (e.g., Laravel Sanctum for API token authentication).

### 3.1. List of Recommended People

*   **Endpoint:** `GET /api/people/recommended`
*   **Description:** Retrieves a paginated list of recommended people for the authenticated user. Recommendations should exclude people the user has already liked or disliked.
*   **Query Parameters:**
    *   `page`: (Optional) Integer, default 1. The page number for pagination.
    *   `per_page`: (Optional) Integer, default 15. The number of items per page.
*   **Response (200 OK):**
    ```json
    {
        "data": [
            {
                "id": 1,
                "name": "Alice",
                "age": 28,
                "location": "New York",
                "pictures": [
                    "http://example.com/images/alice1.jpg",
                    "http://example.com/images/alice2.jpg"
                ]
            },
            // ... more people
        ],
        "meta": {
            "current_page": 1,
            "last_page": 5,
            "per_page": 15,
            "total": 75
        }
    }
    ```

### 3.2. Like a Person

*   **Endpoint:** `POST /api/people/{id}/like`
*   **Description:** Records a 'like' interaction from the authenticated user to the specified person.
*   **URL Parameters:**
    *   `id`: Integer. The `id` of the user being liked.
*   **Request Body:** Empty (or `{}`).
*   **Response (200 OK):**
    ```json
    {
        "message": "Person liked successfully."
    }
    ```
*   **Response (404 Not Found):** If the `id` does not correspond to an existing user.
*   **Response (409 Conflict):** If the user has already interacted (liked/disliked) with this person.

### 3.3. Dislike a Person

*   **Endpoint:** `POST /api/people/{id}/dislike`
*   **Description:** Records a 'dislike' interaction from the authenticated user to the specified person.
*   **URL Parameters:**
    *   `id`: Integer. The `id` of the user being disliked.
*   **Request Body:** Empty (or `{}`).
*   **Response (200 OK):**
    ```json
    {
        "message": "Person disliked successfully."
    }
    ```
*   **Response (404 Not Found):** If the `id` does not correspond to an existing user.
*   **Response (409 Conflict):** If the user has already interacted (liked/disliked) with this person.

### 3.4. List of Liked People

*   **Endpoint:** `GET /api/people/liked`
*   **Description:** Retrieves a list of people that the authenticated user has previously liked.
*   **Response (200 OK):**
    ```json
    {
        "data": [
            {
                "id": 5,
                "name": "Bob",
                "age": 30,
                "location": "Los Angeles",
                "pictures": [
                    "http://example.com/images/bob1.jpg"
                ]
            },
            // ... more liked people
        ]
    }
    ```

## 4. Background Tasks (Cronjob)

*   **Feature:** Admin Email Notification for Popular Users
*   **Description:** Implement a Laravel Artisan command that, when run, identifies users who have been 'liked' by more than 50 *unique* different users. For each such user, an email should be sent to a predefined admin email address.
*   **Email Content:** The email should inform the admin about the user and their high like count.
*   **Implementation:**
    *   Create a custom Artisan command (e.g., `php artisan app:check-popular-users`).
    *   Schedule this command to run daily (or at a suitable interval) using Laravel's task scheduler.
    *   Use Laravel's built-in Mail functionality for sending emails. Configure an email service (e.g., Mailtrap for development, SES/Mailgun/SendGrid for production).
*   **Admin Email Address:** Should be configurable (e.g., via `.env` file). For testing, use a placeholder like `admin@example.com`.

## 5. Infrastructure Condition

1.  **Framework:** Must use PHP Laravel (latest stable version).
2.  **RDB Schema:** The provided RDB schema (or a well-justified variant) must be implemented using Laravel Migrations.
3.  **Swagger/OpenAPI Documentation:** The API endpoints must be documented using Swagger/OpenAPI specifications. This documentation should be deployable and testable.
    *   Consider using a package like `darkaonline/l5-swagger` or similar to generate Swagger documentation directly from your Laravel codebase.
    *   The documentation should clearly describe each endpoint, its methods, parameters (path, query, body), request/response structures, and error codes.

## 6. Frontend Integration Notes

The API endpoints are designed to be consumed by the existing ReactNative frontend. Ensure the responses provide all necessary data as requested (name, age, pictures, location).

---
