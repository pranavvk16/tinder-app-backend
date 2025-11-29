# Tinder Backend API Integration Plan

This document outlines the API endpoints, request structures, and response structures for integrating with the Tinder backend application.

## Base URL
`http://127.0.0.1:8000/api` (or your configured `APP_URL` from `.env`)

---

## 1. Get Recommended People

Retrieves a paginated list of recommended user profiles, excluding those the current user has already interacted with.

- **Endpoint:** `/people/recommended`
- **Method:** `GET`
- **Authentication:** (Assumed via session/token in a real app, currently no explicit authentication is handled by the `PeopleController` for this endpoint demonstration)

### Request

- **URL Parameters:**
    - `per_page` (optional): Number of users to return per page. Defaults to 15.
      - Example: `/people/recommended?per_page=10`

### Response (Status: 200 OK)

```json
{
  "data": [
    {
      "id": 19,
      "name": "Meda Bergnaum",
      "age": 56,
      "location": "South Carolina",
      "pictures": [
        "https://images.unsplash.com/photo-1519782806227-2c5e5261309f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080",
        "https://images.unsplash.com/photo-1502685104226-ee32379fef17?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080"
      ]
    },
    {
      "id": 1,
      "name": "Prof. Velma Stamm",
      "age": 28,
      "location": "Edytheside",
      "pictures": [
        "https://images.unsplash.com/photo-1524504388940-b1c1722653e1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080"
      ]
    }
    // ... more user profiles
  ],
  "links": {
    "first": "http://127.0.0.1:8000/api/people/recommended?page=1",
    "last": "http://127.0.0.1:8000/api/people/recommended?page=2",
    "prev": null,
    "next": "http://127.0.0.1:8000/api/people/recommended?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 2,
    "links": [
      {
        "url": null,
        "label": "&laquo; Previous",
        "active": false
      },
      {
        "url": "http://127.0.0.1:8000/api/people/recommended?page=1",
        "label": "1",
        "active": true
      },
      {
        "url": "http://127.0.0.1:8000/api/people/recommended?page=2",
        "label": "2",
        "active": false
      },
      {
        "url": "http://127.0.0.1:8000/api/people/recommended?page=2",
        "label": "Next &raquo;",
        "active": false
      }
    ],
    "path": "http://127.0.0.1:8000/api/people/recommended",
    "per_page": 15,
    "to": 15,
    "total": 21
  }
}
```

### Example Request (using `curl`)

```bash
curl -X GET "http://127.0.0.1:8000/api/people/recommended?per_page=5" \
     -H "Accept: application/json"
```

---

## 2. Like a Person

Records a 'like' interaction from the authenticated user towards a specific person.

- **Endpoint:** `/people/{id}/like`
- **Method:** `POST`
- **Authentication:** (Assumed via session/token in a real app. For demonstration, the `PeopleController` uses the first user found as the `swiper`.)

### Request

- **URL Parameters:**
    - `{id}` (required): The ID of the user being liked.

### Response (Status: 200 OK)

```json
{
  "message": "Person liked successfully."
}
```

### Error Responses

- **Status: 401 Unauthorized**
    - Scenario: No default swiper user found (in demo setup).
    ```json
    {
      "message": "No default swiper user found. Please create at least one user."
    }
    ```
- **Status: 404 Not Found**
    - Scenario: The target person (swiped user) does not exist.
    ```json
    {
      "message": "Person not found."
    }
    ```
- **Status: 409 Conflict**
    - Scenario: User tries to like themselves.
    ```json
    {
      "message": "User cannot interact with themselves."
    }
    ```
    - Scenario: User has already liked this person.
    ```json
    {
      "message": "User has already interacted with this person."
    }
    ```

### Example Request (using `curl`)

```bash
curl -X POST "http://127.0.0.1:8000/api/people/2/like" \
     -H "Accept: application/json"
```

---

## 3. Dislike a Person

Records a 'dislike' interaction from the authenticated user towards a specific person.

- **Endpoint:** `/people/{id}/dislike`
- **Method:** `POST`
- **Authentication:** (Assumed via session/token in a real app. For demonstration, the `PeopleController` uses the first user found as the `swiper`.)

### Request

- **URL Parameters:**
    - `{id}` (required): The ID of the user being disliked.

### Response (Status: 200 OK)

```json
{
  "message": "Person disliked successfully."
}
```

### Error Responses

(Same as "Like a Person" endpoint)

### Example Request (using `curl`)

```bash
curl -X POST "http://127.0.0.1:8000/api/people/3/dislike" \
     -H "Accept: application/json"
```

---

## 4. Get Liked People

Retrieves a list of people that the authenticated user has previously liked.

- **Endpoint:** `/people/liked`
- **Method:** `GET`
- **Authentication:** (Assumed via session/token in a real app. For demonstration, the `PeopleController` uses the first user found as the `swiper`.)

### Request

- No specific request body or URL parameters.

### Response (Status: 200 OK)

```json
{
  "data": [
    {
      "id": 2,
      "name": "Yazmin Bartoletti",
      "age": 30,
      "location": "East Kristy",
      "pictures": [
        "https://images.unsplash.com/photo-1534528741775-53994a69daeb?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080"
      ]
    }
    // ... more liked user profiles
  ],
  "links": {
    // pagination links if applicable
  },
  "meta": {
    // pagination meta if applicable
  }
}
```

### Error Responses

- **Status: 401 Unauthorized**
    - Scenario: No default swiper user found (in demo setup).
    ```json
    {
      "message": "No default swiper user found. Please create at least one user."
    }
    ```

### Example Request (using `curl`)

```bash
curl -X GET "http://127.0.0.1:8000/api/people/liked" \
     -H "Accept: application/json"
```

---

## Next Steps:

To ensure the API is fully functional with proper data, please run the following command to refresh your database and seed it with the latest factory definitions:

`php artisan migrate:fresh --seed`

This will create fresh user profiles with diverse image URLs, and enable you to test the API endpoints effectively.
