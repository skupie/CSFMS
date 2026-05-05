# Radiant Mobile API

Base path: `/api`

Authentication uses Laravel Sanctum Bearer tokens.

## Postman Collection

Import:

- `postman/Radiant-Mobile-API.postman_collection.json`

## Swagger / OpenAPI

Spec file:

- `docs/openapi-apk.yaml`
- `docs/openapi-apk.json`

How to use:

1. Open `https://editor.swagger.io/`
2. File -> Import file -> select `docs/openapi-apk.yaml`
3. Set `servers[0].url` to your backend URL
4. Use `Authorize` and paste `Bearer <token>` after login

Recommended run order:

1. `Auth > Admin Login`
2. `Admin > Members - List` (or `Members - Create`)
3. `Admin > Deposits - Create`
4. `Auth > Member Login`
5. `Member > Profile / Ledger / Due Summary / Share Details`

Notes:

- `base_url` defaults to `http://127.0.0.1:8000`.
- `Members - Create` auto-generates unique `new_member_email` and `new_member_nid`.
- `token`, `member_id`, and `deposit_id` are auto-updated from responses.

## Auth

### `POST /auth/login`

Request body:

```json
{
  "email": "admin@example.com",
  "password": "password",
  "device_name": "android-app"
}
```

Response: token + authenticated user.

### `GET /auth/me`

Header: `Authorization: Bearer {token}`

Returns current user profile.

### `POST /auth/logout`

Header: `Authorization: Bearer {token}`

Revokes current token.

### `POST /auth/forgot-password`

Request body:

```json
{
  "email": "member@example.com"
}
```

Sends a 6-digit OTP to email (if account exists).

### `POST /auth/reset-password`

Request body:

```json
{
  "email": "member@example.com",
  "otp": "123456",
  "password": "new-password",
  "password_confirmation": "new-password"
}
```

Resets password with OTP.

## Admin Endpoints

All admin endpoints require:

- `Authorization: Bearer {token}`
- user role = `admin`

### Members

- `GET /admin/members?search=&per_page=10`
- `POST /admin/members`
- `GET /admin/members/{member}`
- `PUT/PATCH /admin/members/{member}`
- `DELETE /admin/members/{member}`

Create/update fields:

- `full_name` (required)
- `nid` (required, unique)
- `email` (required, unique)
- `password` (required on create, optional on update)
- `mobile_number` (required)
- `nominee_name` (required)
- `nominee_nid` (required)
- `share` (required, integer >= 1)
- `image` (optional file, jpg/jpeg/png, max 2MB)
- `nominee_photo` (optional file, jpg/jpeg/png, max 2MB)
- `remove_image` (optional boolean, update only)
- `remove_nominee_photo` (optional boolean, update only)

### Deposits

- `GET /admin/deposits?member_id=&year=&per_page=12`
- `POST /admin/deposits`
- `GET /admin/deposits/{deposit}`
- `PUT/PATCH /admin/deposits/{deposit}`
- `DELETE /admin/deposits/{deposit}`

Create/update fields:

- `member_id` (required)
- `year` (required)
- `month` (required, 1-14, unique per member+year)
- `base_amount` (required)
- `type` (required: `cash|bkash|bank|due`)
- `deposited_at` (optional date)
- `notes` (optional, max 500 chars)

### Due Summary

- `GET /admin/due-summary?search=&per_page=10`

Returns each member with due total and due month count.

## Member Endpoints

All member endpoints require:

- `Authorization: Bearer {token}`
- user role = `member`

### Member Dashboard Data

- `GET /member/profile`
- `GET /member/ledger?year=2026`
- `GET /member/due-summary?year=2026`
- `GET /member/share-details`

These return member profile, yearly ledger, due breakdown, and share totals for mobile UI screens.
