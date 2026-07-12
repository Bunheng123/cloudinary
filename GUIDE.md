# Guide to Run and Connect Cloudinary Media Manager

Welcome back to your project! This guide will walk you through setting up, connecting, and running the **Cloudinary Media Manager** application from scratch.

---

## 🚀 Step-by-Step Reconnect & Setup Guide

### 1. Configure Credentials and Environment

We have modernized the configuration using `phpdotenv` so your credentials are kept secure.

1. **Create your `.env` file**:
   Copy the example template to create your local `.env` file:
   ```bash
   cp .env.example .env
   ```
2. **Add your Cloudinary credentials**:
   Open the newly created `.env` file and insert your Cloudinary account details:
   ```env
   CLOUDINARY_CLOUD_NAME=your_cloud_name
   CLOUDINARY_API_KEY=your_api_key
   CLOUDINARY_API_SECRET=your_api_secret
   ```
3. **Generate your config file**:
   Copy the configuration template file:
   ```bash
   cp config.example.php config.php
   ```

---

### 2. Install Dependencies

You need to restore the backend and frontend dependencies.

1. **Install PHP packages (Composer)**:
   In the root directory of the project, run:
   ```bash
   composer install
   ```
2. **Install Frontend packages (NPM)**:
   Navigate to the `Public` directory and install the packages:
   ```bash
   cd Public
   npm install
   ```

---

### 3. Compile Assets (Tailwind CSS 4)

Tailwind CSS v4 is used in this project. To compile your stylesheet:

- **One-time production build**:
  ```bash
  npx tailwindcss -i ./css/input.css -o ./css/output.css --optimize
  ```
- **Live development/watch mode**:
  ```bash
  npm run dev
  ```

---

### 4. Launch the Local Server

Start PHP's built-in lightweight development server:

```bash
# From the root directory:
php -S 127.0.0.1:8000 -t Public
```

Now, open your web browser and navigate to:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 📂 Project Directory Structure

- `Controller/` — Core PHP files communicating with Cloudinary.
- `Public/` — The web-accessible directory containing frontend pages, CSS, and endpoint APIs.
- `.env` — Secure, git-ignored file containing secret API credentials.
- `config.php` — Secure loader that maps dotenv variables to PHP constants.

Have fun managing your media! 📸🎥
