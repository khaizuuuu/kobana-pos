# Graph Report - antigravity  (2026-12-08)

## Corpus Check
- 163 files · ~85,014 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1242 nodes · 1709 edges · 128 communities (65 shown, 63 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 64 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Database Migrations & Schema
- Helpers & Core Domain Models
- Architecture Best Practices
- Docker & VPS Deployment
- POS User Guide Documentation
- Blade Views & UI Conventions
- Seeders & Data Init
- Local Setup & Seeder Guide
- Environment Setup Checklists
- SRS Requirements & RBAC Spec
- Dataset Import Command & Helpers
- Core Eloquent Models
- System Spec & Acceptance Docs
- Operational Cash Controller
- User Model & App Provider
- Agent Context & Conventions
- Docker Compose Service Config
- POS Transaction Controller
- Category Management Controller
- FP-Growth Models & Relations
- ERD & Database Table Spec
- Feature & Cash Test Suites
- Auth Login & Password Flow
- Dashboard Analytics Tests
- Branch Management Controller
- Agent Git & Boost Rules
- Skill
- Apply Cross-Site Request Forgery Pr
- cache.php
- 1 Pendahuluan
- 1 Definisi Aktor Sistem
- BranchAndPaymentTest
- BranchController.php
- MenuController
- A Validation  HTTP input
- App\Models\Branch
- ImportDatasetCommand.php
- Config
- Advanced Query Best Practices
- Back Off Transient Failures
- Basic Usage
- 1 Arsitektur Perangkat Lunak Tingka
- Do Things the Laravel Way
- Caching Best Practices
- Add Indexes for Measured Query Patt
- Apply Global Scopes Sparingly
- Define Foreign-Key Constraints Deli
- require
- Stage2SecurityAuditTest
- bootstrap/app.php
- Documentation Files
- Add Context to Exception Classes
- Bound Work Inside the Task
- Endpoint Tests
- Database
- container_name
- AuthAndUserManagementTest
- ReportController.php
- Choose Between cursor and lazy
- Http Client
- Assert the Delivery Mode
- Convention and Style Best Practices
- Arrange Act Assert
- Common Errors
- Assertions
- condition
- container_name
- driver
- command
- command
- A plaintext env file committed to t
- Consistency First
- Naming
- Consistency First
- MasterDataTest
- Composer
- RoleMiddleware.php
- application
- Data Providers
- docker-compose.yml
- build
- PHPUnit\Framework\TestCase
- .mcp.json
- branches/create.blade.php
- branches/edit.blade.php
- Security
- entrypoint.sh
- layouts.guest
- partials.swal
- change-password.blade.php
- branches/index.blade.php
- categories/create.blade.php
- categories/edit.blade.php
- categories/index.blade.php
- dashboard/index.blade.php
- imports/index.blade.php
- guest.blade.php
- menus/create.blade.php
- menus/edit.blade.php
- menus/index.blade.php
- operational-cash/create.blade.php
- operational-cash/edit.blade.php
- operational-cash/index.blade.php
- reports/index.blade.php
- transactions/create.blade.php
- transactions/edit.blade.php
- transactions/index.blade.php
- transactions/show.blade.php
- users/create.blade.php
- users/edit.blade.php
- users/index.blade.php
- Robots

## God Nodes (most connected - your core abstractions)
1. `Panduan Penggunaan` - 32 edges
2. `Readme` - 30 edges
3. `Prd` - 29 edges
4. `User` - 28 edges
5. `Claude` - 25 edges
6. `Kobana Prd Erd Prompt` - 23 edges
7. `Transaction` - 22 edges
8. `Skill` - 22 edges
9. `Erd` - 19 edges
10. `Menu` - 18 edges

## Surprising Connections (you probably didn't know these)
- `Configure Failover Cache Stores in Production` --conceptually_related_to--> `config`  [INFERRED]
  .claude/skills/laravel-best-practices/rules/caching.md → composer.json
- `Configuration Best Practices` --conceptually_related_to--> `config`  [INFERRED]
  .claude/skills/laravel-best-practices/rules/config.md → composer.json
- `Configure Time-Based Retry Limits Deliberately` --conceptually_related_to--> `config`  [INFERRED]
  .claude/skills/laravel-best-practices/rules/queue-jobs.md → composer.json
- `Group Shared Configuration` --conceptually_related_to--> `config`  [INFERRED]
  .claude/skills/laravel-best-practices/rules/scheduling.md → composer.json
- `Laravel Best Practices` --conceptually_related_to--> `laravel`  [INFERRED]
  .claude/skills/laravel-best-practices/SKILL.md → composer.json

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Active Branch Query Consumers** — graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_branch_model, graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_dashboardcontroller, graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_transactioncontroller, graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_operationalcashcontroller, graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_reportcontroller, graphify_out_memory_query_20261207_144512_e279a4e6_darimana_data_cabang_di_dapatkan_usercontroller [EXTRACTED 1.00]

## Communities (128 total, 63 thin omitted)

### Community 0 - "Database Migrations & Schema"
Cohesion: 0.06
Nodes (25): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+17 more)

### Community 1 - "Helpers & Core Domain Models"
Cohesion: 0.05
Nodes (9): format_rupiah(), Branch, FpAnalysis, FpAssociationRule, FpFrequentItemset, ImportLog, OperationalCash, TransactionItem (+1 more)

### Community 2 - "Architecture Best Practices"
Cohesion: 0.04
Nodes (48): Architecture Best Practices, Depend on Contracts at Boundaries, Architecture, Extract Focused Business Operations, Follow Framework Conventions, Inject Required Dependencies, Specify a Deterministic Sort Order, Use Atomic Locks for Race Conditions (+40 more)

### Community 3 - "Docker & VPS Deployment"
Cohesion: 0.05
Nodes (33): format_tanggal(), nama_hari(), Transaction, Cache Event Discovery During Production Deployment, Dispatch Queued Notifications After Commit, Events Notifications, Events and Notifications Best Practices, Implement HasLocalePreference on Notifiable Models (+25 more)

### Community 4 - "POS User Guide Documentation"
Cohesion: 0.07
Nodes (31): kobana-app (PHP 8.3-FPM Alpine), kobana-db (MySQL 8.0), Persistent Volume db_data, Standard TCP/IP Direct Connection, Docker Compose Multi-Container Stack, DuckDNS Free Subdomain, FP-Growth Processing, Let's Encrypt & Certbot SSL (+23 more)

### Community 5 - "Blade Views & UI Conventions"
Cohesion: 0.06
Nodes (33): 10 Manajemen Pengguna User  Profil, 11 Tips  Troubleshooting, 1 Akses Sistem  Akun Pengguna, 2 Dashboard Analitik, 3 Kasir  Input Transaksi Baru POS, 4 Riwayat  Detail Transaksi, 5 Kas  Belanja Harian Warung Petty Cash  Tabungan, 6 Master Menu  Master Kategori (+25 more)

### Community 6 - "Seeders & Data Init"
Cohesion: 0.08
Nodes (30): Build and Deploy, Blade and View Best Practices, Blade Views, Prefer Components for Explicit Interfaces, Return Blade Fragments for Partial Rendering, Share Compatible View Data with a View Composer, Share Parent Component Props with aware, Use attributes-merge in Component Templates (+22 more)

### Community 7 - "Local Setup & Seeder Guide"
Cohesion: 0.07
Nodes (30): 1 Clone  ekstrak repositori, 2 Install dependency PHP, 3 Salin file environment, 4 Generate application key, 5 Jalankan migrasi  seeder, 6 Opsional Jalankan development server, Algoritma FP-Growth, Analisis FP-Growth analysisfp-growth admin  owner (+22 more)

### Community 8 - "Environment Setup Checklists"
Cohesion: 0.13
Nodes (5): FpGrowthService, FpTreeNode, DatabaseSeeder, DummyDataSeeder, FpGrowthServiceTest

### Community 9 - "SRS Requirements & RBAC Spec"
Cohesion: 0.08
Nodes (27): Adding a cache to an existing environment, Adding a database to an existing environment, Checklists for Multi-Step Operations, Custom domain setup, Checklists, Full environment setup app  database  cache  domain, New app from scratch, Application Setup (+19 more)

### Community 10 - "Dataset Import Command & Helpers"
Cohesion: 0.07
Nodes (27): 1 Informasi Dokumen  Riwayat Versi, 21 Latar Belakang, 22 Pernyataan Masalah Problem Statement, 2 Latar Belakang  Pernyataan Masalah, 31 Persona Pengguna, 32 Matriks Hak Akses Role-Based Access Control, 3 Profil Pengguna User Personas  Matriks Hak Akses, 61 Formula Transaksi Kasir (+19 more)

### Community 11 - "Core Eloquent Models"
Cohesion: 0.09
Nodes (23): 10 Kriteria penerimaan acceptance criteria, 11 Fase pengerjaan kerjakan berurutan, 1 Peran  tujuan, 2 Pengguna  peran, 3 Tech stack, 4 Skema database ERD, 5 Impor dataset, 7 Kebutuhan non-fungsional (+15 more)

### Community 12 - "System Spec & Acceptance Docs"
Cohesion: 0.10
Nodes (3): User, DashboardAnalyticsTest, ReportTest

### Community 13 - "Operational Cash Controller"
Cohesion: 0.15
Nodes (9): AppServiceProvider, {closure#10}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+1 more)

### Community 14 - "User Model & App Provider"
Cohesion: 0.11
Nodes (19): APIs  Eloquent Resources, Application Structure  Architecture, Conventions, Deployment, Claude, Foundational Context, Frontend Bundling, Model Creation (+11 more)

### Community 15 - "Agent Context & Conventions"
Cohesion: 0.11
Nodes (19): command, container_name, environment, healthcheck, image, networks, ports, restart (+11 more)

### Community 16 - "Docker Compose Service Config"
Cohesion: 0.17
Nodes (3): {closure#1}(), {closure#4}(), TransactionController

### Community 21 - "ERD & Database Table Spec"
Cohesion: 0.16
Nodes (3): ExampleTest, OperationalCashTest, TestCase

### Community 24 - "Dashboard Analytics Tests"
Cohesion: 0.19
Nodes (10): Git, GitHub, VS Code, Agent, AGENTS.md, Claude, Setup, Agent (+2 more)

### Community 25 - "Branch Management Controller"
Cohesion: 0.15
Nodes (13): 11 Entitas Luar External Entities, 12 Penyimpanan Data Data Stores, 1 Notasi  Entitas Sistem, 2 DFD Level 0  Diagram Konteks Context Diagram, 3 DFD Level 1  Dekomposisi Sistem Utama, 41 Dekomposisi Proses 30 Pemrosesan Transaksi POS  Pembayaran QRIS Kamera, 42 Dekomposisi Proses 40 Pencatatan Kas  Belanja Harian Warung, 43 Dekomposisi Proses 50 Pipeline Algoritma FP-Growth (+5 more)

### Community 26 - "Agent Git & Boost Rules"
Cohesion: 0.20
Nodes (9): Controller, B Controllers  routing, Routing, Keep Controllers Focused on HTTP Concerns, Organize Controllers Around Resources, Routing and Controller Best Practices, Scope Nested Bindings, Use Implicit Route Model Binding (+1 more)

### Community 28 - "Skill"
Cohesion: 0.17
Nodes (12): Skill, Edge cases, Glob mapping, Ground Rules read before you start, Infer Conventions, Process, Step 0 Orient, Step 1 Predefined sweep (+4 more)

### Community 29 - "Apply Cross-Site Request Forgery Pr"
Cohesion: 0.17
Nodes (12): Apply Cross-Site Request Forgery Protection, Audit Dependencies, Authorize Protected Actions, Bind Query Parameters, Control Mass Assignment, Security, Encrypt Sensitive Attributes When Appropriate, Escape Output in Its Context (+4 more)

### Community 31 - "1 Pendahuluan"
Cohesion: 0.17
Nodes (12): 1 Pendahuluan, 2 AD-01 Autentikasi Pengguna  Penentuan Akses Cabang, 3 AD-02 Transaksi Penjualan Kasir POS  Pembayaran Tunai Cash, 4 AD-03 Transaksi Kasir POS  Pembayaran QRIS  Kamera Bukti, 5 AD-04 Pengelolaan Kas Kecil  Belanja Harian Warung, 6 AD-05 Pipeline Komputasi Data Mining FP-Growth, 7 AD-06 Monitoring Dasbor Analitik  Filter Cabang, 8 AD-07 Impor Massal Dataset Penjualan Excel (+4 more)

### Community 32 - "1 Definisi Aktor Sistem"
Cohesion: 0.17
Nodes (12): 1 Definisi Aktor Sistem, 2 Diagram Use Case Mermaid Diagram, 3 Matriks Keterlacakan Traceability Matrix, 4 Spesifikasi Kasus Penggunaan Rinci Use Case Specifications, Analisis Interaksi Aktor  Sistem POS Kobana, Use Case, Kobana Fried Chicken, UC-04 Transaksi Penjualan Kasir POS (+4 more)

### Community 36 - "A Validation  HTTP input"
Cohesion: 0.18
Nodes (11): A Validation  HTTP input, C Authorization, D Eloquent  models, Detection Checklist, Checklist, E Architecture  organization, F Frontend  views, G Database  migrations (+3 more)

### Community 37 - "App\Models\Branch"
Cohesion: 0.18
Nodes (11): App\Models\Branch, BranchController, branches Table, DashboardController, Database\Seeders\DummyDataSeeder, Kobana Branches (KBN01, KBN02, KBN03), 2026_04_03_000001_create_branches_and_add_branch_payment_columns.php, OperationalCashController (+3 more)

### Community 39 - "Config"
Cohesion: 0.20
Nodes (10): Config, Configuration and Resources, CSS-First Configuration, pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader (+2 more)

### Community 40 - "Advanced Query Best Practices"
Cohesion: 0.20
Nodes (10): Advanced Query Best Practices, Combine Related Counts with Conditional Aggregates, Compare whereHas with an IN Subquery, Consider a Correlated Subquery for Has-Many Ordering, Create Dynamic Relationships with a Subquery Foreign Key, Design Composite Indexes for the Query, Advanced Queries, Measure Two Simple Queries Against One Complex Query (+2 more)

### Community 41 - "Back Off Transient Failures"
Cohesion: 0.20
Nodes (10): Back Off Transient Failures, Batch Jobs for Group Coordination, Configure Time-Based Retry Limits Deliberately, Queue Jobs, Handle Terminal Failure When Needed, Keep Reservation Time Longer Than Execution Time, Queue and Job Best Practices, Rate Limit External Calls (+2 more)

### Community 42 - "Basic Usage"
Cohesion: 0.20
Nodes (10): Basic Usage, Common Pitfalls, Dark Mode, Skill, Documentation, Import Syntax, Replaced Utilities, Spacing (+2 more)

### Community 43 - "1 Arsitektur Perangkat Lunak Tingka"
Cohesion: 0.20
Nodes (10): 1 Arsitektur Perangkat Lunak Tingkat Tinggi High-Level Architecture, 21 Sekuensial 1 Transaksi Kasir POS dengan Pembayaran QRIS  Kamera Bukti, 22 Sekuensial 2 Pencatatan Kas Operasional Harian  Saldo Kas Warung, 23 Sekuensial 3 Pipeline Algoritma FP-Growth Data Mining Keranjang Belanja, 2 Diagram Sekuensial Sequence Diagrams, 3 Pemetaan Direktori  Komponen Kode Component Mapping, Arsitektur Sistem  Diagram Sekuensial, Desain Perangkat Lunak  Alur Interaksi Komponen (+2 more)

### Community 44 - "Do Things the Laravel Way"
Cohesion: 0.22
Nodes (9): Do Things the Laravel Way, Laravel Boost Guidelines, Laravel Pint Code Formatter, Deploying with Laravel Cloud, Built-in Laravel Assertion Methods, Finding Features, How to Find Test Framework Features, laravel (+1 more)

### Community 45 - "Caching Best Practices"
Cohesion: 0.22
Nodes (9): Caching Best Practices, Configure Failover Cache Stores in Production, Consider Cacheflexible for Stale-While-Revalidate, Caching, Use Cache Tags to Invalidate Related Groups, Use Cacheadd for Atomic Conditional Writes, Use Cachememo to Avoid Redundant Hits Within an Execution, Use Cacheremember for Cache-Aside Reads (+1 more)

### Community 46 - "Add Indexes for Measured Query Patt"
Cohesion: 0.22
Nodes (9): Add Indexes for Measured Query Patterns, Count Relationships Without Loading Them, Database Performance Best Practices, Db Performance, Eager Load Relationships Before Iterating, Keep Queries Out of Blade Templates, Prevent Lazy Loading in Development, Process Large Data Sets Incrementally (+1 more)

### Community 47 - "Apply Global Scopes Sparingly"
Cohesion: 0.22
Nodes (9): Apply Global Scopes Sparingly, Cast Date and Time Attributes, Define Attribute Casts, Define Precise Relationship Types, Eloquent, Eloquent Best Practices, Keep Application Queries Model-Aware, Use Local Scopes for Reusable Queries (+1 more)

### Community 48 - "Define Foreign-Key Constraints Deli"
Cohesion: 0.22
Nodes (9): Define Foreign-Key Constraints Deliberately, Design Indexes for Real Queries, Migrations, Keep Migrations Focused, Make Rollbacks Honest, Migration Best Practices, Mirror Defaults Only When Unsaved Models Need Them, Stage Changes That Affect Existing Rows (+1 more)

### Community 49 - "require"
Cohesion: 0.22
Nodes (9): require, laravel/framework, laravel/tinker, php, phpoffice/phpspreadsheet, 4 Kebutuhan Fungsional Functional Requirements, 5 Kebutuhan Non-Fungsional Non-Functional Requirements, Product Requirements Document PRD (+1 more)

### Community 51 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 52 - "Documentation Files"
Cohesion: 0.25
Nodes (8): Documentation Files, Read Environment Variables in Configuration Files, autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 53 - "Add Context to Exception Classes"
Cohesion: 0.25
Nodes (8): Add Context to Exception Classes, Choose Where to Report and Render Exceptions, Define JSON Rendering for API Routes, Error Handling, Error Handling Best Practices, Mark Exceptions the Handler Should Not Report, Prevent Duplicate Reports of One Exception Instance, Throttle High-Volume Exception Reports

### Community 54 - "Bound Work Inside the Task"
Cohesion: 0.25
Nodes (8): Bound Work Inside the Task, Scheduling, Group Shared Configuration, Prevent Unwanted Overlap, Restrict Tasks by Environment, Run a Task on One Server, Run Eligible Commands in the Background, Task Scheduling Best Practices

### Community 55 - "Endpoint Tests"
Cohesion: 0.25
Nodes (8): Endpoint Tests, Endpoint Coverage, Endpoint Tests, How to Write the Test, Tenant Isolation, Test Authorization at the Policy Level, Testing Validation, Which Layer Owns Which Case

### Community 56 - "Database"
Cohesion: 0.25
Nodes (8): Database, Isolation, Fakes Mocks and Determinism, Framework Fakes, How to Isolate a Dependency, Mocking, Outbound HTTP Testing, Time and Randomness

### Community 57 - "container_name"
Cohesion: 0.25
Nodes (8): container_name, depends_on, image, networks, ports, restart, volumes, nginx

### Community 60 - "Choose Between cursor and lazy"
Cohesion: 0.29
Nodes (7): Choose Between cursor and lazy, Collection Best Practices, Collections, Use CollectedBy for Custom Collection Classes, Use Higher-Order Messages for Simple Operations, Use lazyById When Updating Records While Iterating, Use toQuery for Bulk Operations on Collections

### Community 61 - "Http Client"
Cohesion: 0.29
Nodes (7): Http Client, Fake HTTP Requests in Tests, Handle Errors Explicitly, HTTP Client Best Practices, Pool Independent Requests, Retry Only Safe Operations, Set Explicit Timeouts

### Community 62 - "Assert the Delivery Mode"
Cohesion: 0.29
Nodes (7): Assert the Delivery Mode, Dispatch Queued Mail After Commit, Mail, Mail Best Practices, Queue Slow Mail Delivery, Separate Content and Delivery Tests, Use Markdown Mailables When They Fit

### Community 63 - "Convention and Style Best Practices"
Cohesion: 0.29
Nodes (7): Convention and Style Best Practices, Style, Follow Project Naming Conventions, Keep Presentation Code Maintainable, Prefer Clear Idiomatic Syntax, Use Utilities When They Clarify Intent, Write Comments That Explain Why

### Community 64 - "Arrange Act Assert"
Cohesion: 0.29
Nodes (7): Arrange Act Assert, Assert a Known Value, Assert the Complete Result, Assertions, Assertions, How to Find the Correct Assertion, Named Response Assertions

### Community 65 - "Common Errors"
Cohesion: 0.29
Nodes (7): Common Errors, Performance, Global Fakes, How to Find a Slow Test, How to Run the Suite in Parallel, Test Environment, Test Suite Performance

### Community 66 - "Assertions"
Cohesion: 0.29
Nodes (7): Assertions, Coverage, Data and Determinism, Review, Names and Structure, Reviewing Tests, Test Value

### Community 67 - "condition"
Cohesion: 0.33
Nodes (7): condition, depends_on, condition, app, db, depends_on, depends_on

### Community 68 - "container_name"
Cohesion: 0.29
Nodes (7): container_name, environment, networks, restart, volumes, working_dir, app

### Community 69 - "driver"
Cohesion: 0.29
Nodes (7): driver, driver, driver, volumes, db_data, storage_data, storage_logs

### Community 70 - "command"
Cohesion: 0.29
Nodes (7): command, container_name, networks, restart, volumes, working_dir, queue

### Community 71 - "command"
Cohesion: 0.29
Nodes (7): command, container_name, networks, restart, volumes, working_dir, scheduler

### Community 72 - "A plaintext env file committed to t"
Cohesion: 0.33
Nodes (6): A plaintext env file committed to the repository, Configuration Best Practices, Config, Name Repeated Domain Values, Protect Production Secrets, Use Appenvironment for Environment Checks

### Community 73 - "Consistency First"
Cohesion: 0.33
Nodes (6): Consistency First, Decision Rules, Skill, How to Apply, Laravel Best Practices, Rule Index

### Community 74 - "Naming"
Cohesion: 0.33
Nodes (6): Naming, File Layout, Grouping, Naming and Structure, Naming Tests, Test Class and Methods

### Community 75 - "Consistency First"
Cohesion: 0.33
Nodes (6): Consistency First, Skill, How to Apply, Rule Index, Testing Best Practices, What to Test

### Community 77 - "Composer"
Cohesion: 0.40
Nodes (5): Composer, Laravel Application, PHP, php.new Installer, Laravel Boost

### Community 80 - "Data Providers"
Cohesion: 0.40
Nodes (5): Data Providers, Test Data, Each Test Makes Its Own Data, Factories and Test Data, Record Construction

### Community 82 - "docker-compose.yml"
Cohesion: 0.40
Nodes (4): driver, networks, kobana-net, services

### Community 83 - "build"
Cohesion: 0.60
Nodes (5): build, context, dockerfile, build, build

## Knowledge Gaps
- **481 isolated node(s):** `layouts.app`, `layouts.app`, `layouts.app`, `layouts.app`, `layouts.app` (+476 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 770 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **63 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Transaction` connect `Docker & VPS Deployment` to `Helpers & Core Domain Models`, `System Spec & Acceptance Docs`, `Docker Compose Service Config`, `Category Management Controller`, `ReportController.php`?**
  _High betweenness centrality (0.038) - this node is a cross-community bridge._
- **What connects `layouts.app`, `layouts.app`, `layouts.app` to the rest of the system?**
  _481 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Database Migrations & Schema` be split into smaller, more focused modules?**
  _Cohesion score 0.05737704918032787 - nodes in this community are weakly interconnected._
- **Why does `require` connect `require` to `Architecture Best Practices`?**
  _High betweenness centrality (0.028) - this node is a cross-community bridge._
- **Should `Helpers & Core Domain Models` be split into smaller, more focused modules?**
  _Cohesion score 0.05310734463276836 - nodes in this community are weakly interconnected._
- **Why does `config` connect `Config` to `Architecture Best Practices`, `A plaintext env file committed to t`, `Back Off Transient Failures`, `Caching Best Practices`, `Documentation Files`, `Bound Work Inside the Task`?**
  _High betweenness centrality (0.026) - this node is a cross-community bridge._
- **Should `Architecture Best Practices` be split into smaller, more focused modules?**
  _Cohesion score 0.04081632653061224 - nodes in this community are weakly interconnected._