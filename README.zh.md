# 购物后台管理面板

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/Livewire-3-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3" />
  <img src="https://img.shields.io/badge/Docker-Sail-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Sail" />
  <img src="https://img.shields.io/badge/API-Sanctum-v1-0A7EA4?style=for-the-badge" alt="API Sanctum" />
</p>

<p align="center">
  面向电商目录的 <strong>管理后台 + 移动端 API</strong>。<br/>
  可与
  <a href="https://github.com/razaghimahdi/Shopping-By-KMP">Shopping-By-KMP</a>
  跨平台客户端（Android / iOS / Desktop）配合使用。
</p>

<p align="center">
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.zh.md">中文</a> ·
  <a href="./README.fr.md">Français</a>
</p>

---

## 目录

- [项目简介](#项目简介)
- [架构](#架构)
- [技术栈](#技术栈)
- [功能一览](#功能一览)
- [使用 Docker 快速开始](#使用-docker-快速开始)
- [本地安装（无 Docker）](#本地安装无-docker)
- [常用 Sail 命令](#常用-sail-命令)
- [API 概览](#api-概览)
- [项目结构](#项目结构)
- [测试](#测试)
- [环境变量](#环境变量)
- [参与贡献](#参与贡献)
- [许可证](#许可证)

---

## 项目简介

本仓库提供：

1. **管理后台** — 基于 Livewire 的商品、订单、用户、横幅、评论与通知管理
2. **REST API（`/api/v1`）** — 使用 Sanctum Bearer 令牌供移动端调用
3. **Docker 优先流程** — Laravel Sail，内含 MySQL、Redis、Mailpit

适合演示、学习 Laravel + Livewire，或作为 Compose Multiplatform 商城的后端。

---

## 架构

```text
┌──────────────────────┐         ┌─────────────────────────────┐
│  管理端（浏览器）      │         │  移动端 / KMP 客户端         │
│  Livewire + Sneat    │         │  Sanctum Bearer Token       │
└──────────┬───────────┘         └──────────────┬──────────────┘
           │ web 路由                           │ /api/v1/*
           ▼                                    ▼
┌──────────────────────────────────────────────────────────────┐
│                     Laravel 11 应用                          │
│  Controllers · Livewire · CheckoutService · Models           │
└──────────────────────────────┬───────────────────────────────┘
                               │
               ┌───────────────┼───────────────┐
               ▼               ▼               ▼
            MySQL            Redis          Mailpit
```

---

## 技术栈

| 层级 | 工具 |
| --- | --- |
| 后端 | Laravel 11、PHP 8.3、Eloquent |
| 管理界面 | Livewire 3、Jetstream、Sneat（Bootstrap） |
| 认证 | Sanctum、Fortify / Jetstream Session |
| 权限 | Spatie Permission + staff 标记 |
| 前端构建 | Vite 6、Tailwind 3（访客 / 登录页） |
| 基础设施 | Sail（`compose.yaml`）、MySQL 8、Redis、Mailpit |
| 质量保障 | PHPUnit Feature 测试、Laravel Pint |

---

## 功能一览

| 功能 | 管理后台 | 移动 API |
| --- | :---: | :---: |
| 仪表盘与统计 | 有 | 首页信息流 |
| 用户 | 有 | 个人资料 |
| 地址 | — | 有 |
| 分类 | 有 | 首页 / 筛选 |
| 商品 + 图库 | 有 | 列表 / 详情 / 心愿单 / 点赞 |
| 购物车与结算 | — | 有 |
| 订单 | 有 | 列表 |
| 评论审核 | 有 | 列表 / 发表 |
| 横幅 | 有 | 首页 |
| 通知 | 有 | 列表 / 未读 |
| 搜索 / 筛选 | 列表搜索 | 有 |

---

## 使用 Docker 快速开始

**前置条件：** Docker Desktop（或 Docker Engine + Compose）

```bash
# 1) 克隆
git clone https://github.com/soheilkhaledabdi/shop-admin-panel.git
cd shop-admin-panel

# 2) 环境变量
cp .env.example .env

# 3) PHP 依赖
docker run --rm -v "$(pwd):/app" -w /app composer:2 \
  composer install --ignore-platform-reqs

# 4) 启动服务
./vendor/bin/sail up -d

# 5) 初始化应用
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

| 服务 | 地址 |
| --- | --- |
| 应用 | http://localhost |
| Vite（开发） | http://localhost:5173 |
| Mailpit 界面 | http://localhost:8025 |
| MySQL | `localhost:3306` |
| Redis | `localhost:6379` |

> 提示：可设置别名 — `alias sail='./vendor/bin/sail'`

---

## 本地安装（无 Docker）

**前置条件：** PHP 8.1+、Composer、Node 20+、MySQL

```bash
composer install
cp .env.example .env
php artisan key:generate

# 编辑 .env → 设置 DB_HOST=127.0.0.1 以及 MySQL 账号
php artisan migrate --seed

npm install && npm run build
php artisan serve
```

访问：http://127.0.0.1:8000

---

## 常用 Sail 命令

```bash
./vendor/bin/sail up -d              # 启动容器
./vendor/bin/sail down               # 停止容器
./vendor/bin/sail artisan migrate    # 执行迁移
./vendor/bin/sail artisan test       # 运行测试
./vendor/bin/sail npm run dev        # Vite HMR
./vendor/bin/sail npm run build      # 生产构建
./vendor/bin/sail shell              # 进入应用容器
./vendor/bin/sail artisan tinker     # REPL
```

---

## API 概览

基础路径：**`/api/v1`**

认证头：

```http
Authorization: Bearer {token}
```

### 公开接口

| 方法 | 端点 | 说明 |
| --- | --- | --- |
| `POST` | `/login` | 登录（有限流） |
| `POST` | `/register` | 注册（有限流） |

### 需认证接口

| 模块 | 端点 |
| --- | --- |
| 资料 | `GET/POST /profile`、`GET/POST /address` |
| 商品目录 | `GET /home`、`GET /product`、`GET /product/{id}`、`GET /search` |
| 社交 | `GET /product/{id}/like`、`GET/POST /comment` |
| 购物车 | `GET /basket`、`POST /basket/add`、`POST /basket/delete`、`POST /basket/buy` |
| 订单 | `GET /orders` |
| 通知 | `GET /notifications`、`GET /notifications/unread` |

Postman 集合：[`assets/Shoping.postman_collection.json`](assets/Shoping.postman_collection.json)

---

## 项目结构

```text
app/
  Http/Controllers/api/v1/   # 移动端 API
  Livewire/                  # 管理后台页面
  Services/CheckoutService.php
  Models/
compose.yaml                 # Sail：app + mysql + redis + mailpit
docker/                      # PHP 运行镜像
resources/views/livewire/    # 管理端 Blade 视图
routes/web.php               # 管理端路由
routes/api.php               # API v1 路由
tests/Feature/               # Feature 测试
```

---

## 测试

```bash
php artisan test
# 或
./vendor/bin/sail artisan test
```

当前覆盖：API 注册 / 登录、结算（库存与订单快照）、管理端访问控制。

---

## 环境变量

请从 [`.env.example`](.env.example) 复制。Sail 常用项：

| 变量 | 默认值（Sail） | 用途 |
| --- | --- | --- |
| `APP_URL` | `http://localhost` | 对外访问地址 |
| `DB_HOST` | `mysql` | Compose 内数据库主机 |
| `DB_DATABASE` | `shop` | 数据库名 |
| `DB_USERNAME` / `DB_PASSWORD` | `sail` / `password` | 数据库凭据 |
| `REDIS_HOST` | `redis` | 缓存 / 队列 |
| `MAIL_HOST` | `mailpit` | 本地邮件捕获 |
| `WWWUSER` / `WWWGROUP` | `1000` | 容器内文件属主 |

---

## 参与贡献

1. Fork 本仓库
2. 创建功能分支：`git checkout -b feature/my-change`
3. 提交清晰的 commit
4. 发起 Pull Request

欢迎提交缺陷报告与改进建议。

---

## 许可证

MIT — 可用于学习，也可作为你自己商城后端的起点。

---

<p align="center">
  用于学习与交付 ·
  <a href="./README.md">English</a> ·
  <a href="./README.fa.md">فارسی</a> ·
  <a href="./README.fr.md">Français</a>
</p>
