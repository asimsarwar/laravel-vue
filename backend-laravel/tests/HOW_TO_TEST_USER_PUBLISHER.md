# How to Test UserPublisher

## 1. Run the automated test (Pest)

From the project root:

```bash
composer test
```

Or run only the user publish test:

```bash
php artisan test tests/Feature/UserPublicTest.php
```

**What it does:** Mocks `UserPublisher` and asserts that `publish()` is called once with the created user when you POST to `/api/users`. If the test passes, the flow (controller → service → publisher) is wired correctly.

---

## 2. Manual test (see real log output)

### Step 1: Start the app

```bash
php artisan serve
```

### Step 2: Get an auth token

Login to get a Bearer token (e.g. with Postman or curl):

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"your@email.com\",\"password\":\"yourpassword\"}"
```

Use the `access_token` from the response.

### Step 3: Create a user (this triggers the publisher)

```bash
curl -X POST http://localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  -d "{\"name\":\"New User\",\"email\":\"newuser@example.com\",\"password\":\"password123\"}"
```

### Step 4: Check the log

Open `storage/logs/laravel.log`. You should see a line like:

```
[2025-02-20 ...] local.INFO: Publishing user {"id":2,"email":"newuser@example.com"}
```

That line is written by `UserHttpPublisher::publish()`, so the publisher is working.

---

## 3. Quick test without auth (temporary)

If you want to hit create-user without logging in, you can temporarily move the route outside the auth middleware in `routes/api.php` (for local testing only; revert after testing).
