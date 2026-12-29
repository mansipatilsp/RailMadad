# Enhancing RailMadad with AI-Powered Complaint Management

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Python](https://img.shields.io/badge/Python-3.8+-3776AB?style=flat-square&logo=python&logoColor=white)](https://www.python.org/)
[![OpenCV](https://img.shields.io/badge/OpenCV-Computer%20Vision-5C3EE8?style=flat-square&logo=opencv&logoColor=white)](https://opencv.org/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

An intelligent, full-stack grievance redressal and analytics platform inspired by Indian Railways' **RailMadad**. The system automates passenger complaint management by integrating **Computer Vision (OpenCV)** at the ingestion phase to eliminate invalid/blurry evidence, links complaints to verified **PNR numbers**, provides real-time passenger status tracking with feedback loops, and equips railway administrators with a live visual analytics dashboard.

---

## 📌 Table of Contents
- [Problem Statement](#-problem-statement)
- [Key Features](#-key-features)
- [System Architecture](#-system-architecture)
- [Tech Stack](#-tech-stack)
- [Project Directory Structure](#-project-directory-structure)
- [Database Schema (MySQL)](#-database-schema-mysql)
- [Getting Started & Installation](#-getting-started--installation)
  - [Prerequisites](#prerequisites)
  - [Step 1: Clone Repository](#step-1-clone-repository)
  - [Step 2: Database Setup](#step-2-database-setup)
  - [Step 3: Python Environment & Dependencies](#step-3-python-environment--dependencies)
  - [Step 4: Launching the Application](#step-4-launching-the-application)
- [How It Works (Data & Processing Flow)](#-how-it-works-data--processing-flow)
- [AI & Computer Vision Implementation](#-ai--computer-vision-implementation)
- [Future Scope & Modern AI Roadmap](#-future-scope--modern-ai-roadmap)
- [License](#-license)

---

## 🚨 Problem Statement

Every day, millions of passengers travel via Indian Railways, submitting thousands of service grievances through portals like RailMadad. However, traditional complaint systems face critical bottlenecks:
1. **Unusable Photographic Evidence:** Passengers taking photos on moving trains frequently submit blurred, out-of-focus, or shaky images, making verification by on-board staff impossible.
2. **Fragmented Tracking:** Passengers lack transparent, real-time lifecycle tracking for their PNR-linked grievances.
3. **Administrative Blindspots:** Railway officers lack aggregated visual metrics (e.g., breakdown by cleanliness vs. medical vs. security) to identify recurring problem zones and allocate field technicians efficiently.

**Enhancing RailMadad** directly solves these issues by validating evidence quality in real-time before submission, standardizing PNR-based tracking, and providing administrative data intelligence.

---

## ✨ Key Features

### 1. 🔍 AI/CV Edge & Blur Validation
- Pre-submission image quality verification powered by **OpenCV's Laplacian Variance operator**.
- Blocks unreadable or blurry image uploads ($< 500$ variance threshold) with instant client feedback, ensuring only actionable visual proof enters the database.

### 2. 🚆 Passenger Portal & Grievance Lodging
- **PNR-Linked Ingestion:** Collects passenger journey details, PNR number, mobile number, complaint category, and incident description.
- **Categorization:** Pre-configured railway grievance categories (*Security, Women Facilities, Cleanliness, Availability, Staff Behaviour, Corruption, Catering, Medical*).
- **Client-Side Storage:** Synchronizes recent complaint entries with browser `localStorage` for offline review.

### 3. 🔐 Secure Authentication & OTP Verification
- **Email OTP Verification:** Implemented with **PHPMailer** over TLS via Gmail SMTP to verify passenger emails during registration.
- **Password Protection:** Employs PHP's native **Bcrypt** cryptographic hashing (`password_hash` / `password_verify`).
- **Interactive CAPTCHA:** Built-in challenge on login to prevent automated bot submissions.

### 4. 📊 Administrator Analytics & Operations Hub
- **Interactive Telemetry:** Real-time **Chart.js** bar charts (complaints by category) and pie charts (resolution status).
- **Search & Multi-Column Filtering:** Instant query filtering across PNR numbers, mobile numbers, and complaint categories.
- **Lifecycle Management:** Update grievance status seamlessly (*Pending* $\rightarrow$ *In Progress* $\rightarrow$ *Resolved*).
- **Data Export:** Instant **CSV Export** for audit reports and administrative handovers.

### 5. 🌟 Passenger Feedback & Rating Loop
- Resolving a grievance triggers an interactive rating and feedback form on the passenger dashboard, closing the citizen redressal cycle.

---

## 🏛 System Architecture

```
                    ┌───────────────────────────────────────────────┐
                    │               Passenger (Client)              │
                    │        HTML5 / CSS3 / Bootstrap / JS          │
                    └───────────────────────┬───────────────────────┘
                                            │
                             Image Upload   │  AJAX (fetch)
                                            ▼
                    ┌───────────────────────────────────────────────┐
                    │       upload.php (Pre-Validation API)         │
                    └───────────────────────┬───────────────────────┘
                                            │
                         shell_exec()       ▼
                    ┌───────────────────────────────────────────────┐
                    │       blur_detection.py (OpenCV Engine)       │
                    │      cv2.Laplacian Variance Threshold (500)   │
                    └───────────────────────┬───────────────────────┘
                                            │
                        VALID / BLUR Result │
                                            ▼
┌───────────────────────────────┐   Form Submit   ┌────────────────────────────────┐
│   User & Admin Dashboards     │ ◄────────────── │      submit_grievance.php      │
│  (user_dashboard.php,         │                 └──────────────┬─────────────────┘
│   admin_dashboard.php)        │                                │
└──────────────┬────────────────┘                                │ SQL Insert / Query
               │                                                 ▼
               │                                  ┌────────────────────────────────┐
               └────────────────────────────────► │        MySQL Database          │
                                                  │       (finaldatabase)          │
                                                  └────────────────────────────────┘
```

---

## 💻 Tech Stack

| Domain | Technologies |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+), Bootstrap 5, FontAwesome, Slick Slider |
| **Data Visualization** | Chart.js |
| **Backend** | PHP 8.x (OOP & Procedural `mysqli` / `PDO`) |
| **Computer Vision / AI** | Python 3, OpenCV (`cv2`), NumPy |
| **Database** | MySQL 8.0 (InnoDB engine, relational schema) |
| **Mailing / Notifications** | PHPMailer (SMTP over TLS) |

---

## 📂 Project Directory Structure

```plaintext
├── blur_detection.py        # OpenCV image sharpness/blur detection script
├── upload.php               # Intermediate upload & Python invocation bridge
├── submit_grievance.php     # Core grievance ingestion & DB commit script
├── user_dashboard.php       # Passenger complaint status tracking & feedback
├── submit_feedback.php      # User rating & review submission
├── admin_login.html         # Admin login interface
├── admin_login.php          # Admin authentication processor
├── admin_dashboard.php      # Admin analytics, search, filtering & Chart.js
├── update_status.php        # Status updater (Pending/In Progress/Resolved)
├── export_csv.php           # Audit-ready CSV file exporter
├── db_connect.php           # MySQL connection handler
├── register.php             # User registration & DB handler
├── login.php                # Passenger authentication with Bcrypt validation
├── send_otp.php             # PHPMailer 6-digit OTP delivery service
├── form.html                # Passenger grievance submission form
├── complaint.html           # Passenger local complaint catalog
├── complaint.js             # Client-side grievance management logic
├── index.html               # Main public landing page
├── PHPMailer/               # Embedded PHPMailer library
├── css/                     # Bootstrap, FontAwesome & custom stylesheets
├── js/                      # JavaScript bundles, plugins, and app handlers
├── images/                  # Static design assets & icons
└── uploads/                 # Storage repository for passenger-uploaded images
```

---

## 🗄 Database Schema (MySQL)

Ensure MySQL is running, then execute the following DDL script in your MySQL console or phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS finaldatabase;
USE finaldatabase;

-- 1. Grievances table
CREATE TABLE IF NOT EXISTS grievancetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mobile_no VARCHAR(15) NOT NULL,
    journey_details VARCHAR(50) DEFAULT 'PNR',
    pnr_no VARCHAR(20) NOT NULL,
    type_of_complaint VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) DEFAULT '',
    description TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'In Progress', 'Resolved') DEFAULT 'Pending',
    rating INT DEFAULT NULL,
    feedback TEXT DEFAULT NULL
);

-- 2. Registered users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    mobile_no VARCHAR(15) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Signup verification table
CREATE TABLE IF NOT EXISTS signuptable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile_number VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    otp VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Admin credentials table
CREATE TABLE IF NOT EXISTS admin_credentials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Seed initial admin user
INSERT IGNORE INTO admin_credentials (username, password) VALUES ('admin', 'admin123');
```

---

## 🚀 Getting Started & Installation

### Prerequisites
- **PHP** (v7.4 or v8.x)
- **MySQL** (v5.7+ or v8.0)
- **Python** (v3.8+) with `pip`
- *Optional:* XAMPP / WAMP / MAMP stack

### Step 1: Clone Repository
```bash
git clone https://github.com/<your-username>/Enhancing-RailMadad-with-AI-powered-complaint-management.git
cd Enhancing-RailMadad-with-AI-powered-complaint-management
```

### Step 2: Database Setup
1. Start your local MySQL service.
2. Import the schema provided in the [Database Schema](#-database-schema-mysql) section above:
   ```bash
   mysql -u root -p < schema.sql
   ```
3. Update [db_connect.php](db_connect.php) and [db.php](db.php) if your local MySQL has a non-default username or password.

### Step 3: Python Environment & Dependencies
Install the required computer vision libraries:
```bash
pip3 install opencv-python numpy
```

### Step 4: Launching the Application

#### Option A: Using PHP's Built-in Web Server (No XAMPP Needed)
From the root directory, run:
```bash
php -S localhost:8000
```
Then navigate to:
- **Passenger Portal:** `http://localhost:8000/index.html`
- **Grievance Form:** `http://localhost:8000/form.html`
- **User Tracking Dashboard:** `http://localhost:8000/user_dashboard.php`
- **Admin Login:** `http://localhost:8000/admin_login.html` *(User: `admin` | Pass: `admin123`)*

#### Option B: Using XAMPP
1. Move the project folder to `htdocs` (e.g., `C:/xampp/htdocs/railmadad` or `/Applications/XAMPP/xamppfiles/htdocs/railmadad`).
2. Start Apache and MySQL in XAMPP Control Panel.
3. Access `http://localhost/railmadad/index.html`.

---

## ⚙️ How It Works (Data & Processing Flow)

1. **Grievance Entry:** The passenger visits `form.html`, inputs their mobile number, journey PNR, selects a complaint category, writes a description, and attaches an image.
2. **Quality Inspection:**
   - On clicking submit, JavaScript intercepts the form submission via `event.preventDefault()`.
   - The photo is dispatched via AJAX `fetch()` to `upload.php`.
   - `upload.php` executes `blur_detection.py <image_path>`.
   - The Python script calculates image sharpness using OpenCV's Laplacian variance:
     $$\text{Var} = \sigma^2(\nabla^2 f(x, y))$$
   - If $\text{Var} < 500$, an alert notifies the passenger: *"Image is blurred! Please upload a clear image."* The upload is rejected.
   - If $\text{Var} \ge 500$, the script yields `"Uploaded image is VALID"`, and the form completes submission to `submit_grievance.php`.
3. **Database Insertion:** `submit_grievance.php` saves the record into MySQL's `grievancetable` with status `Pending`.
4. **Resolution & Feedback:**
   - The administrator logs into `admin_dashboard.php`, reviews the issue with photographic evidence, and updates the status to `In Progress` or `Resolved`.
   - The passenger searches their PNR on `user_dashboard.php`, sees the updated status, and submits a star rating and qualitative feedback.

---

## 🧠 AI & Computer Vision Implementation

The blur-detection engine is implemented in [blur_detection.py](blur_detection.py):

```python
import cv2
import sys

def is_blurry(image_path):
    img = cv2.imread(image_path, cv2.IMREAD_GRAYSCALE)
    if img is None:
        return "Error: Could not read image"

    laplacian_var = cv2.Laplacian(img, cv2.CV_64F).var()
    return "Uploaded image is BLUR" if laplacian_var < 500 else "Uploaded image is VALID"

if __name__ == "__main__":
    if len(sys.argv) > 1:
        print(is_blurry(sys.argv[1]))
```

- **Why Laplacian Variance?**
  The Laplacian operator computes the 2nd-order spatial derivatives of an image, highlighting regions of rapid intensity change (edges). Clear, focused images have high variance (sharp edges), while out-of-focus or motion-blurred images have smooth transitions resulting in a low variance score.

---

## 🔮 Future Scope & Modern AI Roadmap

- **Multimodal AI with Gemini API:** Automatically classify complaint category and verify photo-description coherence using Google's Gemini models.
- **Multilingual Speech-to-Text:** Support regional Indian languages (Hindi, Marathi, Tamil, Bengali) through voice recording and real-time translation.
- **Automated PNR Ingestion:** Integrate Indian Railways IRCTC API to autofill train number, coach, berth, and passenger name upon entering PNR.
- **Urgency Triaging:** Dynamic sentiment analysis on complaint descriptions to auto-escalate high-priority emergencies (e.g., Medical, Harassment) directly to the Train Superintendent or RPF.

---

## 📄 License
This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.
