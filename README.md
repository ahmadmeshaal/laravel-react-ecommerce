# Laravel API and React Axios E-commerce

This repository contains Laravel API source files and a React client. Copy `backend/` into a fresh Laravel application, configure its database, run migrations and `php artisan storage:link`. Copy `frontend/` into its own directory, set `VITE_API_URL`, run `npm install`, and start Vite. The handout is in `assignment-attachment/`.

The React client reads categories, products, dashboard totals, and latest orders, creates products with `FormData`, edits prices, and deletes products. Read the backend README before using it; it is a local learning API and needs authentication before real deployment.
