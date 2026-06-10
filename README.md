# 物业管理系统 Property Management System

> 一套完整的物业管理系统，支持多项目、多角色、权限精细控制、工单全流程管理

## 项目概览

```
property-management/
├── backend/          # 后端（PHP 8.2 + Hyperf 3.0 + MySQL + Redis + RabbitMQ）
└── frontend/         # 前端（Vue 3 + TypeScript + Element Plus + Vite）
```

## 功能特性

- 🏢 **项目管理**：支持管理 1000+ 物业项目，项目数据完全隔离
- 👥 **用户管理**：用户创建、角色分配、状态管理
- 🔐 **权限控制**：
  - 功能权限：基于角色 + 权限码（`workorder:view`, `workorder:grab` 等）
  - 数据权限：`all`（全部） / `project`（本项目） / `self`（仅自己）
- 📋 **工单模块**：
  - 工单创建（报事 / 报修）
  - 自动派单 + 抢单模式（**并发安全**）
  - 5 状态流转：待分派 → 已分派 → 处理中 → 已完成 → 已关闭
  - 完整操作日志（操作人、时间、状态变更）
  - 优先级管理（低 / 普通 / 高 / 紧急）
- 🚀 **高性能架构**：
  - DDD 分层架构，业务逻辑清晰
  - 工单抢单：Redis 分布式锁 + MySQL 乐观锁双重保护
  - 协程支持（Hyperf），高并发无忧
  - 数据权限自动注入，无业务侵入

## 技术栈

### 后端
| 技术 | 版本 | 用途 |
|------|------|------|
| PHP | 8.2+ | 语言 |
| Hyperf | 3.0+ | 协程框架 |
| MySQL | 8.0+ | 数据库 |
| Redis | 7.0+ | 缓存 + 分布式锁 + Token |
| RabbitMQ | 3.12+ | 异步消息（可选） |

### 前端
| 技术 | 版本 | 用途 |
|------|------|------|
| Vue | 3.3+ | 框架 |
| TypeScript | 5.3+ | 类型安全 |
| Element Plus | 2.4+ | UI 组件库 |
| Pinia | 2.1+ | 状态管理 |
| Vite | 5.0+ | 构建工具 |

## 快速开始

### 前置准备

```bash
# 需要的环境
PHP 8.2+
Composer 2.0+
MySQL 8.0+
Redis 7.0+
Node.js 18+
pnpm 或 npm
```

### 后端启动

```bash
cd backend

# 1. 安装依赖
composer install

# 2. 配置环境
cp .env.example .env
# 编辑 .env，填入数据库、Redis 连接信息

# 3. 运行数据库迁移
php bin/hyperf.php migrate

# 4. 启动服务（开发模式）
php bin/hyperf.php start

# 默认端口: 9501
# 访问: http://localhost:9501
```

### 前端启动

```bash
cd frontend

# 1. 安装依赖
pnpm install
# 或 npm install

# 2. 开发模式启动
pnpm dev
# 或 npm run dev

# 默认端口: 5173
# 访问: http://localhost:5173
```

### 测试账号（首次启动请手动创建）

```bash
# 在 MySQL 中执行（示例）
INSERT INTO users (username, password_hash, real_name, project_id, role_id, status, created_at, updated_at)
VALUES ('admin', '$2y$10$hashed_password_here', '系统管理员', 1, 1, 1, NOW(), NOW());

INSERT INTO roles (code, name, description, data_scope, created_at, updated_at)
VALUES ('admin', '系统管理员', '拥有全部权限', 'all', NOW(), NOW());
```

## 项目架构

### 后端架构（DDD 分层）

```
backend/
├── app/
│   ├── Common/                  # 通用模块
│   │   ├── Annotation/          # 注解（#[Permission]）
│   │   ├── Controller/          # 控制器基类
│   │   ├── Exception/           # 业务异常
│   │   ├── Middleware/          # 中间件（JWT / 权限）
│   │   ├── Traits/              # Trait（DataScopeTrait）
│   │   └── Event/               # 事件基类
│   ├── System/                  # 系统模块（用户/角色/权限）
│   │   ├── Domain/              # 领域层
│   │   ├── Application/         # 应用层
│   │   └── Interface/           # 接口层（Controller + Request）
│   ├── Project/                 # 项目模块
│   └── Workorder/               # 工单模块
│       ├── Domain/              # 领域层（核心业务逻辑在这）
│       │   ├── Model/           # Workorder, WorkorderLog
│       │   ├── Service/         # WorkorderDomainService（抢单/状态机核心）
│       │   ├── Event/           # 领域事件
│       │   └── Repository/      # Repository 接口
│       ├── Application/         # 应用层（事务编排）
│       └── Interface/           # 接口层
├── infrastructure/              # 基础设施层
│   ├── Persistence/Repository/  # Repository 实现（Eloquent）
│   ├── Cache/                   # Redis + 分布式锁
│   └── Auth/                    # JWT 认证
├── migrations/                  # 数据库迁移
└── config/                      # 配置文件
```

### 核心接口

| 方法 | 路径 | 说明 | 权限码 |
|------|------|------|--------|
| POST | `/api/auth/login` | 登录 | - |
| GET | `/api/workorder/list` | 工单列表 | workorder:view |
| POST | `/api/workorder/create` | 创建工单 | workorder:create |
| POST | `/api/workorder/grab` | 抢单 | workorder:grab |
| POST | `/api/workorder/start` | 开始处理 | workorder:process |
| POST | `/api/workorder/complete` | 完成 | workorder:process |
| POST | `/api/workorder/close` | 关闭 | workorder:close |
| GET | `/api/workorder/logs` | 操作日志 | workorder:view |

### 工单状态流转图

```
┌──────────┐   派单/抢单    ┌──────────┐   开始处理    ┌────────────┐
│ PENDING  │ ─────────────▶ │ ASSIGNED │ ───────────▶ │ PROCESSING │
│  待分派  │                │  已分派  │               │   处理中   │
└──────────┘                └────┬─────┘               └─────┬──────┘
    ▲                           │                           │
    │  取消分派                 │                           │
    └──────────────────────────┘                           │
                                                            │
                              完成                           │
┌──────────┐               ┌───────────┐                    │
│  CLOSED  │ ◀───────────  │ COMPLETED │ ◀──────────────────┘
│  已关闭  │   关闭/确认   │  已完成   │
└──────────┘               └───────────┘
```

## 权限系统详解

### 功能权限（角色 → 权限码）

```
角色 1 → [workorder:view, workorder:create, workorder:grab]
角色 2 → [workorder:view, workorder:assign, workorder:close]

注解示例:
#[Permission('workorder:grab')]
public function grab(int $id): JsonResponse { ... }
```

### 数据权限（按项目 / 按用户隔离）

```
data_scope = 'all'     → 可见所有项目所有工单
data_scope = 'project' → 仅可见本项目工单（自动注入 project_id 条件）
data_scope = 'self'    → 仅可见自己创建/处理的工单

实现机制:
- Model 使用 DataScopeTrait
- boot() 时注册全局查询 scope
- 从 Context 获取当前用户 data_scope
- 自动注入 WHERE 条件，无需业务代码处理
```

## 抢单并发控制（核心实现）

```
┌────────────────────────────────────────────────────────────┐
│  用户 A                         用户 B                        │
│    │                              │                           │
│    │ 1. 抢 Redis 锁                │                           │
│    │    key: workorder:grab:lock:{id}, TTL 5s                 │
│    │    ✅ 获取成功                 │                           │
│    │                              │ 1. 抢 Redis 锁            │
│    │                              │    ❌ 获取失败（被A持有）  │
│    │ 2. 查 DB 校验状态             │                           │
│    │    status=PENDING, assignee=NULL ✅                       │
│    │                              │                           │
│    │ 3. 乐观锁 UPDATE              │                           │
│    │    UPDATE workorders SET assignee_id=A, status='ASSIGNED',│
│    │           version=version+1                                 │
│    │    WHERE id=? AND version=N AND status='PENDING'           │
│    │    AND assignee_id IS NULL                                  │
│    │    ✅ affected_rows = 1（成功）                             │
│    │                              │（等待锁释放后重试也会失败   │
│    │                              │  因为 DB 状态已变更）       │
│    │ 4. 写入日志 + 发布事件         │                           │
│    │ 5. finally 释放锁             │                           │
└────────────────────────────────────────────────────────────┘
```

## 推送到 GitHub

```bash
# 进入项目根目录
cd /Users/donggua/trae/property-management

# 初始化 Git（如果还未初始化）
git init
git add .
git commit -m "feat: 初始化物业管理系统（后端 + 前端 + 权限系统 + 工单模块）"

# 添加远程仓库并推送
git remote add origin https://github.com/donggua0037/property-management.git
git branch -M main
git push -u origin main
```

或使用 SSH：
```bash
git remote set-url origin git@github.com:donggua0037/property-management.git
git push -u origin main
```

## 后续扩展方向

- 🏢 设施设备管理模块（台账、维护计划、巡检）
- 💰 收费管理模块（费用计算、账单、收款记录）
- 📊 数据报表与可视化
- 📱 移动端小程序 / App
- 🔔 实时通知（WebSocket / SSE）
- 📧 邮件 / 短信通知
- 🛡️ 审计日志与操作记录

## License

MIT
