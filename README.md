# Assignment 2 — Student Registration Form

A clean, responsive **Student Registration Form** web application built for Web Technology Lab Assignment 2 using **HTML5, CSS3, JavaScript, jQuery, and PHP**.

## Features
- **Personal, Academic & Additional Details:** Structured two-column registration form with required indicators, dropdowns, radio buttons, textarea fields, and optional profile photo upload (JPG, PNG, WEBP up to 2 MB).
- **Client-Side Validation (JavaScript & jQuery):** Checks required fields, email format, 10-digit mobile number, 6-digit PIN code, valid Date of Birth, numeric Percentage/CGPA (`0–100`), and optional image file type/size before submission.
- **Server-Side PHP Processing (`process.php`):** Re-validates and sanitizes all `POST` inputs, escapes output with `htmlspecialchars()` to prevent HTML injection, displays clear validation error messages if invalid, and renders a formatted Registration Confirmation table on success.
- **Print & Navigation Support:** Includes a **Print Confirmation** button (`window.print()`) with print-friendly styles and a **Back to Form** button.
- **No Database Required:** Submitted form data is processed in memory and displayed in the browser for confirmation only.

## Project Structure
```text
Assignment 2/
├── index.php         # Registration form page
├── process.php       # Server-side PHP validation & confirmation page
├── style.css         # Simple college-style responsive & print CSS
├── script.js         # JavaScript & jQuery client-side validation
├── Dockerfile        # FrankenPHP container image for Vercel / Docker
├── Caddyfile         # Caddy + FrankenPHP web server configuration
├── vercel.json       # Vercel container runtime configuration
├── .dockerignore
└── README.md
```

## Run Locally

### Option 1: Using PHP Built-in Server (Recommended for Local Testing)
1. Ensure PHP 8.x is installed (`php -v`).
2. Open a terminal inside `Assignment 2`:
   ```bash
   cd "Assignment 2"
   php -S localhost:8000
   ```
3. Open `http://localhost:8000` in your browser.

*(You can also place the `Assignment 2` folder inside XAMPP `htdocs` or MAMP `htdocs` and open `http://localhost/Assignment%202/`.)*

### Option 2: Using Docker (Same Environment as Vercel)
1. Ensure Docker Desktop is running.
2. Build and run the container from inside `Assignment 2`:
   ```bash
   cd "Assignment 2"
   docker build -t wt-assignment-2 .
   docker run --rm -p 8080:80 wt-assignment-2
   ```
3. Open `http://localhost:8080` in your browser.

## Deploy to Vercel (PHP Container Runtime)
This project uses **Vercel's official Docker/Container runtime with FrankenPHP** (`Dockerfile` + `Caddyfile` + `vercel.json`) so PHP files (`index.php` and `process.php`) actually execute on the server rather than being served as plain text.

### Option A: Deploy via Vercel CLI
1. Install Vercel CLI if needed:
   ```bash
   npm i -g vercel
   ```
2. Make sure Docker Desktop is running if building locally, then run from inside `Assignment 2`:
   ```bash
   cd "Assignment 2"
   vercel
   ```
3. Follow the prompts to deploy, then run `vercel --prod` for production.

### Option B: Deploy from GitHub Repository
1. Push your `WT-Lab` repository to GitHub.
2. In the **Vercel Dashboard**, click **Add New → Project** and import your `WT-Lab` repository.
3. Under **Root Directory**, select **`Assignment 2`**.
4. Keep the detected container configuration (`vercel.json` sets `"framework": "container"` using `Dockerfile` + `Caddyfile`).
5. Click **Deploy**.
# assignments2
