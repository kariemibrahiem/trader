<p align="center"></p>

<p align="center">
   <a href="https://themeselection.com/item/sneat-free-bootstrap-html-laravel-admin-template/" target="_blank">
      <img src="https://user-images.githubusercontent.com/749684/150333149-805037bc-8874-4a1f-876a-61a9683f8ef5.png" alt="sneat-logo" width="30px" height="auto">
   </a>
</p>

<h1 align="center">
   <a href="https://themeselection.com/item/sneat-free-bootstrap-html-laravel-admin-template/" target="_blank" align="center">
      Kariem - Dashboard
   </a>
</h1>
# 💹 Trader Project

A **Trading & Investment Platform** built with **Laravel**, featuring a comprehensive **Admin Dashboard**, and separate frontends for **Traders**, **Investors**, and **Agents**.  
Includes **real-time wallet updates**, **multi-currency management**, **Paymob integration**, and a **smart profit distribution system** for automated revenue sharing.

---
## ⚙️ Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/kariemibrahiem/elmulm.git
cd trader


---

## ⚙️ Installation & Setup

### Step 1: Create required cache directories
```bash
mkdir -p storage/framework/{sessions,cache,views}

### Step 2: install dependances
  cause of we sue yajra datatable we must use this command it fully safe 
  composer install --ignore-platform-reqs

### Step 3: configer database and project key 
      cp .env.example .env
      php artisan key:generate
      php artisan migrate --seed
      php artisan storage:link

### latest run project
    php artisan serve



---
# 💹 Trader Project

A **Crypto Trading Automation System** built with **Laravel**, providing a complete automated trading experience for cryptocurrency users.  
The system securely connects to **Binance accounts**, executes trades automatically through smart bots, and keeps users updated in real time.

---

## 🚀 Key Features

- 🔑 **Binance API Integration**
  - Traders securely add their **Binance API Key** and **Secret Key** from the frontend dashboard.
  - The system connects directly to their Binance account via the **official Binance API**.
  - All API credentials are **encrypted** for maximum security.

- 🤖 **Automated Trading Bots**
  - Users can **create, configure, and manage bots** from their personal dashboard.
  - Each bot executes trades **automatically** based on the **strategy** chosen by the user.
  - Bots handle all trade operations including:
    - Opening and closing orders  
    - Tracking profit/loss  
    - Applying stop-loss and take-profit limits  
    - Adjusting behavior dynamically based on market data

- 📈 **Strategy-Based Order Execution**
  - Bots follow **customizable trading strategies** such as:
    - Grid Trading  
    - DCA (Dollar-Cost Averaging)  
    - Custom Algorithms defined by admin or user
  - Each strategy determines **order timing**, **trade size**, and **profit targets**.

- 🧩 **Webhook & External API Integration**
  - The system exposes secure **external APIs** and **webhooks** for:
    - Real-time order notifications  
    - External system triggers (e.g., start/stop bot, modify strategy)  
    - Trade analytics and synchronization  
  - Binance webhooks are handled through **HMAC SHA256 verification** for secure communication.

- ⏰ **Telegram Notifications**
  - Each user connects their **Telegram account** to receive updates via a Telegram Bot.
  - The system sends:
    - **Hourly performance reports**
    - **Instant alerts** for executed trades and errors
    - **Bot status updates** (running, paused, stopped)
  - Admins can also broadcast system-wide updates through Telegram.

- 🧠 **Smart Monitoring & Analytics**
  - Real-time trade tracking with **live Binance WebSocket data**.
  - Dashboard charts and tables for:
    - Trade history  
    - Profit summaries  
    - Market movement visualization  
  - Each bot’s performance is automatically analyzed hourly and daily.

- 🔒 **Secure Account Management**
  - Binance keys are **AES-256 encrypted** and stored safely.
  - Webhook requests are validated using **signature verification**.
  - All communication between services uses **HTTPS and SSL certificates**.
  - Two-Factor Authentication (2FA) for user accounts.

- 🧰 **Admin Control Panel**
  - Manage all registered traders, their bots, and API connections.
  - Monitor overall trading activity and system performance.
  - Configure trading strategies and update algorithmic parameters globally.
  - View Telegram logs and webhook statistics.

- ⚙️ **Automation & Background Jobs**
  - Bots run as **queued jobs** under Laravel’s queue system.
  - **Supervisor** or **Redis** ensures background tasks stay alive.
  - Regular jobs perform:
    - Order monitoring  
    - Profit recalculations  
    - Telegram message dispatch  
    - Webhook event handling

- 🌐 **External Access Layer**
  - Third-party platforms can interact through **secure REST APIs**.
  - Developers can:
    - Integrate custom dashboards  
    - Fetch user trading data  
    - Connect external monitoring tools
  - Each API endpoint uses **token-based authentication**.

---

💡 **In summary**, the Trader Project empowers users to:
- Connect Binance accounts safely  
- Launch automated bots tailored to specific strategies  
- Monitor performance in real-time  
- Receive hourly Telegram reports  
- And control all trading activity through a modern, secure Laravel-powered dashboard.

---


