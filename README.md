# Persian (فارسی)

## ربات تلگرام چندزبانه برای مدیریت کانال

### توضیحات پروژه
این پروژه یک ربات تلگرام پیشرفته است که برای مدیریت خودکار درخواست‌های عضویت در کانال‌های تلگرام طراحی شده است. این ربات قابلیت‌هایی مانند مدیریت کانال‌ها، سیستم بلاک کاربران، مدیریت ادمین‌ها، و ارسال پیام‌های گروهی را ارائه می‌دهد. همچنین از دانلود ویدیوها و موزیک‌های TikTok پشتیبانی می‌کند و با رابط کاربری چندزبانه (فارسی، انگلیسی، چینی، و روسی) طراحی شده است تا برای کاربران بین‌المللی قابل استفاده باشد.

### ویژگی‌ها
- **تأیید خودکار درخواست‌های عضویت**: ربات به‌طور خودکار درخواست‌های عضویت در کانال‌های تلگرام را تأیید می‌کند.
- **مدیریت کانال‌ها**: امکان افزودن، حذف، و مشاهده لیست کانال‌های متصل به ربات.
- **سیستم بلاک**: قابلیت بلاک و آزادسازی کاربران با استفاده از آیدی عددی.
- **مدیریت ادمین‌ها**: افزودن، حذف، و مدیریت لیست ادمین‌های ربات.
- **ارسال پیام گروهی**: امکان فوروارد پیام به تمام کاربران ربات.
- **پشتیبانی از TikTok**: دانلود ویدیو و موزیک از لینک‌های TikTok.
- **چندزبانه**: پشتیبانی از زبان‌های فارسی، انگلیسی، چینی، و روسی برای تعامل بهتر با کاربران.

### پیش‌نیازها
- سرور PHP با نسخه 7.4 یا بالاتر
- دسترسی به API تلگرام (نیاز به توکن ربات)
- دسترسی به API TikTok (برای دانلود ویدیو و موزیک)
- پوشه‌های `data` و `step` برای ذخیره‌سازی اطلاعات کاربران و تنظیمات

### نصب و راه‌اندازی
1. فایل `bot.php` را در سرور خود آپلود کنید.
2. توکن ربات تلگرام خود را در متغیر `API_KEY` قرار دهید.
3. آیدی عددی ادمین اصلی را در متغیر `administrator` تنظیم کنید.
4. آیدی کانال و ادمین را در متغیرهای `channel_id` و `admin_id` وارد کنید.
5. فایل را در سرور اجرا کنید و ربات را از طریق تلگرام راه‌اندازی کنید.

### توسعه‌دهنده
توسعه‌یافته توسط حمید یارعلی  
- GitHub: [HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)  
- Instagram: [hamidyaraliofficial](https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==)  
- Telegram: [@Hamid_Yarali](https://t.me/Hamid_Yarali)

---

# English

## Multilingual Telegram Bot for Channel Management

### Project Overview
This project is an advanced Telegram bot designed to automate the management of channel join requests. The bot provides features such as channel management, user blocking system, admin management, and group message forwarding. It also supports downloading videos and music from TikTok and is built with a multilingual interface (Persian, English, Chinese, and Russian) to cater to international users.

### Features
- **Automated Join Request Approval**: Automatically approves join requests for Telegram channels.
- **Channel Management**: Add, remove, and view the list of connected channels.
- **Block System**: Block and unblock users using their numeric IDs.
- **Admin Management**: Add, remove, and manage the list of bot admins.
- **Group Messaging**: Forward messages to all bot users.
- **TikTok Support**: Download videos and music from TikTok links.
- **Multilingual**: Supports Persian, English, Chinese, and Russian for enhanced user interaction.

### Requirements
- PHP server with version 7.4 or higher
- Telegram API access (requires bot token)
- TikTok API access (for downloading videos and music)
- `data` and `step` directories for storing user data and settings

### Installation and Setup
1. Upload the `bot.php` file to your server.
2. Set your Telegram bot token in the `API_KEY` variable.
3. Configure the main admin’s numeric ID in the `administrator` variable.
4. Set the channel and admin IDs in the `channel_id` and `admin_id` variables.
5. Run the file on your server and set up the bot via Telegram.

### Developer
Developed by Hamid Yarali  
- GitHub: [HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)  
- Instagram: [hamidyaraliofficial](https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==)  
- Telegram: [@Hamid_Yarali](https://t.me/Hamid_Yarali)

---

# Chinese (中文)

## 用于频道管理的多语言Telegram机器人

### 项目概述
这是一个高级Telegram机器人，旨在自动管理频道加入请求。该机器人提供频道管理、用户屏蔽系统、管理员管理和群发消息等功能。它还支持从TikTok下载视频和音乐，并采用多语言界面（波斯语、英语、中文和俄语）设计，以满足国际用户的需求。

### 功能
- **自动批准加入请求**：自动批准Telegram频道的加入请求。
- **频道管理**：添加、删除和查看连接的频道列表。
- **屏蔽系统**：使用用户的数字ID进行屏蔽和解除屏蔽。
- **管理员管理**：添加、删除和管理机器人管理员列表。
- **群发消息**：将消息转发给所有机器人用户。
- **TikTok支持**：从TikTok链接下载视频和音乐。
- **多语言**：支持波斯语、英语、中文和俄语，以增强用户交互体验。

### 要求
- PHP服务器，版本7.4或更高
- Telegram API访问权限（需要机器人令牌）
- TikTok API访问权限（用于下载视频和音乐）
- 用于存储用户数据和设置的`data`和`step`目录

### 安装和设置
1. 将`bot.php`文件上传到您的服务器。
2. 在`API_KEY`变量中设置您的Telegram机器人令牌。
3. 在`administrator`变量中配置主管理员的数字ID。
4. 在`channel_id`和`admin_id`变量中设置频道和管理员ID。
5. 在服务器上运行文件，并通过Telegram设置机器人。

### 开发者
由哈米德·亚拉利开发  
- GitHub: [HamidYaraliOfficial](https://github.com/HamidYaraliOfficial)  
- Instagram: [hamidyaraliofficial](https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==)  
- Telegram: [@Hamid_Yarali](https://t.me/Hamid_Yarali)