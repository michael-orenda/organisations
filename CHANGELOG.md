# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Added
- Initial package structure with PSR-4 autoloading
- Organisation model with recursive parent/child relationship
- Migrations for `organisations` table
- RESTful API resource routes
- Ancestors and descendants endpoints
- Config file (`config/organisations.php`) with middleware options
- OpenAPI documentation (`docs/openapi.yaml`)
- Web routes (optional, using `web` middleware)
- Full test coverage for CRUD and hierarchy queries

---

## [1.0.0] - 2025-09-30

### Added
- First stable release of the Organisations package
- Core features: Organisations CRUD, hierarchy, API + Web routes
- Published config and migrations
- OpenAPI documentation

---

## [0.1.0] - 2025-09-28

### Added
- Proof-of-concept package scaffold
- Basic Organisation model and migration
