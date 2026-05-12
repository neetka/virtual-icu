# 🏥 Virtual Visits to ICU

A professional-grade, secure healthcare SaaS platform built with Laravel to enable virtual video consultations between ICU patients and their family members. This system bridges the gap during restricted hospital visiting hours, ensuring families stay connected with their loved ones through secure, doctor-approved video sessions.

---

## ✨ Key Features

### 👤 Role-Based Dashboards
- **Admin Portal**: Complete oversight of the platform. Manage users (Doctors, Families), patient records, and monitor all visit activity.
- **Doctor Portal**: Manage assigned patients, review visit requests, and approve/reject sessions based on patient condition.
- **Family Portal**: Track a loved one's status and schedule virtual visits easily.

### 📹 Secure Video Integration
- Integrated with **Jitsi Meet API** for seamless, encrypted video conferencing.
- Dynamic room generation with unique tokens.
- One-click join for authorized participants.

### 🏥 Medical Management
- Detailed patient records including ICU room numbers, medical status, and condition notes.
- Automatic assignment of patients to doctors and family members.
- Approval workflow for all visit requests to ensure medical priority.

---

## 🛠 Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Tailwind CSS 3.4 (Custom Medical Design System), Alpine.js
- **Database**: SQLite / MySQL
- **Conferencing**: Jitsi Meet External API

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM

### Installation

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd virtual-icu
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Build Assets**
   ```bash
   npm run build
   ```

6. **Start the Server**
   ```bash
   php artisan serve
   ```

---

## 🔑 Demo Credentials (Seeded Data)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@virtualicu.com` | `password` |
| **Doctor** | `doctor1@virtualicu.com` | `password` |
| **Family** | `family1@virtualicu.com` | `password` |

---

## 🎨 Design System
The platform uses a custom healthcare-grade palette:
- **Primary Blue**: `#2563EB` (Trust & Professionalism)
- **Healthcare Cyan**: `#06B6D4` (Cleanliness & Modernity)
- **Surface Gray**: `#F8FAFC` (Soft, non-distracting backgrounds)
- **Typography**: Inter (Modern, highly readable)

---

## 🛡 Security
- Role-based Access Control (RBAC) via custom middleware.
- CSRF Protection on all forms.
- Encrypted Video Room IDs.
- Secure session management.

---
Developed with ❤️ for the healthcare community.
