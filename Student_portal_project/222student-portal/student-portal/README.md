# Student Portal
PHP 8 + SQLite. No database server needed.

| Action | Admin | Staff | Student |
|---|---|---|---|
| View all students, add, edit | Yes | Yes | No |
| Delete students, manage accounts | Yes | No | No |
| View own record | - | - | Yes |

## Put it online (Render)
1. Push this folder to a GitHub repository.
2. On render.com choose New > Web Service, pick the repo (Render detects the Dockerfile).
3. Add the environment variable `ADMIN_PASSWORD` (8+ characters).
4. Deploy, then sign in as `admin` with that password.

Free instances sleep when idle, and the SQLite data is lost on restart or redeploy. Use it for demos only.

## Run with Docker
    docker build -t portal .
    docker run -p 8080:80 -e ADMIN_PASSWORD=choose-a-password portal
