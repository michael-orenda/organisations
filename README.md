# Organisations Package for Laravel

A reusable Laravel package for managing hierarchical organisations, subsidiaries, branches, and departments.  
It provides an **API + optional web routes** to create, update, and query organisations with parent–child relationships.

---

## ✨ Features

- Organisation model with **recursive parent/child hierarchy**
- RESTful API endpoints (CRUD)
- Ancestors & descendants queries
- Optional web routes (for browser usage)
- Configurable middleware (API + Web)
- OpenAPI (`openapi.yaml`) documentation included in `/docs`

---

## 📦 Installation

Require the package (assuming local path during development):

```bash
composer require rminchrist/organisations
