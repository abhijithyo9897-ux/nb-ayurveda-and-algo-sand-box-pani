# 🚀 Clop Project: Master Technical Execution Guide & Engineering Handbook
**2025 Enterprise Edition (Spring Boot + Inngest + Angular)**

**Version:** 2.0  
**Author:** CTO (Architecture & Engineering Standards)  
**Date:** December 21, 2025  
**Status:** Execute line-by-line. Nothing skipped.  
**Backend:** Spring Boot 3.4+ (Java 21 LTS) + Inngest  
**Frontend:** Angular 17+ (3-Zone Architecture)  
**Infrastructure:** Docker Compose → Kubernetes Scaling

---

## TABLE OF CONTENTS

1. [Executive Summary](#executive-summary)
2. [Phase 0: Engineering Environment](#phase-0-engineering-environment)
3. [Phase 1: Initialize the Universe](#phase-1-initialize-the-universe)
4. [Phase 1.5: Infrastructure & Docker](#phase-15-infrastructure--docker)
5. [Phase 2: Batch Workflow](#phase-2-batch-workflow)
6. [Phase 3: Scaling & Kubernetes](#phase-3-scaling--kubernetes)
7. [Complete SaaS Feature Map](#complete-saas-feature-map)
8. [Troubleshooting & CTO Decisions](#troubleshooting--cto-decisions)

---

## EXECUTIVE SUMMARY

The directive for Clop is unambiguous:

> **"We do not build prototypes. We build a Scalable System from the very first line of code."**

The 2025 edition represents a strategic architectural upgrade to **Heavy Enterprise Standards**:

- **Backend:** Spring Boot 3.4+ (Java 21 LTS) replaces Node.js/Express for type-safe concurrency, production stability, and enterprise ecosystem integration
- **Reliability Layer:** Inngest handles all background jobs, workflows, and async operations (email, notifications, scheduled tasks)
- **Frontend:** Angular with 3-Zone modular architecture (Core, Shared, Features) using NgModules for scalability
- **Infrastructure:** Docker Compose for local development with a clear migration path to Kubernetes for production scaling
- **Database:** PostgreSQL 15+ managed locally, upgradeable to AWS RDS without code changes
- **Caching:** Redis for distributed caching, upgradeable to AWS ElastiCache

This document is your **Constitution + SOP**: follow it line by line and you will have a production-ready architecture running locally with a clear roadmap to Kubernetes-based cloud scaling.

---

## PHASE 0: ENGINEERING ENVIRONMENT

Before you create a single project file, establish your development environment precisely.

### 0.1 Operating System & Shell Setup

#### **Windows 11 Users: WSL2 is Mandatory**

```powershell
# Open PowerShell as Administrator
wsl --install

# After reboot, open Ubuntu from Start Menu
# Create Linux username and password
# All subsequent commands run in Ubuntu terminal
```

#### **macOS Users: Xcode Command Line Tools**

```bash
xcode-select --install

# Verify installation
xcode-select -p
# Output: /Applications/Xcode.app/Contents/Developer
```

#### **Linux Users: Verify Build Tools**

```bash
# Debian/Ubuntu
sudo apt update && sudo apt install build-essential curl git

# Fedora/RHEL
sudo dnf groupinstall "Development Tools"
```

---

### 0.2 Runtime Engines: Java + Node

#### **0.2.1 Install Java 21 LTS (Backend Primary Runtime)**

Java is now your **primary backend runtime**. Spring Boot requires Java 21 LTS minimum.

**Ubuntu/WSL Installation:**

```bash
sudo apt update
sudo apt install openjdk-21-jdk

# Verify installation
java -version
# Expected output: openjdk version "21.x.x"

# Verify JAVA_HOME is set
echo $JAVA_HOME
```

**macOS Installation:**

```bash
# Using Homebrew (recommended)
brew install openjdk@21

# Set JAVA_HOME in ~/.zshrc or ~/.bash_profile
export JAVA_HOME=$(/usr/libexec/java_home -v 21)

# Verify
java -version
```

#### **0.2.2 Install Node.js 24 LTS via NVM (Frontend Only)**

Node.js is now used **exclusively for Angular CLI and frontend tooling**. The backend runs on Java.

```bash
# Install NVM
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash

# Reload shell
source ~/.bashrc  # or ~/.zshrc on macOS

# Install Node 24 LTS
nvm install 24
nvm use 24
nvm alias default 24

# Verify
node --version   # v24.x.x
npm --version    # 10.x+
```

---

### 0.3 Container Orchestration: Docker Desktop

Docker is mandatory for local development. We will use Docker for PostgreSQL, Inngest dev server, and optional Spring Boot containerization.

**Installation:**
- Visit https://www.docker.com/products/docker-desktop
- Download and install for your OS
- Enable WSL2 backend (Windows only)

**Verification:**

```bash
docker --version
# Docker version 25.x+

docker compose version
# Docker Compose version 2.x+
```

---

### 0.4 IDE: Polyglot VS Code Setup

Visual Studio Code is your primary editor. Install these extensions **in this exact order**:

#### **Essential Extensions:**

1. **Extension Pack for Java** (by Microsoft) - CRITICAL
   - Includes: Maven, Debugger, IntelliSense for Spring Boot
   - Provides: Java language support, Maven commands
   
2. **Spring Boot Tools** (by VMware)
   - Provides: Spring configuration file navigation, Spring Boot dashboard
   - Enables: Easy debugging of Spring properties
   
3. **Angular Language Service** (by Angular)
   - Provides: Type checking in Angular templates
   - Enables: Instant validation of template bindings

#### **Optional but Recommended:**

- **Docker** (Microsoft) - Manage containers from IDE
- **Prettier** (Prettier) - Code formatter for TypeScript/HTML
- **REST Client** (Huachao) - Test API endpoints directly in editor
- **GitLens** (GitKraken) - Git history visualization

#### **VS Code Settings (.vscode/settings.json):**

```json
{
  "[java]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "redhat.java"
  },
  "[typescript]": {
    "editor.formatOnSave": true,
    "editor.defaultFormatter": "esbenp.prettier-vscode"
  },
  "[html]": {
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
  ]
}
```

---

### 0.5 Git Configuration

```bash
# Configure globally
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Generate SSH key for GitHub
ssh-keygen -t ed25519 -C "your.email@example.com"

# Add to GitHub account
cat ~/.ssh/id_ed25519.pub

# Test connection
ssh -T git@github.com
# Should output: Hi [username]! You've authenticated successfully.
```

---

## PHASE 1: INITIALIZE THE UNIVERSE

### Goal

Create a working skeleton on your machine:
- Spring Boot 3.4+ backend (Java 21) with Inngest
- Angular 17+ frontend (3-zone architecture)
- PostgreSQL + Inngest dev server via Docker
- Git initialized with safety controls

**Estimated Time:** 60 minutes

---

### STEP 1.1: Create Workspace Root

```bash
# Navigate to your projects directory
cd ~/Projects  # or wherever you store code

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
.classpath
.project
.settings/

# Node/Angular
node_modules/
dist/
.angular/
npm-debug.log

# IDE
.vscode/settings.json
.vscode/launch.json
.idea/
*.swp
*.swo

# Environment & Secrets
.env
.env.local
.env.*.local

# Docker volumes
postgres-data/

# OS
.DS_Store
Thumbs.db
*.log

# Docker
.docker/
EOF

# First commit - establish safety baseline
git add .gitignore
git commit -m "chore: initialize workspace with safety baseline"

# Verify
git log --oneline
# Should show: chore: initialize workspace with safety baseline
```

**Why .gitignore first?** Because secrets and database volumes should NEVER be committed.

---

### STEP 1.2: Initialize Backend (Spring Boot + Inngest)

The backend is now a Spring Boot application. We do not scaffold manually; we use the **Spring Initializr** to generate a production-ready skeleton.

#### **1.2.1 Generate Spring Boot Project**

1. Open browser: https://start.spring.io
2. Configure these exact settings:
   - **Project:** Maven
   - **Language:** Java
   - **Spring Boot Version:** 3.4.1 (or latest 3.4.x)
   - **Project Metadata:**
     - Group: `com.clop`
     - Artifact: `clop-api`
     - Name: `Clop API`
     - Package name: `com.clop.clopapi`
   
3. **Dependencies to add:**
   - Spring Web
   - Spring Data JPA
   - PostgreSQL Driver
   - Lombok
   - Validation

4. Click **Generate** → Download the ZIP file

5. **Extract and organize:**

```bash
# Back in Clop-Project root
unzip ~/Downloads/clop-api.zip

# Rename the extracted folder
mv clop-api-* Clop-api

# Verify structure
cd Clop-api
ls -la
# Should show: pom.xml, src/, mvnw, mvnw.cmd, etc.

# Test Maven works
./mvnw --version
# Should output: Apache Maven 3.9.x
```

#### **1.2.2 Add Inngest Dependency**

Inngest provides background job reliability. Add it to your Maven dependencies.

**File: `Clop-api/pom.xml`** (Find the `<dependencies>` section, add this block)

```xml
<!-- Inside <dependencies> block, after existing Spring dependencies -->
<dependency>
    <groupId>com.inngest</groupId>
    <artifactId>inngest-core</artifactId>
    <version>0.6.0</version>
</dependency>
```

**Verify dependency is fetched:**

```bash
cd Clop-api
./mvnw dependency:resolve
# Maven downloads all dependencies
```

#### **1.2.3 Create Spring Boot Project Structure**

Spring Boot uses a standard structure. Create additional directories for organization:

```bash
# While in Clop-api/
mkdir -p src/main/java/com/clop/clopapi/{
  config,
  controller,
  service,
  model,
  repository,
  functions,
  exception,
  dto
}

# Verify
tree src/main/java/com/clop/clopapi/
# Or on Windows: dir /s src
```

**Expected structure:**

```
Clop-api/
├── src/
│   ├── main/
│   │   ├── java/com/clop/clopapi/
│   │   │   ├── ClopApiApplication.java (main entry)
│   │   │   ├── config/            (Spring configs)
│   │   │   ├── controller/        (REST endpoints)
│   │   │   ├── service/           (business logic)
│   │   │   ├── model/             (JPA entities)
│   │   │   ├── repository/        (data access)
│   │   │   ├── functions/         (Inngest handlers)
│   │   │   ├── dto/               (request/response DTOs)
│   │   │   └── exception/         (custom exceptions)
│   │   └── resources/
│   │       ├── application.properties
│   │       └── application-dev.properties
│   └── test/
├── pom.xml
├── Dockerfile
└── .mvn/
```

#### **1.2.4 Configure Application Properties (The Vault)**

Replace environment configuration from Node's `.env` with Spring Boot's `application.properties`.

**File: `Clop-api/src/main/resources/application.properties`**

```properties
# =========================
# SERVER CONFIGURATION
# =========================
server.port=8080
server.servlet.context-path=/

# =========================
# DATABASE (PostgreSQL)
# =========================
spring.datasource.url=jdbc:postgresql://localhost:5432/clop_db
spring.datasource.username=postgres
spring.datasource.password=password
spring.jpa.database-platform=org.hibernate.dialect.PostgreSQLDialect
spring.jpa.hibernate.ddl-auto=update
spring.jpa.show-sql=false
spring.jpa.properties.hibernate.format_sql=true

# Connection Pool (HikariCP - default in Spring Boot)
spring.datasource.hikari.maximum-pool-size=10
spring.datasource.hikari.minimum-idle=5
spring.datasource.hikari.connection-timeout=20000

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
logging.pattern.console=%d{HH:mm:ss.SSS} [%thread] %-5level %logger{36} - %msg%n

# =========================
# ACTUATOR (Health & Metrics)
# =========================
management.endpoints.web.exposure.include=health,info,metrics
management.endpoint.health.show-details=always
```

**File: `Clop-api/src/main/resources/application-dev.properties`** (Development overrides)

```properties
spring.datasource.url=jdbc:postgresql://localhost:5432/clop_db
spring.jpa.hibernate.ddl-auto=create-drop
logging.level.com.clop=DEBUG
```

---

### STEP 1.3: Initialize Frontend (Angular 3-Zone Architecture)

Go back to project root and generate Angular application.

```bash
cd ..  # Back to Clop-Project root

# Generate Angular app with strict settings
ng new Clop-stack \
  --style=scss \
  --routing=true \
  --strict \
  --skip-git=true

# When prompted: Accept all defaults
```

**Enter frontend directory:**

```bash
cd Clop-stack

# Verify Angular CLI works
ng version
# Should show: Angular 17+
```

#### **1.3.1 Create 3-Zone Architecture**

The 3-Zone System is the architectural foundation for all SaaS apps.

**Zone A: CORE** - The Brain (singletons, global services)
**Zone B: SHARED** - The Bricks (reusable dumb UI components)
**Zone C: FEATURES** - The Pages (smart components, lazy-loaded modules)

```bash
# ZONE A: Create Core module with supporting directories
ng generate module core --skip-tests

mkdir -p src/app/core/{
  services,
  guards,
  models,
  interceptors,
  pipes
}

# ZONE B: Create Shared module with UI component directory
ng generate module shared --skip-tests

mkdir -p src/app/shared/components

# Create shared barrel file (component menu)
touch src/app/shared/index.ts

# ZONE C: Create Features directory
mkdir -p src/app/features
```

#### **1.3.2 Create Feature Module Placeholders**

We create the "Map" - all pages we know we'll need. Lazy-loaded for performance.

```bash
# Each command creates a module AND wires lazy-loading route
ng generate module features/auth --route auth --module app-routing.module --skip-tests
ng generate module features/dashboard --route dashboard --module app-routing.module --skip-tests
ng generate module features/billing --route billing --module app-routing.module --skip-tests
ng generate module features/employees --route employees --module app-routing.module --skip-tests
ng generate module features/customers --route customers --module app-routing.module --skip-tests
ng generate module features/orders --route orders --module app-routing.module --skip-tests
ng generate module features/settings --route settings --module app-routing.module --skip-tests
```

**CTO Note:** Lazy loading means each feature is a separate bundle. Users only download code for pages they visit.

#### **1.3.3 Create Shared Barrel File**

**File: `Clop-stack/src/app/shared/index.ts`**

```typescript
// ============================================
// SHARED COMPONENT BARREL (The Menu)
// ============================================
// This file is your single import point for all shared UI components
// Usage: import { UIButton, UIInput } from 'src/app/shared';
//
// Components are added here as we build batches

// TODO: UI components will be exported here as we build them
```

#### **1.3.4 Create Environment Configuration**

**File: `Clop-stack/src/environments/environment.ts`** (Development)

```typescript
export const environment = {
  production: false,
  apiBaseUrl: 'http://localhost:8080'  // Spring Boot backend port
};
```

**File: `Clop-stack/src/environments/environment.prod.ts`** (Production)

```typescript
export const environment = {
  production: true,
  apiBaseUrl: 'https://api.your-domain.com'  // Updated in Phase 3
};
```

#### **1.3.5 Test Frontend is Alive**

```bash
# Still in Clop-stack/
ng serve

# You should see:
# ✔ Compiled successfully.
# ⠧ Compiling...
# Application bundle generation complete. [X.XXX seconds]
#
# ➜  Local:   http://localhost:4200/
```

Open browser to http://localhost:4200. You should see Angular welcome page.

**Hit Ctrl+C to stop Angular**

```bash
cd ..  # Back to Clop-Project root
```

---

## PHASE 1.5: INFRASTRUCTURE & DOCKER

### Goal

Wire PostgreSQL, Inngest, and Spring Boot together using Docker Compose so all services run on isolated network bridges. Local development becomes a single `docker-compose up` command.

---

### STEP 1.5.1: Create Environment Vault

The `.env` file contains all secrets and configuration. **NEVER commit this file.**

**File: `Clop-Project/.env`**

```bash
# ============================================
# 🔐 CLOP VAULT - LOCAL DEVELOPMENT ONLY
# ============================================
# This file contains secrets. NEVER commit to Git.
# Add to .gitignore (already done).

# =========================
# ENVIRONMENT & SERVER
# =========================
NODE_ENV=development
SPRING_PROFILES_ACTIVE=dev

# =========================
# POSTGRESQL DATABASE
# =========================
DB_HOST=postgres
DB_PORT=5432
DB_USER=postgres
DB_PASSWORD=SecureLocalPassword123!
DB_NAME=clop_db

# =========================
# INNGEST CONFIGURATION
# =========================
INNGEST_EVENT_KEY=local
INNGEST_SIGNING_KEY=local
INNGEST_API_URL=http://inngest:8288

# =========================
# JWT & SECURITY (Change in production)
# =========================
JWT_SECRET=local_development_secret_change_in_production
JWT_EXPIRY=7d
CORS_ORIGIN=http://localhost:4200

# =========================
# SPRING BOOT SPECIFIC
# =========================
SPRING_JPA_HIBERNATE_DDL_AUTO=update
SPRING_JPA_SHOW_SQL=false
```

**Critical:** Verify `.env` is in `.gitignore`

```bash
grep ".env" .gitignore
# Should output: .env
```

---

### STEP 1.5.2: Create Dockerfile for Spring Boot

Spring Boot can run in Docker. We'll use a multi-stage build for efficiency.

**File: `Clop-api/Dockerfile`**

```dockerfile
# Stage 1: Build stage (Maven compilation)
FROM maven:3.9-eclipse-temurin-21 AS builder

WORKDIR /app

# Copy Maven config
COPY pom.xml .

# Copy source code
COPY src ./src

# Build application
RUN mvn clean package -DskipTests

# Stage 2: Runtime stage
FROM eclipse-temurin:21-jre-alpine

WORKDIR /app

# Copy compiled JAR from builder
COPY --from=builder /app/target/*.jar app.jar

# Expose Spring Boot default port
EXPOSE 8080

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
  CMD wget --quiet --tries=1 --spider http://localhost:8080/actuator/health || exit 1

# Run Spring Boot application
ENTRYPOINT ["java", "-jar", "app.jar"]
```

---

### STEP 1.5.3: Create docker-compose.yml (Infrastructure Manifest)

This file defines all services: PostgreSQL, Inngest, and Spring Boot (optional - we'll run it locally for faster iteration).

**File: `Clop-Project/docker-compose.yml`**

```yaml
version: '3.9'

services:
  # ============================================
  # POSTGRESQL DATABASE
  # ============================================
  postgres:
    image: postgres:16-alpine
    container_name: clop_postgres
    
    environment:
      POSTGRES_USER: ${DB_USER}
      POSTGRES_PASSWORD: ${DB_PASSWORD}
      POSTGRES_DB: ${DB_NAME}
    
    volumes:
      # Persist database between container restarts
      - postgres_data:/var/lib/postgresql/data
    
    ports:
      # Bind ONLY to localhost for security
      - "127.0.0.1:5432:5432"
    
    networks:
      - clop_network
    
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U ${DB_USER}"]
      interval: 10s
      timeout: 5s
      retries: 5
    
    restart: unless-stopped

  # ============================================
  # INNGEST DEV SERVER (Reliability Layer)
  # ============================================
  inngest:
    image: inngest/inngest:latest
    container_name: clop_inngest
    
    environment:
      INNGEST_EVENT_KEY: ${INNGEST_EVENT_KEY}
      INNGEST_SIGNING_KEY: ${INNGEST_SIGNING_KEY}
    
    ports:
      - "127.0.0.1:8288:8288"
    
    networks:
      - clop_network
    
    healthcheck:
      test: ["CMD", "wget", "--quiet", "--tries=1", "--spider", "http://localhost:8288/health"]
      interval: 10s
      timeout: 5s
      retries: 5
    
    restart: unless-stopped

  # ============================================
  # SPRING BOOT API (Optional - usually run locally for dev speed)
  # Uncomment when you want to run everything in Docker
  # ============================================
  # api:
  #   build:
  #     context: ./Clop-api
  #     dockerfile: Dockerfile
  #   container_name: clop_api
  #   ports:
  #     - "127.0.0.1:8080:8080"
  #   environment:
  #     SPRING_DATASOURCE_URL: jdbc:postgresql://postgres:5432/${DB_NAME}
  #     SPRING_DATASOURCE_USERNAME: ${DB_USER}
  #     SPRING_DATASOURCE_PASSWORD: ${DB_PASSWORD}
  #     INNGEST_API_URL: ${INNGEST_API_URL}
  #     JWT_SECRET: ${JWT_SECRET}
  #   depends_on:
  #     postgres:
  #       condition: service_healthy
  #     inngest:
  #       condition: service_healthy
  #   networks:
  #     - clop_network
  #   restart: unless-stopped

volumes:
  postgres_data:
    driver: local

networks:
  clop_network:
    driver: bridge
```

---

### STEP 1.5.4: Start Infrastructure & Verify

```bash
# From Clop-Project root
docker-compose up -d

# Check containers are running
docker ps

# You should see:
# CONTAINER ID   IMAGE                STATUS
# xxxxxx         postgres:16-alpine   Up X seconds (healthy)
# xxxxxx         inngest/inngest      Up X seconds (healthy)
```

#### **Verify PostgreSQL**

```bash
# Connect to Postgres inside Docker
docker exec -it clop_postgres psql -U postgres -d clop_db

# Inside psql:
\dt    # List tables (should be empty)
\q     # Quit
```

#### **Verify Inngest Dev Server**

Open browser: http://localhost:8288

You should see the Inngest Dashboard with no events yet. ✅

---

### STEP 1.5.5: Start Spring Boot (Local or Docker)

**Option A: Local Development (Recommended - faster iteration)**

```bash
cd Clop-api

./mvnw spring-boot:run
```

You should see:

```
  .   ____          _            __ _ _
 /\\ / ___'_ __ _ _(_)_ __  __ _ \ \ \ \
( ( )\___ | '_ | '_| | '_ \/ _` | \ \ \ \
 \\/  ___)| |_)| | | | | || (_| |  ) ) ) )
  '  |____| .__|_| |_|_| |_\__, | / / / /
 =========|_|==============|___/=/_/_/_/
 :: Spring Boot ::        (v3.4.1)

2025-12-21 15:30:00.123  INFO 12345 --- [  main] com.clop.clopapi.ClopApiApplication   : Started ClopApiApplication in 3.456 seconds
```

#### **Verify Health Check**

In another terminal:

```bash
curl http://localhost:8080/actuator/health

# Response should be:
# {"status":"UP"}
```

---

### STEP 1.5.6: Start Angular Frontend

```bash
cd Clop-stack
ng serve

# Open http://localhost:4200
```

---

### ✅ PHASE 1 COMPLETE

You now have:

| Service | Port | Status |
|---------|------|--------|
| PostgreSQL | 5432 | ✅ Running |
| Inngest | 8288 | ✅ Dashboard at http://localhost:8288 |
| Spring Boot API | 8080 | ✅ Health at http://localhost:8080/actuator/health |
| Angular Frontend | 4200 | ✅ UI at http://localhost:4200 |

All on isolated Docker network. All configuration in environment variables. All code in Git.

---

## PHASE 2: BATCH WORKFLOW (SOP-02)

### Understanding the Batch System

A **Batch** is a complete feature: one page + one backend endpoint + one database table.

**Every batch follows the same 5-step pattern:**

1. **Git:** Create feature branch
2. **Core:** Models + Services (brain)
3. **Shared:** UI components (bricks)
4. **Features:** Page components (assembly)
5. **Test & Merge**

---

### BATCH-01: Authentication (Spring Boot + Inngest)

#### **Step 1: Git Branch**

```bash
cd Clop-Project/Clop-api
git checkout -b feature/auth-registration

# Verify
git branch
# Should show: * feature/auth-registration
```

#### **Step 2: Backend - User Entity & Repository**

**File: `Clop-api/src/main/java/com/clop/clopapi/model/User.java`**

```java
package com.clop.clopapi.model;

import jakarta.persistence.*;
import lombok.Getter;
import lombok.Setter;
import lombok.AllArgsConstructor;
import lombok.NoArgsConstructor;
import java.time.Instant;

@Entity
@Table(name = "users")
@Getter
@Setter
@NoArgsConstructor
@AllArgsConstructor
public class User {
    
    @Id
    @GeneratedValue(strategy = GenerationType.UUID)
    private String id;
    
    @Column(nullable = false, unique = true)
    private String email;
    
    @Column(nullable = false)
    private String passwordHash;
    
    @Column(nullable = false)
    private String role = "USER";
    
    @Column(nullable = false)
    private Instant createdAt = Instant.now();
    
    @Column(nullable = false)
    private Instant updatedAt = Instant.now();
}
```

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
}
```

#### **Step 3: Backend - Inngest Configuration**

**File: `Clop-api/src/main/java/com/clop/clopapi/config/InngestConfig.java`**

```java
package com.clop.clopapi.config;

import com.inngest.InngestClient;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;

@Configuration
public class InngestConfig {
    
    @Bean
    public InngestClient inngestClient() {
        return InngestClient.builder()
            .eventKey(System.getenv().getOrDefault("INNGEST_EVENT_KEY", "local"))
            .signingKey(System.getenv().getOrDefault("INNGEST_SIGNING_KEY", "local"))
            .build();
    }
}
```

#### **Step 4: Backend - Auth Service (Business Logic)**

**File: `Clop-api/src/main/java/com/clop/clopapi/service/AuthService.java`**

```java
package com.clop.clopapi.service;

import com.clop.clopapi.model.User;
import com.clop.clopapi.repository.UserRepository;
import com.clop.clopapi.dto.RegisterRequest;
import com.clop.clopapi.dto.AuthResponse;
import com.inngest.InngestClient;
import com.inngest.event.InngestEvent;
import lombok.RequiredArgsConstructor;
import org.springframework.security.crypto.bcrypt.BCryptPasswordEncoder;
import org.springframework.stereotype.Service;
import java.util.Map;

@Service
@RequiredArgsConstructor
public class AuthService {
    
    private final UserRepository userRepository;
    private final InngestClient inngestClient;
    private final BCryptPasswordEncoder passwordEncoder = new BCryptPasswordEncoder();
    
    /**
     * Register new user and trigger welcome email via Inngest
     */
    public AuthResponse register(RegisterRequest request) {
        // Check if user exists
        if (userRepository.findByEmail(request.getEmail()).isPresent()) {
            throw new RuntimeException("Email already registered");
        }
        
        // Create user entity
        User user = new User();
        user.setEmail(request.getEmail());
        user.setPasswordHash(passwordEncoder.encode(request.getPassword()));
        user.setRole("USER");
        
        // Save to database
        User savedUser = userRepository.save(user);
        
        // Emit Inngest event (async welcome email)
        Map<String, Object> eventData = Map.of(
            "email", savedUser.getEmail(),
            "userId", savedUser.getId(),
            "userName", savedUser.getEmail().split("@")[0]
        );
        
        inngestClient.send(
            new InngestEvent("auth/user.registered", eventData)
        );
        
        return new AuthResponse(
            savedUser.getId(),
            savedUser.getEmail(),
            "User registered successfully"
        );
    }
}
```

#### **Step 5: Backend - Inngest Background Function (Welcome Email)**

**File: `Clop-api/src/main/java/com/clop/clopapi/functions/WelcomeEmailFunction.java`**

```java
package com.clop.clopapi.functions;

import com.inngest.annotations.InngestFunction;
import com.inngest.annotations.TriggerEvent;
import com.inngest.event.InngestEvent;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Component;

@Component
@Slf4j
public class WelcomeEmailFunction {
    
    /**
     * Handles async welcome email sending when user registers
     * Triggered by: auth/user.registered event
     */
    @InngestFunction(
        name = "Send Welcome Email",
        trigger = @TriggerEvent(value = "auth/user.registered")
    )
    public void sendWelcomeEmail(InngestEvent event) {
        String email = (String) event.getData().get("email");
        String userId = (String) event.getData().get("userId");
        String userName = (String) event.getData().get("userName");
        
        log.info("Sending welcome email to: {} (userId={})", email, userId);
        
        try {
            // TODO: Integrate with email provider (SendGrid, AWS SES, etc.)
            // For now, just log
            log.info("Welcome email sent successfully to {}", email);
            
        } catch (Exception e) {
            log.error("Failed to send welcome email to {}: {}", email, e.getMessage());
            throw new RuntimeException(e);
        }
    }
}
```

#### **Step 6: Backend - REST Controller (HTTP Endpoint)**

**File: `Clop-api/src/main/java/com/clop/clopapi/controller/AuthController.java`**

```java
package com.clop.clopapi.controller;

import com.clop.clopapi.service.AuthService;
import com.clop.clopapi.dto.RegisterRequest;
import com.clop.clopapi.dto.AuthResponse;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping("/api/auth")
@RequiredArgsConstructor
public class AuthController {
    
    private final AuthService authService;
    
    @PostMapping("/register")
    public ResponseEntity<AuthResponse> register(@RequestBody RegisterRequest request) {
        AuthResponse response = authService.register(request);
        return ResponseEntity.ok(response);
    }
    
    @GetMapping("/health")
    public ResponseEntity<?> health() {
        return ResponseEntity.ok(Map.of("status", "UP"));
    }
}
```

#### **Step 7: Backend - DTOs**

**File: `Clop-api/src/main/java/com/clop/clopapi/dto/RegisterRequest.java`**

```java
package com.clop.clopapi.dto;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class RegisterRequest {
    private String email;
    private String password;
}
```

**File: `Clop-api/src/main/java/com/clop/clopapi/dto/AuthResponse.java`**

```java
package com.clop.clopapi.dto;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class AuthResponse {
    private String userId;
    private String email;
    private String message;
}
```

#### **Step 8: Frontend - Core Auth Service**

**File: `Clop-stack/src/app/core/services/auth.service.ts`**

```typescript
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { BehaviorSubject, Observable } from 'rxjs';
import { environment } from 'src/environments/environment';

export interface RegisterRequest {
  email: string;
  password: string;
}

export interface AuthResponse {
  userId: string;
  email: string;
  message: string;
}

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private apiUrl = `${environment.apiBaseUrl}/api/auth`;
  private userSubject = new BehaviorSubject<any>(null);
  public user$ = this.userSubject.asObservable();

  constructor(private http: HttpClient) {}

  register(request: RegisterRequest): Observable<AuthResponse> {
    return this.http.post<AuthResponse>(`${this.apiUrl}/register`, request);
  }
}
```

#### **Step 9: Frontend - Shared UI Components**

**Generate components:**

```bash
cd Clop-stack
ng generate component shared/components/ui-input --skip-tests
ng generate component shared/components/ui-button --skip-tests
```

**File: `Clop-stack/src/app/shared/components/ui-input/ui-input.component.ts`**

```typescript
import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';

@Component({
  selector: 'ui-input',
  standalone: true,
  imports: [CommonModule, FormsModule],
  template: `
    <div class="input-group">
      <label *ngIf="label" class="input-label">{{ label }}</label>
      <input
        [type]="type"
        [value]="value"
        [placeholder]="placeholder"
        [disabled]="disabled"
        (input)="onChange($event)"
        class="input-field"
      />
      <small *ngIf="error" class="input-error">{{ error }}</small>
    </div>
  `,
  styles: [`
    .input-group { margin-bottom: 1rem; }
    .input-label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
    .input-field { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; }
    .input-field:focus { outline: none; border-color: #0066cc; }
    .input-error { color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem; }
  `]
})
export class UIInputComponent {
  @Input() type: string = 'text';
  @Input() label: string = '';
  @Input() placeholder: string = '';
  @Input() value: string = '';
  @Input() error: string = '';
  @Input() disabled: boolean = false;
  @Output() valueChange = new EventEmitter<string>();

  onChange(event: any) {
    this.valueChange.emit(event.target.value);
  }
}
```

**File: `Clop-stack/src/app/shared/components/ui-button/ui-button.component.ts`**

```typescript
import { Component, Input, Output, EventEmitter } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'ui-button',
  standalone: true,
  imports: [CommonModule],
  template: `
    <button
      [type]="type"
      [disabled]="disabled || loading"
      (click)="click.emit()"
      class="btn"
      [class.btn-primary]="variant === 'primary'"
      [class.btn-secondary]="variant === 'secondary'"
    >
      <span *ngIf="!loading">{{ label }}</span>
      <span *ngIf="loading" class="spinner"></span>
    </button>
  `,
  styles: [`
    .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; }
    .btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .btn-primary { background-color: #0066cc; color: white; }
    .btn-primary:hover:not(:disabled) { background-color: #0052a3; }
    .spinner { display: inline-block; width: 1rem; height: 1rem; border: 2px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
  `]
})
export class UIButtonComponent {
  @Input() label: string = 'Button';
  @Input() type: string = 'button';
  @Input() variant: 'primary' | 'secondary' = 'primary';
  @Input() disabled: boolean = false;
  @Input() loading: boolean = false;
  @Output() click = new EventEmitter<void>();
}
```

**File: `Clop-stack/src/app/shared/index.ts`** (Update barrel)

```typescript
export * from './components/ui-input/ui-input.component';
export * from './components/ui-button/ui-button.component';
```

#### **Step 10: Frontend - Registration Page**

**Generate page:**

```bash
ng generate component features/auth/pages/register-page --skip-tests
```

**File: `Clop-stack/src/app/features/auth/pages/register-page/register-page.component.ts`**

```typescript
import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { AuthService, RegisterRequest } from 'src/app/core/services/auth.service';
import { UIInputComponent, UIButtonComponent } from 'src/app/shared';

@Component({
  selector: 'app-register-page',
  standalone: true,
  imports: [CommonModule, FormsModule, UIInputComponent, UIButtonComponent],
  template: `
    <div class="register-container">
      <div class="register-card">
        <h1>Create Account</h1>
        
        <div *ngIf="error" class="alert alert-error">{{ error }}</div>
        <div *ngIf="success" class="alert alert-success">{{ success }}</div>
        
        <form (ngSubmit)="onRegister()">
          <ui-input
            type="email"
            label="Email"
            placeholder="you@example.com"
            [(ngModel)]="email"
            [error]="emailError"
            name="email"
          ></ui-input>
          
          <ui-input
            type="password"
            label="Password"
            placeholder="••••••••"
            [(ngModel)]="password"
            [error]="passwordError"
            name="password"
          ></ui-input>
          
          <ui-button
            [label]="loading ? 'Creating Account...' : 'Register'"
            type="submit"
            variant="primary"
            [disabled]="!email || !password"
            [loading]="loading"
          ></ui-button>
        </form>
      </div>
    </div>
  `,
  styles: [`
    .register-container { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .register-card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
    h1 { margin: 0 0 1rem; text-align: center; color: #333; }
    form { margin: 1.5rem 0; }
    .alert { padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
    .alert-error { background-color: #f8d7da; color: #721c24; }
    .alert-success { background-color: #d4edda; color: #155724; }
  `]
})
export class RegisterPageComponent {
  email: string = '';
  password: string = '';
  emailError: string = '';
  passwordError: string = '';
  error: string = '';
  success: string = '';
  loading: boolean = false;

  constructor(private authService: AuthService) {}

  onRegister() {
    this.emailError = '';
    this.passwordError = '';
    this.error = '';
    this.success = '';

    if (!this.email) {
      this.emailError = 'Email is required';
      return;
    }
    if (!this.password) {
      this.passwordError = 'Password is required';
      return;
    }

    this.loading = true;
    const request: RegisterRequest = { email: this.email, password: this.password };
    
    this.authService.register(request).subscribe({
      next: (response) => {
        this.loading = false;
        this.success = response.message;
        this.email = '';
        this.password = '';
      },
      error: (err) => {
        this.loading = false;
        this.error = err.error?.message || 'Registration failed';
      }
    });
  }
}
```

#### **Step 11: Wire Auth Routes**

**File: `Clop-stack/src/app/features/auth/auth-routing.module.ts`**

```typescript
import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';
import { RegisterPageComponent } from './pages/register-page/register-page.component';

const routes: Routes = [
  { path: '', redirectTo: 'register', pathMatch: 'full' },
  { path: 'register', component: RegisterPageComponent }
];

@NgModule({
  imports: [RouterModule.forChild(routes)],
  exports: [RouterModule]
})
export class AuthRoutingModule { }
```

#### **Step 12: Test End-to-End**

Ensure Docker, Spring Boot, and Angular are running:

```bash
# Terminal 1: Docker (PostgreSQL + Inngest)
docker-compose up

# Terminal 2: Spring Boot
cd Clop-api && ./mvnw spring-boot:run

# Terminal 3: Angular
cd Clop-stack && ng serve

# Terminal 4: Test
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'
```

**In browser:**
- Navigate to http://localhost:4200/auth/register
- Enter email and password
- Click Register
- Should see: "User registered successfully"
- Check Inngest dashboard (http://localhost:8288) - you should see the `auth/user.registered` event

#### **Step 13: Commit & Merge**

```bash
cd Clop-Project

# Backend changes
cd Clop-api
git add .
git commit -m "feat: auth registration with Inngest welcome email"
git checkout main
git merge feature/auth-registration

# Frontend changes (if separate branch)
cd ../Clop-stack
git add .
git commit -m "feat: registration page with UI components"
git checkout main
git merge feature/auth-registration
```

---

## PHASE 3: SCALING & KUBERNETES

### When to Introduce Kubernetes

Kubernetes is not needed until you have:

1. **Multiple backend services** (API + workers + gateway)
2. **Need for auto-scaling** (requests spike → pods multiply)
3. **Rolling deployments** (zero-downtime updates)
4. **Self-healing** (crashed pod automatically restarts)

### Staging Decision Table

| Stage | Traffic | Services | Orchestration |
|-------|---------|----------|----------------|
| **Local Dev** | Single user | 1 API + DB + Cache | Docker Compose |
| **Early Production** | 100s users/day | 1 API + managed DB | Single EC2 + RDS |
| **Growth Phase** | 1000s+ users/day | API + workers + queue | Kubernetes (EKS) |
| **Enterprise** | Multi-region | Distributed services | Kubernetes + Istio |

### 3.1 Local → Cloud Mapping

When you move to AWS, only environment variables change:

| Local (Phase 1) | Cloud (Phase 3) |
|-----------------|-----------------|
| `postgres:5432` | AWS RDS endpoint |
| `redis:6379` | AWS ElastiCache |
| `.env` file | AWS Secrets Manager |
| `docker-compose up` | `kubectl apply -f k8s/` |
| `localhost:8080` | `api.your-domain.com` |

**Your code never changes.** Spring Boot reads `environment.properties` whether local or Kubernetes.

### 3.2 Kubernetes Deployment Example

When ready, create Kubernetes manifests:

**File: `k8s/api-deployment.yaml`**

```yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: clop-api
  namespace: clop
spec:
  replicas: 3  # Auto-scale between 3-10
  selector:
    matchLabels:
      app: clop-api
  template:
    metadata:
      labels:
        app: clop-api
    spec:
      containers:
      - name: api
        image: YOUR_ECR_REGISTRY/clop-api:latest
        ports:
        - containerPort: 8080
        env:
        - name: SPRING_DATASOURCE_URL
          valueFrom:
            secretKeyRef:
              name: clop-secrets
              key: db-url
        - name: SPRING_DATASOURCE_PASSWORD
          valueFrom:
            secretKeyRef:
              name: clop-secrets
              key: db-password
        - name: JWT_SECRET
          valueFrom:
            secretKeyRef:
              name: clop-secrets
              key: jwt-secret
        livenessProbe:
          httpGet:
            path: /actuator/health
            port: 8080
          initialDelaySeconds: 30
          periodSeconds: 10
        resources:
          requests:
            memory: "512Mi"
            cpu: "250m"
          limits:
            memory: "1Gi"
            cpu: "500m"
---
apiVersion: v1
kind: Service
metadata:
  name: clop-api-service
  namespace: clop
spec:
  type: LoadBalancer
  ports:
  - port: 80
    targetPort: 8080
  selector:
    app: clop-api
```

Deploy to EKS:

```bash
# Create cluster
eksctl create cluster --name clop --region us-east-1

# Apply manifests
kubectl apply -f k8s/

# Check status
kubectl get pods -n clop
kubectl get svc -n clop
```

---

## COMPLETE SAAS FEATURE MAP

Build these features as batches using the SOP-02 pattern:

### Authentication
- [ ] Register (DONE - Batch-01)
- [ ] Login
- [ ] Forgot Password
- [ ] Reset Password  
- [ ] Email Verification
- [ ] 2FA/MFA

### Dashboard
- [ ] Overview with KPIs
- [ ] Activity feed
- [ ] Charts & analytics
- [ ] Quick actions sidebar

### Employee Management
- [ ] List (with search/filter)
- [ ] Detail view
- [ ] Create/Edit
- [ ] Delete with confirmation
- [ ] Roles & permissions
- [ ] Bulk operations

### Orders/Transactions
- [ ] List with pagination
- [ ] Detail view
- [ ] Create order
- [ ] Status tracking
- [ ] Invoice generation
- [ ] Export to PDF/CSV

### Billing & Payments
- [ ] Subscription plans
- [ ] Billing history
- [ ] Invoice management
- [ ] Payment methods
- [ ] Upgrade/downgrade
- [ ] Stripe integration

### Settings
- [ ] Company settings
- [ ] User profile
- [ ] Team members
- [ ] API keys
- [ ] Integrations (n8n, Slack, etc.)
- [ ] Audit logs
- [ ] Data export

---

## TROUBLESHOOTING & CTO DECISIONS

### Q: Maven build fails?

```bash
# Clear cache and rebuild
cd Clop-api
./mvnw clean package
```

### Q: Spring Boot not connecting to PostgreSQL?

```bash
# Check Postgres is running
docker ps | grep postgres

# Check connection string in application.properties
grep datasource src/main/resources/application.properties

# Test connection
docker exec clop_postgres psql -U postgres -d clop_db -c "\dt"
```

### Q: Inngest events not showing?

```bash
# Check Inngest container logs
docker logs clop_inngest

# Visit dashboard: http://localhost:8288

# Check Spring Boot sent event
grep "InngestEvent" Clop-api/logs/* 2>/dev/null | tail -20
```

### Q: Angular can't call Spring Boot API?

```bash
# Check CORS configuration in application.properties
# Should include: CORS_ORIGIN=http://localhost:4200

# Check Spring Boot is running on 8080
curl -v http://localhost:8080/actuator/health

# Check Angular environment points to correct URL
grep apiBaseUrl src/environments/environment.ts
```

### Q: Port already in use?

```bash
# Kill process using port (macOS/Linux)
lsof -i :8080
kill -9 <PID>

# Or change port in application.properties
# server.port=8081
```

---

## Summary: Architecture Evolution

| Phase | Backend | Frontend | Infrastructure | Status |
|-------|---------|----------|-----------------|--------|
| **Phase 0** | Setup | Setup | Setup | ✅ Complete |
| **Phase 1** | Spring Boot | Angular 3-Zone | Docker Compose | ✅ Running |
| **Phase 2** | + Inngest Jobs | + Batch Workflow | Single stack | 🔄 Building |
| **Phase 3** | + Cloud Secrets | + CDN | Kubernetes + RDS | 📋 Planned |

This is your execution roadmap. Follow it, and you'll have production-ready SaaS architecture.

---

## Next Steps

1. **Complete Batch-01** (Auth) end-to-end
2. **Build Batch-02** (Login page) using same pattern
3. **Add Batch-03** (Dashboard overview)
4. Repeat until all core features exist
5. When ready: Move to Kubernetes in Phase 3

Good luck. Build fast, think long-term.
