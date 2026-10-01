# Graph Report - cloudtroops  (2026-09-22)

## Corpus Check
- cluster-only mode — file stats not available

## Summary
- 253 nodes · 333 edges · 35 communities (11 shown, 8 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Product
- composer.json
- User
- scripts
- Illuminate\Database\Migrations\Migration
- package.json
- FeedbackReceived
- config
- AppServiceProvider
- TestCase
- bootstrap/app.php
- logging.php
- ExampleTest
- console.php
- create.blade.php
- edit.blade.php
- login.blade.php
- register.blade.php
- products/show.blade.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 22 edges
2. `ProductController` - 15 edges
3. `User` - 12 edges
4. `FeedbackReceived` - 9 edges
5. `scripts` - 9 edges
6. `require-dev` - 8 edges
7. `AuthController` - 7 edges
8. `setup` - 7 edges
9. `FeedbackController` - 5 edges
10. `UserFactory` - 5 edges

## Surprising Connections (you probably didn't know these)
- `AuthController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AuthController.php → app/Http/Controllers/Controller.php
- `ExampleTest` --inherits--> `TestCase`  [EXTRACTED]
  tests/Feature/ExampleTest.php → tests/TestCase.php

## Import Cycles
- None detected.

## Communities (35 total, 8 thin omitted)

### Community 0 - "Product"
Cohesion: 0.13
Nodes (14): AuthController, Controller, DashboardController, FeedbackController, ProductController, Product, Controller, Illuminate\Http\RedirectResponse (+6 more)

### Community 1 - "composer.json"
Cohesion: 0.06
Nodes (33): autoload, autoload-dev, psr-4, psr-4, description, extra, laravel, keywords (+25 more)

### Community 2 - "User"
Cohesion: 0.09
Nodes (14): User, UserFactory, DatabaseSeeder, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Database\Seeder (+6 more)

### Community 3 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 4 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 5 - "package.json"
Cohesion: 0.10
Nodes (20): concurrently, @laravel/multiplex, laravel-vite-plugin, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+12 more)

### Community 6 - "FeedbackReceived"
Cohesion: 0.21
Nodes (9): FeedbackReceived, Feedback, Illuminate\Bus\Queueable, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Mail\Mailable, Illuminate\Queue\SerializesModels (+1 more)

### Community 7 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 9 - "TestCase"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Testing\TestCase, ExampleTest, TestCase

### Community 10 - "bootstrap/app.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware

### Community 11 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

## Knowledge Gaps
- **63 isolated node(s):** `description`, `dont-discover`, `license`, `minimum-stability`, `name` (+58 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 125 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **8 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `scripts` connect `scripts` to `composer.json`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **Why does `Product` connect `Product` to `User`, `FeedbackReceived`?**
  _High betweenness centrality (0.031) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `Product`, `FeedbackReceived`?**
  _High betweenness centrality (0.024) - this node is a cross-community bridge._
- **What connects `description`, `dont-discover`, `license` to the rest of the system?**
  _63 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Product` be split into smaller, more focused modules?**
  _Cohesion score 0.12692307692307692 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.058823529411764705 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.09401709401709402 - nodes in this community are weakly interconnected._