# City General Hospital - Patient Management Portal

## Overview
City General Hospital (CGH) is proud to present its new integrated Patient Management Portal. This system is designed to provide a seamless experience for our patients and healthcare providers, ensuring efficient management of medical records, appointments, and prescriptions.

## Key Features
- **Patient Dashboard**: View personalized health summaries and upcoming appointments.
- **Appointment Scheduling**: Book and manage visits with our world-class medical staff.
- **Prescription Management**: Easily request and track medication orders.
- **Electronic Health Records (EHR)**: Securely access and review past medical records and diagnostic results.
- **Account Security**: Update personal information and manage account preferences.

## System Components
- **Web Portal**: Responsive interface for patients and staff.
- **Database Engine**: Robust MySQL backend for secure data storage.
- **Diagnostic Utilities**: Integrated system health and connectivity monitoring tools.

---

## Deployment Guide

### Prerequisites
- PHP 8.x
- MySQL / MariaDB
- Web Server (Apache/Nginx)

### Installation
1. **Clone the Repository**:
   ```bash
   git clone https://github.com/your-repo/City-General-Hospital.git
   ```
2. **Web Server Setup**:
   Move the `Hospital_Portal` directory to your web root (e.g., `/var/www/html/` or XAMPP's `htdocs`).
3. **Database Configuration**:
   - Create a new database: `hospital_db`.
   - Import the schema from `Database_Setup/hospital_database.sql`.
4. **Access the Portal**:
   Navigate to `http://localhost/Hospital_Portal/` in your browser.

## Internal Tools
Authorized system administrators can access diagnostic tools located in the `System_Internal` directory for server health monitoring.

---

## Security Disclaimer
This application is part of the **Security Awareness and Training Program**. It is designed to demonstrate common web application architectural patterns and provide a platform for security researchers to conduct authorized assessments.

For detailed security assessment guidelines and identified training scenarios, please refer to [SECURITY_LAB_GUIDE.md](./SECURITY_LAB_GUIDE.md).

---
## License
Released under the MIT License.
