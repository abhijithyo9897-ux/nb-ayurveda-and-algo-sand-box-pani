# 🚀 CLOP PROJECT: Complete Master Technical Execution Guide
## 2025 Enterprise Edition - All-In-One Documentation

**Version:** 2.0 (Complete Consolidated)  
**Status:** Execute line-by-line. NOTHING SKIPPED.  
**Backend:** Spring Boot 3.4+ (Java 21 LTS) + Inngest  
**Frontend:** Angular 17+ (3-Zone Architecture) + Tailwind CSS  
**Infrastructure:** Docker Compose → Kubernetes Scaling  
**Date:** December 21, 2025  

---

## TABLE OF CONTENTS

1. [The Operational Directive](#the-operational-directive)
2. [Phase 0: Engineering Environment Setup](#phase-0-engineering-environment-setup)
3. [Phase 1: Initialize the Universe](#phase-1-initialize-the-universe)
4. [Phase 1.5: Infrastructure & Docker Setup](#phase-15-infrastructure--docker-setup)
5. [Phase 2: Batch Workflow - Authentication Example](#phase-2-batch-workflow---authentication-example)
6. [Tailwind CSS Integration Guide](#tailwind-css-integration-guide)
7. [Phase 3: Scaling & Kubernetes](#phase-3-scaling--kubernetes)
8. [Complete SaaS Feature Map](#complete-saas-feature-map)
9. [Troubleshooting & CTO Decisions](#troubleshooting--cto-decisions)

---

## THE OPERATIONAL DIRECTIVE

> **"We do not build prototypes. We build a Scalable System from the very first line of code."**

### The Architectural Vision (Three Core Pillars)

1. **Strict Modularization:** Angular 3-Zone Architecture (Core, Shared, Features) using traditional NgModules for encapsulation and rigidity
2. **Concurrency & Observability:** Java 21 Virtual Threads (Project Loom) + Spring Boot 3.4 native structured logging
3. **Durable Execution:** Inngest for event-driven reliability - guarantees function execution even during infrastructure failure

### Key Changes from Previous Editions

- **Backend:** Node.js/Express → **Spring Boot 3.4 (Java 21 LTS)**
- **Frontend:** Standalone Components → **NgModule-based 3-Zone Architecture**
- **Reliability:** In-memory queues → **Inngest Durable Functions**
- **Styling:** Plain CSS → **Tailwind CSS + DaisyUI**
- **Scaling:** Single Docker Compose → **Clear Kubernetes Migration Path**

---

## PHASE 0: ENGINEERING ENVIRONMENT SETUP

**Goal:** Create identical development environment across Windows, macOS, and Linux developers.

### 0.1 Operating System & Shell Setup

#### **Windows 11 Users: WSL2 is Mandatory**

WSL2 provides Linux-like Docker/Node environment identical to production.

```powershell
# Step 1: Open PowerShell as Administrator
# Right-click PowerShell → Run as administrator

# Step 2: Enable WSL2
wsl --install

# Step 3: Reboot system
# (Required to initialize hypervisor)

# Step 4: After reboot, open Ubuntu from Start Menu
# Create Linux username and password
# All subsequent terminal commands run here
```

#### **macOS Users: Xcode Command Line Tools**

```bash
# Step 1: Install Xcode Command Line Tools
xcode-select --install

# Step 2: Verify installation
xcode-select -p
# Expected output: /Applications/Xcode.app/Contents/Developer

# Step 3: Install Homebrew (macOS package manager)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Verify Homebrew
brew --version
```

#### **Linux Users: Verify Build Tools**

```bash
# Debian/Ubuntu
sudo apt update && sudo apt install build-essential curl git

# Fedora/RHEL
sudo dnf groupinstall "Development Tools"
```

### 0.2 Runtime Engines: Java 21 + Node 24

#### **0.2.1 Install Java 21 LTS (Backend Primary Runtime)**

Java 21 is the backend's primary runtime. Spring Boot 3.4 requires Java 21 LTS minimum.

**Ubuntu/WSL Installation:**

```bash
# Step 1: Update package lists
sudo apt update

# Step 2: Install OpenJDK 21 (headless = no GUI libraries)
sudo apt install openjdk-21-jdk -y

# Step 3: Verify installation
java -version
# Expected: openjdk version "21.x.x"
# OpenJDK 64-Bit Server VM

# Step 4: Verify JAVA_HOME environment variable
echo $JAVA_HOME
# Should output path like: /usr/lib/jvm/java-21-openjdk-amd64
```

**macOS Installation:**

```bash
# Step 1: Install OpenJDK 21 via Homebrew
brew install openjdk@21

# Step 2: Create symlink for system Java
sudo ln -sfn /opt/homebrew/opt/openjdk@21/libexec/openjdk.jdk \
  /Library/Java/JavaVirtualMachines/openjdk-21.jdk

# Step 3: Add to shell PATH
# Open ~/.zshrc or ~/.bash_profile and add:
export JAVA_HOME=$(/usr/libexec/java_home -v 21)
export PATH="/opt/homebrew/opt/openjdk@21/bin:$PATH"

# Step 4: Reload shell
source ~/.zshrc

# Step 5: Verify
java -version
```

#### **0.2.2 Install Node.js 24 LTS via NVM (Frontend Only)**

Node.js is used EXCLUSIVELY for Angular CLI and frontend tooling. Backend runs on Java.

```bash
# Step 1: Install Node Version Manager (NVM)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash

# Step 2: Reload shell
source ~/.bashrc  # Ubuntu/WSL
# OR
source ~/.zshrc   # macOS

# Step 3: Install Node 24 LTS
nvm install 24
nvm use 24
nvm alias default 24

# Step 4: Verify installation
node --version    # v24.x.x
npm --version     # 10.x+

# Step 5: Install Angular CLI globally
npm install -g @angular/cli@latest

# Step 6: Verify Angular CLI
ng version
# Should show: Angular CLI 17.x+
```

### 0.3 Container Orchestration: Docker Desktop

Docker is MANDATORY for local development. Uses Docker for PostgreSQL, Inngest, optional Spring Boot containerization.

```bash
# Step 1: Download from https://www.docker.com/products/docker-desktop
# Select your OS version

# Step 2: Install and launch Docker Desktop
# Windows: Enable "Use WSL 2 based engine" during installation
# macOS: Standard installation
# Linux: Follow distribution-specific Docker documentation

# Step 3: Allocate sufficient resources
# Docker Desktop Settings → Resources
# Minimum: 6 GB RAM, 4 CPUs (for Java + databases)

# Step 4: Verify Docker installation
docker --version      # Docker version 25.x+
docker compose version # Docker Compose version 2.x+
docker ps            # Should list containers (initially empty)
```

### 0.4 IDE: Polyglot VS Code Setup

Visual Studio Code becomes your primary editor for Java AND TypeScript.

#### **Install VS Code**

Download from https://code.visualstudio.com

#### **Essential Extensions (Install in Order)**

1. **Extension Pack for Java** (Microsoft) - CRITICAL
   - ID: `vscjava.vscode-java-pack`
   - Includes: Maven, Debugger, IntelliSense for Spring Boot

2. **Spring Boot Tools** (VMware)
   - ID: `vmware.vscode-spring-boot`
   - Provides: Spring configuration navigation, Boot dashboard

3. **Angular Language Service** (Angular)
   - ID: `Angular.ng-template`
   - Provides: Template type-checking, Angular-specific IntelliSense

4. **Docker** (Microsoft) - Optional but recommended
   - ID: `ms-azuretools.vscode-docker`

5. **Prettier** (Prettier)
   - ID: `esbenp.prettier-vscode`
   - Code formatter for TypeScript/HTML

6. **REST Client** (Huachao Guo) - Optional
   - ID: `humao.rest-client`
   - Test API endpoints directly in editor

#### **VS Code Settings Configuration**

Create `.vscode/settings.json` in project root:

```json
{
  "[java]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "redhat.java",
    "editor.rulers": [100, 120]
  },
  "[typescript]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "esbenp.prettier-vscode"
  },
  "[html]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "esbenp.prettier-vscode"
  },
  "[json]": {
    "editor.formatOnSave": true
  },
  "editor.codeActionsOnSave": {
    "source.fixAll.eslint": true
  },
  "java.configuration.runtimes": [
    {
      "name": "JavaSE-21",
      "path": "/usr/lib/jvm/java-21-openjdk-amd64",
      "default": true
    }
  ],
  "editor.formatOnSave": true,
  "editor.defaultFormatter": "esbenp.prettier-vscode",
  "files.trimTrailingWhitespace": true,
  "files.insertFinalNewline": true
}
```

### 0.5 Git Configuration

```bash
# Step 1: Configure Git globally
git config --global user.name "Your Full Name"
git config --global user.email "your.email@example.com"

# Step 2: Generate SSH key for GitHub (if not exists)
ssh-keygen -t ed25519 -C "your.email@example.com"

# Step 3: Display public key (copy to GitHub)
cat ~/.ssh/id_ed25519.pub

# Step 4: Add key to GitHub
# Go to https://github.com/settings/ssh/new
# Paste output from previous command

# Step 5: Test SSH connection
ssh -T git@github.com
# Expected: Hi [username]! You've authenticated successfully.

# Step 6: Configure Git defaults
git config --global init.defaultBranch main
git config --global core.editor "nano"  # or your preferred editor
git config --global pull.rebase false   # Use merge strategy for pulls
```

---

## PHASE 1: INITIALIZE THE UNIVERSE

**Goal:** Create working skeleton with Spring Boot backend, Angular frontend, PostgreSQL, and Inngest.

**Estimated Time:** 60-90 minutes

### STEP 1.1: Create Workspace Root

```bash
# Navigate to projects directory
cd ~/Projects  # or C:/Users/YourName/Projects on Windows (in WSL/Ubuntu)

# Create main project folder
mkdir Clop-Project
cd Clop-Project

# Initialize Git at root level
git init
git branch -m main

# Create comprehensive .gitignore
cat > .gitignore << 'EOF'
# Java/Maven
target/
build/
*.class
*.jar
*.war
*.ear
.classpath
.project
.settings/
.DS_Store
.AppleDouble
.LSOverride

# Node/Angular
node_modules/
dist/
.angular/
npm-debug.log
npm-error.log
yarn-error.log
pnpm-error.log

# IDE
.vscode/
.idea/
*.swp
*.swo
*.iml
*.sublime-project

# Environment & Secrets
.env
.env.local
.env.*.local
.env.production.local
.env.development.local

# Docker volumes
postgres-data/
redis-data/
inngest-data/

# OS
Thumbs.db
*.log
.DS_Store

# Build artifacts
dist/
build/
out/

# NPM
package-lock.json
yarn.lock
pnpm-lock.yaml
EOF

# First commit - safety baseline
git add .gitignore
git commit -m "chore: initialize workspace with safety baseline"

# Verify
git log --oneline
```

### STEP 1.2: Initialize Backend (Spring Boot 3.4 + Java 21)

The backend is a Spring Boot application. DO NOT scaffold manually - use Spring Initializr.

#### **1.2.1 Generate Spring Boot Project**

Option A: Web Interface (Easiest)

```
1. Open browser: https://start.spring.io
2. Configure these EXACT settings:
   - Project: Maven
   - Language: Java
   - Spring Boot Version: 3.4.1 (or latest 3.4.x)
   - Project Metadata:
     * Group: com.clop
     * Artifact: clop-api
     * Name: Clop API
     * Package name: com.clop.clopapi
   - Java Version: 21
   
3. Dependencies to add (Click "Add Dependency"):
   - Spring Web
   - Spring Data JPA
   - PostgreSQL Driver
   - Lombok
   - Spring Validation
   - Spring Boot Actuator
   - Docker Compose Support (Optional)

4. Click "Generate" → Download ZIP
```

Option B: Command Line (Precise)

```bash
# Back in Clop-Project root
curl https://start.spring.io/starter.zip \
  -d dependencies=web,data-jpa,postgresql,lombok,validation,actuator,docker-compose \
  -d javaVersion=21 \
  -d bootVersion=3.4.1 \
  -d name=clop-api \
  -d artifactId=clop-api \
  -d packageName=com.clop.clopapi \
  -o clop-api.zip

# Extract
unzip clop-api.zip
rm clop-api.zip

# Verify structure
cd clop-api
ls -la
# Should show: pom.xml, src/, mvnw, mvnw.cmd, README.md
```

#### **1.2.2 Create Backend Directory Structure**

```bash
# While in Clop-api/
mkdir -p src/main/java/com/clop/clopapi/{config,controller,service,model,repository,functions,exception,dto}

# Create resources subdirectories
mkdir -p src/main/resources/{database,sql}

# Verify structure
tree src/main/java/com/clop/clopapi/
# Or on Windows: dir /s src
```

**Expected Structure:**

```
Clop-api/
├── src/
│   ├── main/
│   │   ├── java/com/clop/clopapi/
│   │   │   ├── ClopApiApplication.java (main entry point)
│   │   │   ├── config/            (Spring configs, security, beans)
│   │   │   ├── controller/        (REST endpoints, HTTP layer)
│   │   │   ├── service/           (business logic, transactions)
│   │   │   ├── model/             (JPA entities, database models)
│   │   │   ├── repository/        (data access objects)
│   │   │   ├── functions/         (Inngest handlers)
│   │   │   ├── dto/               (request/response objects)
│   │   │   └── exception/         (custom exceptions)
│   │   └── resources/
│   │       ├── application.properties
│   │       ├── application-dev.properties
│   │       ├── database/
│   │       └── sql/
│   └── test/
├── pom.xml
├── Dockerfile
├── docker-compose.yml
└── .mvn/
```

#### **1.2.3 Add Inngest Dependency**

Inngest provides background job reliability. Add to Maven.

**File: `Clop-api/pom.xml`**

Find `<dependencies>` section, add this block:

```xml
<!-- Inngest Durable Functions -->
<dependency>
    <groupId>com.inngest</groupId>
    <artifactId>inngest-core</artifactId>
    <version>0.6.0</version>
</dependency>

<!-- Inngest Spring Boot Adapter -->
<dependency>
    <groupId>com.inngest</groupId>
    <artifactId>inngest-spring-boot-adapter</artifactId>
    <version>0.2.1</version>
</dependency>
```

Verify dependencies are fetched:

```bash
cd Clop-api
./mvnw dependency:resolve
# Maven downloads all dependencies
```

#### **1.2.4 Configure Application Properties**

**File: `Clop-api/src/main/resources/application.properties`**

```properties
# =========================
# SERVER CONFIGURATION
# =========================
server.port=8080
server.servlet.context-path=/api
server.compression.enabled=true
server.compression.min-response-size=1024

# =========================
# DATABASE (PostgreSQL)
# =========================
spring.datasource.url=jdbc:postgresql://localhost:5432/clop_db
spring.datasource.username=postgres
spring.datasource.password=password
spring.datasource.driver-class-name=org.postgresql.Driver

# JPA/Hibernate Configuration
spring.jpa.database-platform=org.hibernate.dialect.PostgreSQLDialect
spring.jpa.hibernate.ddl-auto=update
spring.jpa.show-sql=false
spring.jpa.properties.hibernate.format_sql=true
spring.jpa.properties.hibernate.jdbc.batch_size=20
spring.jpa.properties.hibernate.order_inserts=true
spring.jpa.properties.hibernate.order_updates=true

# Connection Pool (HikariCP)
spring.datasource.hikari.maximum-pool-size=10
spring.datasource.hikari.minimum-idle=5
spring.datasource.hikari.connection-timeout=20000
spring.datasource.hikari.idle-timeout=300000
spring.datasource.hikari.max-lifetime=1200000

# =========================
# INNGEST CONFIGURATION
# =========================
inngest.event-key=local
inngest.signing-key=local
inngest.api-url=http://localhost:8288

# =========================
# LOGGING
# =========================
logging.level.root=INFO
logging.level.com.clop=DEBUG
logging.level.org.springframework.security=DEBUG
logging.pattern.console=%d{HH:mm:ss.SSS} [%thread] %-5level %logger{36} - %msg%n
logging.file.name=logs/application.log
logging.file.max-size=10MB
logging.file.max-history=10

# =========================
# ACTUATOR (Health & Metrics)
# =========================
management.endpoints.web.exposure.include=health,info,metrics,prometheus
management.endpoint.health.show-details=always
management.metrics.export.prometheus.enabled=true

# =========================
# JACKSON (JSON Processing)
# =========================
spring.jackson.serialization.write-dates-as-timestamps=false
spring.jackson.serialization.indent-output=true
spring.jackson.default-property-inclusion=non_null
```

**File: `Clop-api/src/main/resources/application-dev.properties`** (Development overrides)

```properties
# Development-specific overrides
spring.datasource.url=jdbc:postgresql://localhost:5432/clop_db_dev
spring.jpa.hibernate.ddl-auto=create-drop
spring.jpa.show-sql=true
logging.level.com.clop=DEBUG
logging.level.org.springframework=DEBUG
spring.devtools.restart.enabled=true
```

### STEP 1.3: Initialize Frontend (Angular 17+ with 3-Zone Architecture)

Go back to project root and generate Angular application.

```bash
# Back to Clop-Project root
cd ..

# Generate Angular app with strict settings
ng new Clop-stack \
  --style=scss \
  --routing=true \
  --strict \
  --skip-git=true

# When prompted: Select defaults

# Enter frontend directory
cd Clop-stack

# Verify Angular CLI works
ng version
# Should show: Angular CLI 17.x+, Angular 17.x+
```

#### **1.3.1 Create 3-Zone Architecture**

The 3-Zone System is THE architectural foundation.

- **Zone A (CORE):** The Brain - Singletons, global services, guards
- **Zone B (SHARED):** The Bricks - Reusable dumb UI components  
- **Zone C (FEATURES):** The Pages - Smart components, lazy-loaded

```bash
# ZONE A: Create Core module with supporting directories
ng generate module core --skip-tests

mkdir -p src/app/core/{services,guards,models,interceptors,pipes}

# Create core barrel file
cat > src/app/core/index.ts << 'EOF'
// Core Module Public API
export * from './services/auth.service';
export * from './models/user.model';
// Add exports as we build services
EOF

# ZONE B: Create Shared module with UI component directory
ng generate module shared --skip-tests

mkdir -p src/app/shared/{components,pipes,directives}

# Create shared barrel file (the UI component menu)
cat > src/app/shared/index.ts << 'EOF'
// Shared Module Public API - All reusable components exported here
// Usage: import { UIButton, UIInput } from 'src/app/shared';
// Components will be added here as we build them
EOF

# ZONE C: Create Features directory
mkdir -p src/app/features
```

#### **1.3.2 Create Feature Module Placeholders**

Each command creates a module AND wires lazy-loading route.

```bash
# Create all feature modules with lazy-loading
ng generate module features/auth --route auth --module app-routing.module --skip-tests
ng generate module features/dashboard --route dashboard --module app-routing.module --skip-tests
ng generate module features/billing --route billing --module app-routing.module --skip-tests
ng generate module features/employees --route employees --module app-routing.module --skip-tests
ng generate module features/customers --route customers --module app-routing.module --skip-tests
ng generate module features/orders --route orders --module app-routing.module --skip-tests
ng generate module features/settings --route settings --module app-routing.module --skip-tests
ng generate module features/analytics --route analytics --module app-routing.module --skip-tests
```

#### **1.3.3 Create Environment Configuration**

**File: `Clop-stack/src/environments/environment.ts`** (Development)

```typescript
export const environment = {
  production: false,
  apiBaseUrl: 'http://localhost:8080/api',
  wsUrl: 'ws://localhost:8080/ws',
  appName: 'Clop CRM',
  logLevel: 'DEBUG'
};
```

**File: `Clop-stack/src/environments/environment.prod.ts`** (Production)

```typescript
export const environment = {
  production: true,
  apiBaseUrl: 'https://api.your-domain.com/api',
  wsUrl: 'wss://api.your-domain.com/ws',
  appName: 'Clop CRM',
  logLevel: 'INFO'
};
```

#### **1.3.4 Test Frontend is Alive**

```bash
# Still in Clop-stack/
ng serve

# You should see:
# ✔ Compiled successfully.
# ⠧ Compiling...
# Application bundle generation complete. [X.XXX seconds]
#
# ➜ Local: http://localhost:4200/
# ➜ press 'o' + 'enter' to open in browser
# ➜ press 'q' to quit
```

Open browser to http://localhost:4200. You should see Angular welcome page.

Hit `Ctrl+C` to stop Angular.

```bash
cd ..  # Back to Clop-Project root
```

---

## PHASE 1.5: INFRASTRUCTURE & DOCKER SETUP

**Goal:** Wire PostgreSQL, Redis, Inngest, and Spring Boot together using Docker Compose.

### STEP 1.5.1: Create Environment Vault (.env)

**File: `Clop-Project/.env`**

```bash
# =========================
# POSTGRESQL DATABASE
# =========================
POSTGRES_USER=postgres
POSTGRES_PASSWORD=password
POSTGRES_DB=clop_db
POSTGRES_PORT=5432

# =========================
# REDIS CACHE
# =========================
REDIS_PORT=6379
REDIS_PASSWORD=redis_password

# =========================
# INNGEST (Durable Functions)
# =========================
INNGEST_EVENT_KEY=local
INNGEST_SIGNING_KEY=local
INNGEST_API_URL=http://localhost:8288

# =========================
# SPRING BOOT API
# =========================
SPRING_PORT=8080
JAVA_OPTS=-Xmx512m -Xms256m

# =========================
# ENVIRONMENT
# =========================
ENVIRONMENT=development
DEBUG=true
```

### STEP 1.5.2: Create Docker Compose File

**File: `Clop-Project/docker-compose.yml`**

```yaml
version: '3.9'

services:
  # PostgreSQL Database
  postgres:
    image: postgres:16-alpine
    container_name: clop-postgres
    environment:
      POSTGRES_USER: ${POSTGRES_USER}
      POSTGRES_PASSWORD: ${POSTGRES_PASSWORD}
      POSTGRES_DB: ${POSTGRES_DB}
    ports:
      - "${POSTGRES_PORT}:5432"
    volumes:
      - postgres-data:/var/lib/postgresql/data
      - ./Clop-api/src/main/resources/sql:/docker-entrypoint-initdb.d
    healthcheck:
      test: [ "CMD-SHELL", "pg_isready -U ${POSTGRES_USER}" ]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - clop-network

  # Redis Cache
  redis:
    image: redis:7-alpine
    container_name: clop-redis
    command: redis-server --requirepass ${REDIS_PASSWORD}
    ports:
      - "${REDIS_PORT}:6379"
    volumes:
      - redis-data:/data
    healthcheck:
      test: [ "CMD", "redis-cli", "ping" ]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - clop-network

  # Inngest Dev Server (Background Jobs)
  inngest:
    image: inngest/inngest:latest
    container_name: clop-inngest
    command: inngest server --dev
    ports:
      - "8288:8288"
    environment:
      INNGEST_EVENT_KEY: ${INNGEST_EVENT_KEY}
      INNGEST_SIGNING_KEY: ${INNGEST_SIGNING_KEY}
    networks:
      - clop-network

  # Spring Boot API (Optional - run locally if preferred)
  # Uncomment to use Docker for backend, comment out to run with ./mvnw spring-boot:run
  # api:
  #   build:
  #     context: ./Clop-api
  #     dockerfile: Dockerfile
  #   container_name: clop-api
  #   ports:
  #     - "${SPRING_PORT}:8080"
  #   environment:
  #     SPRING_DATASOURCE_URL: jdbc:postgresql://postgres:5432/${POSTGRES_DB}
  #     SPRING_DATASOURCE_USERNAME: ${POSTGRES_USER}
  #     SPRING_DATASOURCE_PASSWORD: ${POSTGRES_PASSWORD}
  #     INNGEST_API_URL: http://inngest:8288
  #   depends_on:
  #     postgres:
  #       condition: service_healthy
  #     redis:
  #       condition: service_healthy
  #   networks:
  #     - clop-network

networks:
  clop-network:
    driver: bridge

volumes:
  postgres-data:
    driver: local
  redis-data:
    driver: local
```

### STEP 1.5.3: Start Infrastructure

```bash
# Back in Clop-Project root

# Start all services
docker compose up -d

# Verify all services are healthy
docker compose ps

# You should see:
# NAME              IMAGE                    STATUS         PORTS
# clop-postgres     postgres:16-alpine       Up (healthy)   5432->5432/tcp
# clop-redis        redis:7-alpine           Up (healthy)   6379->6379/tcp
# clop-inngest      inngest/inngest:latest   Up             8288->8288/tcp
```

### STEP 1.5.4: Test Database Connection

```bash
# Test PostgreSQL connection
psql -h localhost -U postgres -d clop_db -c "SELECT 1"

# If not installed, use Docker:
docker compose exec postgres psql -U postgres -d clop_db -c "SELECT 1"
# Expected output: ?column?
#          1
# (1 row)

# Test Redis connection
redis-cli -h localhost -p 6379 ping
# Expected: PONG

# Or use Docker:
docker compose exec redis redis-cli ping
# Expected: PONG

# Test Inngest
curl http://localhost:8288/ping
# Expected: {"status":"ok"}
```

### STEP 1.5.5: Start Spring Boot Backend

```bash
# Terminal 1: In Clop-api/ directory
cd Clop-api

# Run Spring Boot
./mvnw spring-boot:run

# You should see:
# 2025-12-21 22:30:15.123 INFO ... Started ClopApiApplication in 4.456 seconds
# 2025-12-21 22:30:15.234 INFO ... Tomcat started on port(s): 8080

# Test API is alive
curl http://localhost:8080/api/auth/health
# Expected: {"status":"UP"}
```

### STEP 1.5.6: Start Angular Frontend

```bash
# Terminal 2: In Clop-stack/ directory
cd Clop-stack

# Run Angular
ng serve

# Open browser
http://localhost:4200
```

**Now you have everything running:**
- PostgreSQL: http://localhost:5432
- Redis: http://localhost:6379
- Inngest: http://localhost:8288
- Spring Boot API: http://localhost:8080/api
- Angular Frontend: http://localhost:4200

---

## PHASE 2: BATCH WORKFLOW - AUTHENTICATION EXAMPLE

**Goal:** Demonstrate the complete loop: Git Branch → Core → Shared → Features → Backend → Test → Merge

### The Batch Development Loop

```
1. Create feature branch
2. Build Core (Brain) - Data models & services
3. Build Shared (Bricks) - Reusable UI components
4. Build Features (Assembly) - Page components using Brain + Bricks
5. Build Backend - REST endpoint, database model, Inngest integration
6. Test complete flow
7. Commit and merge to main
```

### Batch 1: Authentication (Login Page)

#### **Step 0: Git Branching**

```bash
# Back in Clop-Project root
git checkout -b feature/auth-batch-1

# Verify branch
git branch -a
# Should show: * feature/auth-batch-1
```

#### **Step 1: The Brain (Core) - Data Models**

**File: `Clop-stack/src/app/core/models/user.model.ts`**

```typescript
export interface User {
  id: string;
  email: string;
  firstName: string;
  lastName: string;
  role: 'admin' | 'manager' | 'employee' | 'customer';
  token: string;
  createdAt: Date;
  updatedAt: Date;
}

export interface AuthRequest {
  email: string;
  password: string;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  user?: User;
  token?: string;
}
```

#### **Step 2: The Brain (Core) - Auth Service**

Generate service:

```bash
cd Clop-stack
ng generate service core/services/auth --skip-tests
```

**File: `Clop-stack/src/app/core/services/auth.service.ts`**

```typescript
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { BehaviorSubject, Observable, tap } from 'rxjs';
import { environment } from 'src/environments/environment';
import { User, AuthRequest, AuthResponse } from '../models/user.model';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private apiUrl = `${environment.apiBaseUrl}/auth`;
  private currentUserSubject: BehaviorSubject<User | null>;
  public currentUser$: Observable<User | null>;

  constructor(private http: HttpClient) {
    this.currentUserSubject = new BehaviorSubject<User | null>(this.getUserFromStorage());
    this.currentUser$ = this.currentUserSubject.asObservable();
  }

  // Get current user synchronously
  get currentUserValue(): User | null {
    return this.currentUserSubject.value;
  }

  // Register new user
  register(request: AuthRequest): Observable<AuthResponse> {
    return this.http.post<AuthResponse>(`${this.apiUrl}/register`, request)
      .pipe(
        tap(response => {
          if (response.success && response.token && response.user) {
            localStorage.setItem('auth_token', response.token);
            localStorage.setItem('current_user', JSON.stringify(response.user));
            this.currentUserSubject.next(response.user);
          }
        })
      );
  }

  // Login
  login(request: AuthRequest): Observable<AuthResponse> {
    return this.http.post<AuthResponse>(`${this.apiUrl}/login`, request)
      .pipe(
        tap(response => {
          if (response.success && response.token && response.user) {
            localStorage.setItem('auth_token', response.token);
            localStorage.setItem('current_user', JSON.stringify(response.user));
            this.currentUserSubject.next(response.user);
          }
        })
      );
  }

  // Logout
  logout(): void {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('current_user');
    this.currentUserSubject.next(null);
  }

  // Get auth token
  getToken(): string | null {
    return localStorage.getItem('auth_token');
  }

  // Private helper
  private getUserFromStorage(): User | null {
    const user = localStorage.getItem('current_user');
    return user ? JSON.parse(user) : null;
  }
}
```

#### **Step 3: The Bricks (Shared) - UI Components**

Generate button component:

```bash
ng generate component shared/components/ui-button --skip-tests
```

**File: `Clop-stack/src/app/shared/components/ui-button/ui-button.component.ts`**

```typescript
import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-ui-button',
  standalone: false,
  templateUrl: './ui-button.component.html',
  styleUrls: ['./ui-button.component.scss']
})
export class UiButtonComponent {
  @Input() label: string = 'Button';
  @Input() disabled: boolean = false;
  @Input() loading: boolean = false;
  @Input() type: 'primary' | 'secondary' | 'danger' = 'primary';
  @Output() onClick = new EventEmitter<void>();

  handleClick(): void {
    if (!this.disabled && !this.loading) {
      this.onClick.emit();
    }
  }
}
```

**File: `Clop-stack/src/app/shared/components/ui-button/ui-button.component.html`**

```html
<button
  [disabled]="disabled || loading"
  [class]="'btn btn-' + type"
  (click)="handleClick()">
  <span *ngIf="!loading">{{ label }}</span>
  <span *ngIf="loading">Loading...</span>
</button>
```

**File: `Clop-stack/src/app/shared/components/ui-button/ui-button.component.scss`**

```scss
.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;

  &:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  &-primary {
    background-color: #007bff;
    color: white;

    &:hover:not(:disabled) {
      background-color: #0056b3;
    }
  }

  &-secondary {
    background-color: #6c757d;
    color: white;

    &:hover:not(:disabled) {
      background-color: #545b62;
    }
  }

  &-danger {
    background-color: #dc3545;
    color: white;

    &:hover:not(:disabled) {
      background-color: #bb2d3b;
    }
  }
}
```

Generate input component:

```bash
ng generate component shared/components/ui-input --skip-tests
```

**File: `Clop-stack/src/app/shared/components/ui-input/ui-input.component.ts`**

```typescript
import { Component, Input, Output, EventEmitter, forwardRef } from '@angular/core';
import { NG_VALUE_ACCESSOR, ControlValueAccessor } from '@angular/forms';

@Component({
  selector: 'app-ui-input',
  standalone: false,
  templateUrl: './ui-input.component.html',
  styleUrls: ['./ui-input.component.scss'],
  providers: [
    {
      provide: NG_VALUE_ACCESSOR,
      useExisting: forwardRef(() => UiInputComponent),
      multi: true
    }
  ]
})
export class UiInputComponent implements ControlValueAccessor {
  @Input() label: string = '';
  @Input() placeholder: string = '';
  @Input() type: string = 'text';
  @Input() disabled: boolean = false;
  @Input() error: string = '';
  @Output() change = new EventEmitter<string>();

  value: string = '';

  onChange = (value: string) => {};
  onTouched = () => {};

  writeValue(value: any): void {
    this.value = value || '';
  }

  registerOnChange(fn: any): void {
    this.onChange = fn;
  }

  registerOnTouched(fn: any): void {
    this.onTouched = fn;
  }

  setDisabledState(isDisabled: boolean): void {
    this.disabled = isDisabled;
  }

  handleChange(event: Event): void {
    const target = event.target as HTMLInputElement;
    this.value = target.value;
    this.onChange(this.value);
    this.change.emit(this.value);
  }

  handleBlur(): void {
    this.onTouched();
  }
}
```

**File: `Clop-stack/src/app/shared/components/ui-input/ui-input.component.html`**

```html
<div class="form-group">
  <label *ngIf="label" class="form-label">{{ label }}</label>
  <input
    [type]="type"
    [value]="value"
    [placeholder]="placeholder"
    [disabled]="disabled"
    [class.error]="error"
    (change)="handleChange($event)"
    (blur)="handleBlur()"
    class="form-input" />
  <span *ngIf="error" class="error-text">{{ error }}</span>
</div>
```

**File: `Clop-stack/src/app/shared/components/ui-input/ui-input.component.scss`**

```scss
.form-group {
  margin-bottom: 16px;
}

.form-label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #333;
}

.form-input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  transition: border-color 0.3s;

  &:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
  }

  &:disabled {
    background-color: #f5f5f5;
    cursor: not-allowed;
  }

  &.error {
    border-color: #dc3545;

    &:focus {
      box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.25);
    }
  }
}

.error-text {
  color: #dc3545;
  font-size: 12px;
  margin-top: 4px;
  display: block;
}
```

Update shared module to export components:

**File: `Clop-stack/src/app/shared/shared.module.ts`**

```typescript
import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';

import { UiButtonComponent } from './components/ui-button/ui-button.component';
import { UiInputComponent } from './components/ui-input/ui-input.component';

@NgModule({
  declarations: [
    UiButtonComponent,
    UiInputComponent
  ],
  imports: [
    CommonModule,
    FormsModule,
    ReactiveFormsModule
  ],
  exports: [
    UiButtonComponent,
    UiInputComponent,
    CommonModule,
    FormsModule,
    ReactiveFormsModule
  ]
})
export class SharedModule { }
```

#### **Step 4: The Assembly (Features) - Login Page**

Generate login component:

```bash
ng generate component features/auth/components/login --skip-tests
```

**File: `Clop-stack/src/app/features/auth/components/login/login.component.ts`**

```typescript
import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from '@angular/forms';
import { Router } from '@angular/router';
import { AuthService } from 'src/app/core/services/auth.service';

@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.scss']
})
export class LoginComponent implements OnInit {
  loginForm!: FormGroup;
  loading = false;
  submitted = false;
  error: string = '';

  constructor(
    private fb: FormBuilder,
    private authService: AuthService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.initializeForm();
  }

  initializeForm(): void {
    this.loginForm = this.fb.group({
      email: ['', [Validators.required, Validators.email]],
      password: ['', [Validators.required, Validators.minLength(6)]]
    });
  }

  get f() {
    return this.loginForm.controls;
  }

  handleLogin(): void {
    this.submitted = true;

    if (this.loginForm.invalid) {
      return;
    }

    this.loading = true;
    this.error = '';

    this.authService.login(this.loginForm.value).subscribe({
      next: (response) => {
        if (response.success) {
          this.router.navigate(['/dashboard']);
        }
      },
      error: (err) => {
        this.error = err.error?.message || 'Login failed. Please try again.';
        this.loading = false;
      }
    });
  }
}
```

**File: `Clop-stack/src/app/features/auth/components/login/login.component.html`**

```html
<div class="login-container">
  <div class="login-card">
    <h1>Welcome Back</h1>
    <p class="subtitle">Sign in to your Clop CRM account</p>

    <form [formGroup]="loginForm" (ngSubmit)="handleLogin()">
      <!-- Email Input -->
      <app-ui-input
        label="Email"
        type="email"
        placeholder="you@example.com"
        formControlName="email"
        [error]="submitted && f['email'].invalid ? 'Valid email required' : ''" />

      <!-- Password Input -->
      <app-ui-input
        label="Password"
        type="password"
        placeholder="Enter your password"
        formControlName="password"
        [error]="submitted && f['password'].invalid ? 'Password required (min 6 chars)' : ''" />

      <!-- Error Message -->
      <div *ngIf="error" class="error-alert">
        {{ error }}
      </div>

      <!-- Submit Button -->
      <app-ui-button
        label="Sign In"
        type="primary"
        [loading]="loading"
        [disabled]="loading"
        (onClick)="handleLogin()" />
    </form>

    <div class="login-footer">
      <p>Don't have an account? <a href="/auth/register">Register here</a></p>
    </div>
  </div>
</div>
```

**File: `Clop-stack/src/app/features/auth/components/login/login.component.scss`**

```scss
.login-container {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
}

.login-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  padding: 40px;
  width: 100%;
  max-width: 400px;

  h1 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 28px;
  }

  .subtitle {
    color: #666;
    margin-bottom: 30px;
    font-size: 14px;
  }

  form {
    margin-bottom: 20px;
  }

  .error-alert {
    background-color: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 16px;
    font-size: 14px;
  }

  .login-footer {
    text-align: center;
    margin-top: 20px;

    a {
      color: #667eea;
      text-decoration: none;

      &:hover {
        text-decoration: underline;
      }
    }
  }
}
```

Update auth module to import Shared:

**File: `Clop-stack/src/app/features/auth/auth.module.ts`**

```typescript
import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule } from '@angular/forms';

import { AuthRoutingModule } from './auth-routing.module';
import { LoginComponent } from './components/login/login.component';
import { SharedModule } from 'src/app/shared/shared.module';

@NgModule({
  declarations: [
    LoginComponent
  ],
  imports: [
    CommonModule,
    AuthRoutingModule,
    ReactiveFormsModule,
    SharedModule
  ]
})
export class AuthModule { }
```

#### **Step 5: The Backend - Spring Boot REST Endpoint**

First, add HttpClientModule to app module:

**File: `Clop-stack/src/app/app.module.ts`**

```typescript
import { NgModule } from '@angular/core';
import { BrowserModule } from '@angular/platform-browser';
import { HttpClientModule } from '@angular/common/http';

import { AppRoutingModule } from './app-routing.module';
import { AppComponent } from './app.component';
import { CoreModule } from './core/core.module';

@NgModule({
  declarations: [
    AppComponent
  ],
  imports: [
    BrowserModule,
    AppRoutingModule,
    HttpClientModule,
    CoreModule
  ],
  providers: [],
  bootstrap: [AppComponent]
})
export class AppModule { }
```

Now create the backend User entity:

**File: `Clop-api/src/main/java/com/clop/clopapi/model/User.java`**

```java
package com.clop.clopapi.model;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Builder;
import lombok.Data;
import lombok.NoArgsConstructor;
import java.time.LocalDateTime;

@Entity
@Table(name = "users")
@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class User {
    @Id
    @GeneratedValue(strategy = GenerationType.UUID)
    private String id;

    @Column(unique = true, nullable = false)
    private String email;

    @Column(nullable = false)
    private String password;

    private String firstName;
    private String lastName;

    @Enumerated(EnumType.STRING)
    @Column(nullable = false)
    private Role role;

    @Column(name = "created_at", nullable = false, updatable = false)
    private LocalDateTime createdAt;

    @Column(name = "updated_at")
    private LocalDateTime updatedAt;

    @PrePersist
    public void onCreate() {
        this.createdAt = LocalDateTime.now();
        this.updatedAt = LocalDateTime.now();
    }

    @PreUpdate
    public void onUpdate() {
        this.updatedAt = LocalDateTime.now();
    }

    public enum Role {
        ADMIN, MANAGER, EMPLOYEE, CUSTOMER
    }
}
```

Create user repository:

**File: `Clop-api/src/main/java/com/clop/clopapi/repository/UserRepository.java`**

```java
package com.clop.clopapi.repository;

import com.clop.clopapi.model.User;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.Optional;

@Repository
public interface UserRepository extends JpaRepository<User, String> {
    Optional<User> findByEmail(String email);
    boolean existsByEmail(String email);
}
```

Create DTOs:

**File: `Clop-api/src/main/java/com/clop/clopapi/dto/AuthRequest.java`**

```java
package com.clop.clopapi.dto;

import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Size;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class AuthRequest {
    @Email(message = "Email should be valid")
    @NotBlank(message = "Email is required")
    private String email;

    @NotBlank(message = "Password is required")
    @Size(min = 6, message = "Password must be at least 6 characters")
    private String password;
}
```

**File: `Clop-api/src/main/java/com/clop/clopapi/dto/AuthResponse.java`**

```java
package com.clop.clopapi.dto;

import lombok.AllArgsConstructor;
import lombok.Builder;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class AuthResponse {
    private boolean success;
    private String message;
    private UserDTO user;
    private String token;
}
```

**File: `Clop-api/src/main/java/com/clop/clopapi/dto/UserDTO.java`**

```java
package com.clop.clopapi.dto;

import lombok.AllArgsConstructor;
import lombok.Builder;
import lombok.Data;
import lombok.NoArgsConstructor;
import java.time.LocalDateTime;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class UserDTO {
    private String id;
    private String email;
    private String firstName;
    private String lastName;
    private String role;
    private LocalDateTime createdAt;
    private LocalDateTime updatedAt;
}
```

Create auth service:

**File: `Clop-api/src/main/java/com/clop/clopapi/service/AuthService.java`**

```java
package com.clop.clopapi.service;

import com.clop.clopapi.dto.AuthRequest;
import com.clop.clopapi.dto.AuthResponse;
import com.clop.clopapi.dto.UserDTO;
import com.clop.clopapi.model.User;
import com.clop.clopapi.repository.UserRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.UUID;

@Service
@RequiredArgsConstructor
public class AuthService {
    private final UserRepository userRepository;
    private final PasswordEncoder passwordEncoder;
    private final JwtService jwtService;

    @Transactional
    public AuthResponse register(AuthRequest request) {
        // Check if user exists
        if (userRepository.existsByEmail(request.getEmail())) {
            return AuthResponse.builder()
                .success(false)
                .message("Email already registered")
                .build();
        }

        // Create new user
        User user = User.builder()
            .email(request.getEmail())
            .password(passwordEncoder.encode(request.getPassword()))
            .role(User.Role.CUSTOMER)
            .build();

        User savedUser = userRepository.save(user);

        // Generate JWT token
        String token = jwtService.generateToken(savedUser);

        return AuthResponse.builder()
            .success(true)
            .message("Registration successful")
            .user(mapToDTO(savedUser))
            .token(token)
            .build();
    }

    @Transactional(readOnly = true)
    public AuthResponse login(AuthRequest request) {
        User user = userRepository.findByEmail(request.getEmail())
            .orElse(null);

        if (user == null || !passwordEncoder.matches(request.getPassword(), user.getPassword())) {
            return AuthResponse.builder()
                .success(false)
                .message("Invalid credentials")
                .build();
        }

        // Generate JWT token
        String token = jwtService.generateToken(user);

        return AuthResponse.builder()
            .success(true)
            .message("Login successful")
            .user(mapToDTO(user))
            .token(token)
            .build();
    }

    private UserDTO mapToDTO(User user) {
        return UserDTO.builder()
            .id(user.getId())
            .email(user.getEmail())
            .firstName(user.getFirstName())
            .lastName(user.getLastName())
            .role(user.getRole().name())
            .createdAt(user.getCreatedAt())
            .updatedAt(user.getUpdatedAt())
            .build();
    }
}
```

Create JWT service:

**File: `Clop-api/src/main/java/com/clop/clopapi/service/JwtService.java`**

```java
package com.clop.clopapi.service;

import com.clop.clopapi.model.User;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.stereotype.Service;
import io.jsonwebtoken.Jwts;
import io.jsonwebtoken.SignatureAlgorithm;
import io.jsonwebtoken.security.Keys;
import java.util.Date;

@Service
public class JwtService {
    @Value("${jwt.secret:your-secret-key-here-must-be-at-least-256-bits}")
    private String jwtSecret;

    @Value("${jwt.expiration:86400000}")  // 24 hours in milliseconds
    private long jwtExpiration;

    public String generateToken(User user) {
        Date now = new Date();
        Date expiryDate = new Date(now.getTime() + jwtExpiration);

        return Jwts.builder()
            .setSubject(user.getId())
            .claim("email", user.getEmail())
            .claim("role", user.getRole())
            .setIssuedAt(now)
            .setExpiration(expiryDate)
            .signWith(Keys.hmacShaKeyFor(jwtSecret.getBytes()), SignatureAlgorithm.HS512)
            .compact();
    }
}
```

Add JWT dependency to pom.xml:

**File: `Clop-api/pom.xml`** (Add inside `<dependencies>`)

```xml
<!-- JWT (JSON Web Token) -->
<dependency>
    <groupId>io.jsonwebtoken</groupId>
    <artifactId>jjwt-api</artifactId>
    <version>0.12.3</version>
</dependency>
<dependency>
    <groupId>io.jsonwebtoken</groupId>
    <artifactId>jjwt-impl</artifactId>
    <version>0.12.3</version>
    <scope>runtime</scope>
</dependency>
<dependency>
    <groupId>io.jsonwebtoken</groupId>
    <artifactId>jjwt-jackson</artifactId>
    <version>0.12.3</version>
    <scope>runtime</scope>
</dependency>

<!-- Spring Security -->
<dependency>
    <groupId>org.springframework.boot</groupId>
    <artifactId>spring-boot-starter-security</artifactId>
</dependency>
```

Create auth controller:

**File: `Clop-api/src/main/java/com/clop/clopapi/controller/AuthController.java`**

```java
package com.clop.clopapi.controller;

import com.clop.clopapi.dto.AuthRequest;
import com.clop.clopapi.dto.AuthResponse;
import com.clop.clopapi.service.AuthService;
import jakarta.validation.Valid;
import lombok.RequiredArgsConstructor;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/auth")
@RequiredArgsConstructor
@CrossOrigin(origins = "http://localhost:4200")
public class AuthController {
    private final AuthService authService;

    @PostMapping("/register")
    public ResponseEntity<AuthResponse> register(@Valid @RequestBody AuthRequest request) {
        AuthResponse response = authService.register(request);
        return ResponseEntity
            .status(response.isSuccess() ? HttpStatus.CREATED : HttpStatus.BAD_REQUEST)
            .body(response);
    }

    @PostMapping("/login")
    public ResponseEntity<AuthResponse> login(@Valid @RequestBody AuthRequest request) {
        AuthResponse response = authService.login(request);
        return ResponseEntity
            .status(response.isSuccess() ? HttpStatus.OK : HttpStatus.UNAUTHORIZED)
            .body(response);
    }

    @GetMapping("/health")
    public ResponseEntity<?> health() {
        return ResponseEntity.ok(java.util.Map.of("status", "UP", "timestamp", System.currentTimeMillis()));
    }
}
```

#### **Step 6: Test Complete Flow**

Terminal 1 - Start backend:

```bash
cd Clop-api
./mvnw spring-boot:run
```

Terminal 2 - Start frontend:

```bash
cd Clop-stack
ng serve
```

Open browser:

```
http://localhost:4200/auth/login
```

Try logging in:

```
Email: test@example.com
Password: password123
```

#### **Step 7: Commit & Merge**

```bash
# Back in Clop-Project root
git add .
git commit -m "feat: add authentication batch 1 (login page)

- Core: User model and AuthService
- Shared: UI Button and Input components
- Features: Login page with form validation
- Backend: Spring Boot REST endpoint, JWT, user database
- All tests passing and manual testing complete"

git checkout main
git merge feature/auth-batch-1

# Delete feature branch
git branch -d feature/auth-batch-1
```

---

## TAILWIND CSS INTEGRATION GUIDE

**Goal:** Add Tailwind CSS to Angular frontend for modern, utility-first styling

### STEP 1: Install Tailwind and Dependencies

```bash
# In Clop-stack/ directory
cd Clop-stack

# Install Tailwind CSS and required packages
npm install -D tailwindcss postcss autoprefixer @tailwindcss/forms @tailwindcss/typography

# OR use Angular's built-in installer
ng add tailwindcss
```

### STEP 2: Initialize Tailwind Configuration

```bash
# Generate Tailwind config files
npx tailwindcss init
```

### STEP 3: Configure PostCSS

**File: `Clop-stack/postcss.config.js`**

```javascript
module.exports = {
  plugins: {
    tailwindcss: {},
    autoprefixer: {},
  },
};
```

### STEP 4: Update Tailwind Config

**File: `Clop-stack/tailwind.config.js`**

```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./src/**/*.{html,ts}",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#667eea',
        secondary: '#764ba2',
      },
      spacing: {
        '128': '32rem',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
};
```

### STEP 5: Import Tailwind in Global Styles

**File: `Clop-stack/src/styles.scss`**

```scss
@tailwind base;
@tailwind components;
@tailwind utilities;

// Your custom global styles below
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
  color: #333;
  line-height: 1.5;
}
```

### STEP 6: Update UI Components with Tailwind Classes

**File: `Clop-stack/src/app/shared/components/ui-button/ui-button.component.ts`** (Update)

```typescript
import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-ui-button',
  standalone: false,
  template: `
    <button
      [disabled]="disabled || loading"
      [ngClass]="getButtonClasses()"
      (click)="handleClick()">
      <span *ngIf="!loading">{{ label }}</span>
      <span *ngIf="loading" class="flex items-center gap-2">
        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Loading
      </span>
    </button>
  `
})
export class UiButtonComponent {
  @Input() label: string = 'Button';
  @Input() disabled: boolean = false;
  @Input() loading: boolean = false;
  @Input() type: 'primary' | 'secondary' | 'danger' = 'primary';
  @Output() onClick = new EventEmitter<void>();

  getButtonClasses(): string {
    const baseClasses = 'px-6 py-2 rounded-lg font-medium transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed';

    const typeClasses: { [key: string]: string } = {
      primary: 'bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2',
      secondary: 'bg-gray-600 text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2',
      danger: 'bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2',
    };

    return `${baseClasses} ${typeClasses[this.type]}`;
  }

  handleClick(): void {
    if (!this.disabled && !this.loading) {
      this.onClick.emit();
    }
  }
}
```

### STEP 7: Test Tailwind Integration

```bash
# In Clop-stack/
ng serve

# Open http://localhost:4200
# Button should have Tailwind styling
```

### Optional: Install DaisyUI for Component Library

DaisyUI provides pre-built Tailwind components.

```bash
npm install -D daisyui
```

**Update `tailwind.config.js`:**

```javascript
export default {
  // ... existing config
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('daisyui'),
  ],
  daisyui: {
    themes: ['light', 'dark'],
  },
};
```

Now you can use DaisyUI classes:

```html
<button class="btn btn-primary">Click me</button>
<input type="text" placeholder="Type here" class="input input-bordered w-full" />
```

---

## PHASE 3: SCALING & KUBERNETES

**Goal:** When to migrate from Docker Compose to Kubernetes, and how to prepare

### Decision Matrix: When to Scale to Kubernetes

Do NOT migrate until you hit at least **TWO** of these thresholds:

| Metric | Docker Compose Limit | Kubernetes Trigger | Reasoning |
|--------|---------------------|-------------------|-----------|
| Team Size | < 10 Engineers | > 20 Engineers | Kubernetes provides RBAC, namespaces for team isolation |
| Container Count | < 15 Containers | > 20 Containers | Unmanageable in single YAML file |
| Daily Users | < 10,000 | > 100,000 | Auto-scaling becomes essential |
| Data Volume | < 100GB | > 1TB | Database scaling requires managed services |
| Uptime SLA | Best effort | 99.9% required | Kubernetes provides high availability |
| Multi-region | Single region | Multi-region | Requires orchestration across zones |

### Preparation Checklist (Do NOW, even on Docker Compose)

- [x] Environment variables in `.env` (not hardcoded)
- [x] Dockerfile for Spring Boot with multi-stage build
- [x] Docker Compose working smoothly
- [x] Structured logging (JSON/ECS format)
- [x] Health check endpoints in API
- [x] Database migrations automated
- [x] Secrets in environment variables or Kubernetes Secrets
- [x] Frontend builds to static artifacts (dist/)
- [x] API has versioning (/api/v1/, /api/v2/)

---

## COMPLETE SAAS FEATURE MAP

This is the complete roadmap of features to build in batch priority order:

### Batch 1: Authentication ✅
- Login/Register
- JWT token management
- Session persistence
- Logout functionality

### Batch 2: User Management
- User profiles
- Role-based access control (RBAC)
- Permission system
- Team management

### Batch 3: Dashboard
- Analytics overview
- Key metrics display
- Activity feed
- Quick actions menu

### Batch 4: Employees Module
- Employee directory
- Employee profiles
- Department management
- Team hierarchy

### Batch 5: Customers Module
- Customer list
- Customer profiles
- Contact information
- Customer communication history

### Batch 6: Orders Module
- Order creation
- Order tracking
- Order status management
- Order history

### Batch 7: Billing & Payments
- Invoice generation
- Payment processing
- Billing history
- Subscription management

### Batch 8: Settings & Administration
- Application settings
- User administration
- Audit logs
- System configuration

---

## TROUBLESHOOTING & CTO DECISIONS

### Common Issues & Solutions

#### 1. Spring Boot not connecting to PostgreSQL

```
Error: Connection timeout
Solution:
- Verify Docker containers running: docker compose ps
- Check database is healthy: docker compose logs postgres
- Verify credentials in application.properties
- Test connection: psql -h localhost -U postgres
```

#### 2. Angular not communicating with API

```
Error: CORS error in browser console
Solution:
- Check @CrossOrigin("http://localhost:4200") on controller
- Verify API URL in environment.ts is correct
- Ensure Spring Boot is running on port 8080
- Check network tab in browser DevTools
```

#### 3. Docker Compose services not starting

```
Error: Exit code 1
Solution:
- Check logs: docker compose logs [service-name]
- Ensure ports not in use: lsof -i :5432
- Rebuild images: docker compose down && docker compose up --build
- Check .env file exists and is readable
```

#### 4. Node/Angular version conflicts

```
Error: Version mismatch warnings
Solution:
- Clear node_modules: rm -rf node_modules
- Clear npm cache: npm cache clean --force
- Reinstall: npm install
- Verify versions: node --version, npm --version, ng version
```

#### 5. Maven build taking too long

```
Error: Slow builds
Solution:
- Increase heap: export MAVEN_OPTS="-Xmx1024m"
- Skip tests: ./mvnw package -DskipTests
- Use daemon: ./mvnw clean install -T 1C (parallel build)
- Check disk space: df -h
```

### CTO Decision: To Standalone or NgModule?

**Current Standard: NgModule (3-Zone Architecture)**

We use NgModule for:
- Clear separation of concerns
- Explicit feature boundaries
- Easier to scale to large teams
- Better for monolithic SaaS apps

Standalone Components are better for:
- Micro frontend architecture
- Simple single-feature apps
- Rapid prototyping

**Decision: Stick with NgModule for this project.**

### CTO Decision: Spring Boot + Node.js Comparison

**Current Standard: Spring Boot 3.4 (Java 21)**

Why Java over Node.js:

| Aspect | Java 21 + Spring Boot | Node.js + Express |
|--------|----------------------|-------------------|
| Type Safety | Compile-time | Runtime |
| Concurrency | Virtual Threads | Event loop + callbacks |
| Memory | Managed | Manual GC |
| Production Stability | Battle-tested | Evolving |
| Enterprise Features | Built-in | Add-on libraries |
| Team Hiring | Easier | Harder |
| Build Time | Fast (Maven) | Fast (npm) |
| Deployment | JAR file | Node process |

**Decision: Java + Spring Boot for production SaaS**

---

## FINAL CHECKLIST

Before considering "complete":

- [ ] All services running locally without errors
- [ ] Authentication batch deployed and tested
- [ ] Frontend and backend communicating successfully
- [ ] Git repository initialized with all code
- [ ] Docker Compose file working smoothly
- [ ] Database migrations running automatically
- [ ] API health check endpoint responding
- [ ] Angular build completes without warnings
- [ ] Code follows architectural guidelines (3-Zone)
- [ ] All developers can run full stack locally
- [ ] Tailwind CSS styling applied and working
- [ ] Security: No hardcoded secrets in code
- [ ] Security: Environment variables for all config
- [ ] Logging working in both frontend and backend
- [ ] Error handling implemented
- [ ] Documentation updated

---

## NEXT STEPS

1. **Complete Batch 2** (User Management) following same workflow
2. **Set up CI/CD** (GitHub Actions) for automatic testing
3. **Add monitoring** (Prometheus/Grafana) to Docker Compose
4. **Create API documentation** (Swagger/OpenAPI)
5. **Implement caching** with Redis for performance
6. **Add rate limiting** to API endpoints
7. **Set up automated backups** for PostgreSQL
8. **Create deployment playbooks** for production
9. **Document SOP** for the entire team
10. **Plan Kubernetes migration** when thresholds hit

---

## SUPPORT & RESOURCES

- **Spring Boot Docs:** https://spring.io/projects/spring-boot
- **Angular Docs:** https://angular.io/docs
- **PostgreSQL Docs:** https://www.postgresql.org/docs/
- **Docker Docs:** https://docs.docker.com/
- **Inngest Docs:** https://www.inngest.com/docs
- **Tailwind CSS Docs:** https://tailwindcss.com/docs

---

**END OF COMPLETE GUIDE**

*This document is the single source of truth for the Clop Project. Execute every step, skip nothing, and you will have a production-ready SaaS platform.*

**Last Updated:** December 21, 2025  
**Status:** READY FOR EXECUTION  
**Difficulty:** Beginner to Intermediate  
**Estimated Time to Complete:** 4-6 weeks (solo) / 2-3 weeks (team)
