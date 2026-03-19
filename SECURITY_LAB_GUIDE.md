# Security Lab Guide: City General Hospital Management System

This document outlines the security training scenarios and vulnerability assessment findings for the City General Hospital portal.

## 🛠 Vulnerability Analysis & Exploitation Scenarios

### 1. SQL Injection (SQLi)
- **Vulnerable Component**: `Hospital_Portal/login.php`
- **Description**: Insecure database query construction allows for authentication bypass.
- **Exploitation Scenario**:
  1. Navigate to the login page.
  2. Input: `admin' -- ` in the username field.
  3. Result: Unauthorized administrative access.

### 2. Command Injection
- **Vulnerable Component**: `System_Internal/server_health.php`
- **Description**: The diagnostic utility allows execution of arbitrary system commands.
- **Exploitation Scenario**:
  1. Access the utility.
  2. Input: `; ls -la /`
  3. Result: Directory listing of the root filesystem.

### 3. File Upload Vulnerability
- **Vulnerable Component**: `Hospital_Portal/order_medication.php`
- **Description**: Improper file extension validation during prescription upload.
- **Exploitation Scenario**:
  1. Create a script (e.g., `test.php`) with `<?php phpinfo(); ?>`.
  2. Upload as a "Prescription scan".
  3. Access the file via the server path to achieve remote code execution.

### 4. Insecure Direct Object Reference (IDOR)
- **Vulnerable Component**: `Hospital_Portal/view_records.php`
- **Description**: Lack of ownership verification for medical record access.
- **Exploitation Scenario**:
  1. Login as any patient.
  2. Modify the `patient_id` parameter in the URL (e.g., `?patient_id=2`).
  3. Result: Unauthorized access to other patients' sensitive health information.

---
**Disclaimer**: This information is provided strictly for educational and authorized penetration testing purposes. Use only in isolated lab environments.
