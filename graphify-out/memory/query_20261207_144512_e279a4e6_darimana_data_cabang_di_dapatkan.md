---
type: "query"
date: "2026-12-07T14:45:12.626834+00:00"
question: "darimana data cabang di dapatkan"
contributor: "graphify"
outcome: "useful"
source_nodes: ["Branch", "DummyDataSeeder", "2026_04_03_000001_create_branches_and_add_branch_payment_columns.php"]
---

# Q: darimana data cabang di dapatkan

## Answer

Query expanded from graph vocab: [branch, branches, cabang, seeder]. Data cabang disimpan di tabel branches (migrasi 2026_04_03_000001_create_branches_and_add_branch_payment_columns.php, model App\Models\Branch) dan hanya diisi dari Database\Seeders\DummyDataSeeder (KBN01 Kobana Pusat, KBN02 Kobana Sukun, KBN03 Kobana Dinoyo). Belum ada BranchController atau UI CRUD cabang; DashboardController, TransactionController, OperationalCashController, ReportController, dan UserController hanya membaca Branch::where('is_active', true).

## Outcome

- Signal: useful

## Source Nodes

- Branch
- DummyDataSeeder
- 2026_04_03_000001_create_branches_and_add_branch_payment_columns.php