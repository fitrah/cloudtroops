# Graph Report - cloudtroops  (2026-09-22)

## Corpus Check
- cluster-only mode — file stats not available

## Summary
- 300 nodes · 443 edges · 38 communities (13 shown, 8 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Product
- composer.json
- User
- Illuminate\Database\Migrations\Migration
- scripts
- Feedback
- package.json
- Illuminate\Support\Str
- CloudTroops
- AppServiceProvider
- bootstrap/app.php
- logging.php
- Laravel Application
- Laravel Application
- ExampleTest
- console.php
- create.blade.php
- edit.blade.php
- login.blade.php
- register.blade.php
- products/show.blade.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 35 edges
2. `User` - 22 edges
3. `Feedback` - 16 edges
4. `ProductController` - 15 edges
5. `TestCase` - 12 edges
6. `FeedbackReceived` - 9 edges
7. `scripts` - 9 edges
8. `AuthController` - 8 edges
9. `FeedbackController` - 8 edges
10. `require-dev` - 8 edges

## Surprising Connections (you probably didn't know these)
- `FeedbackController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/FeedbackController.php → app/Http/Controllers/Controller.php
- `AdminController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AdminController.php → app/Http/Controllers/Controller.php
- `AuthController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AuthController.php → app/Http/Controllers/Controller.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Http/Controllers/Controller.php
- `ProductController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/ProductController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (38 total, 8 thin omitted)

### Community 0 - "Product"
Cohesion: 0.13
Nodes (13): AdminController, AuthController, Controller, DashboardController, ProductController, Product, Illuminate\Http\RedirectResponse, Illuminate\Http\Request (+5 more)

### Community 1 - "composer.json"
Cohesion: 0.05
Nodes (40): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+32 more)

### Community 2 - "User"
Cohesion: 0.10
Nodes (16): User, DatabaseSeeder, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Database\Seeder, Illuminate\Foundation\Auth\User, Illuminate\Foundation\Testing\RefreshDatabase (+8 more)

### Community 3 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.09
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 4 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 5 - "Feedback"
Cohesion: 0.16
Nodes (11): FeedbackController, FeedbackReceived, Feedback, Illuminate\Bus\Queueable, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Mail\Mailable (+3 more)

### Community 6 - "package.json"
Cohesion: 0.10
Nodes (20): concurrently, @laravel/multiplex, laravel-vite-plugin, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+12 more)

### Community 7 - "Illuminate\Support\Str"
Cohesion: 0.20
Nodes (6): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, Illuminate\Support\Str, Pdo\Mysql, static

### Community 8 - "CloudTroops"
Cohesion: 0.25
Nodes (7): CloudTroops, Current phase notes, Local setup, MVP loop, Phase 1 features, Stack, Verification

### Community 10 - "bootstrap/app.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware

### Community 11 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 12 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 13 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

## Knowledge Gaps
- **73 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+68 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 145 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **8 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `User`, `Feedback`?**
  _High betweenness centrality (0.050) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `Product`, `Feedback`, `Illuminate\Support\Str`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._
- **Why does `scripts` connect `scripts` to `composer.json`?**
  _High betweenness centrality (0.029) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _73 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Product` be split into smaller, more focused modules?**
  _Cohesion score 0.13124274099883856 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.04878048780487805 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.09982174688057041 - nodes in this community are weakly interconnected._