# 🎓 University Management System — Backend API

A complete backend system designed for managing university operations including students, academic decisions, graduation projects, and administrative staff workflows.

Developed as a **REST API** to integrate with any frontend client (React / Vue / Angular, etc.).

> 📌 Real Client — Private Higher Education Institution


## 🚀 Key Features

- Student lifecycle management with full academic details  
- Multi-role staff access with secure authorization  
- Academic decisions with prerequisite validation  
- Support for general & specialized majors  
- Track student academic progress dynamically  
- Graduation project management and committee assignments  
- Fully documented REST API using **Swagger UI**
- Scalable structure suitable for real universities



## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Backend Framework | Laravel (API-Oriented Architecture) |
| Authentication | **JWT Auth** using `tymon/jwt-auth` |
| Database | MySQL |
| API Documentation | Swagger UI |
| Testing (planned) | PHPUnit Feature Tests |


## 🧩 System Architecture

- Clean modular folder structure for scalability
- Frontend-agnostic — integrates with any UI framework
- Validation-first approach for business logic



## 🔐 Authentication & Authorization

- JWT-based authentication for secure access tokens
- Role-based access for university staff
- Enforced policies to protect sensitive data


## 📘 API Documentation

Swagger UI included for interactive testing & endpoint exploration  
Accessible through:
/api/documentation


## 🗄️ Database Design

Entity-Relationship design covers:
- Students
- Academic Majors (General & Specialized)
- Graduation Projects
- Academic Decisions with type-based rules
- Project Committees & Evaluation
- Staff & Role Permissions

> ERD Visual Diagram will be added soon.


## 👩‍💻 Author Role — *Full Project Ownership*

- Direct communication with the client to gather requirements
- System analysis & business rules modeling
- Database design & backend implementation
- API documentation & continuous improvements

> Fully built from scratch and continuously updated based on real client needs.

---

## ▶️ How to Run Locally

```bash
git clone https://github.com/nagham-barhoum/university-management-system.git
cd university-management-system
```

cp .env.example .env
composer install
php artisan key:generate

# Configure DB in .env then:
php artisan migrate

# Run the API server
php artisan serve
Swagger UI will be available at:

bash
Copy code
http://localhost:8000/api/documentation
📌 Future Enhancements
Add Feature Tests for core modules

Add caching to improve performance

Add audit logging for decision history

⭐ Purpose
This project showcases advanced backend development capabilities using Laravel to build an enterprise-level system for higher education management.

