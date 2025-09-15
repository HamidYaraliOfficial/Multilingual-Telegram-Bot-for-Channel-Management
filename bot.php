<?php

ob_start();
error_reporting(0);
date_default_timezone_set("Asia/Tehran");
define('API_KEY','TOKEN_BOT'); // توکن ربات خود را اینجا قرار دهید
$time = date('H:i');
$date1 = date('d.m.Y');

function bot($method, $steps = []){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $steps);
    $res = curl_exec($ch);
    if(curl_error($ch)){
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$cid = $message->chat->id;
$callcid = $update->callback_query->message->chat->id;
$cmid = $update->callback_query->message->message_id; 
$uid = $message->from->id;
$name = $message->chat->first_name;
$text = $message->text;  
$tx = $message->text;  
$uid = $message->from->id;
$fname = $update->message->from->first_name;
$fname2 = $update->message->from->last_name;
$username = $update->message->from->username;
$name = "<a href='tg://user?id=$uid'> $fname $fname2 </a>";
$channel_id = "xxxxxx"; //آیدی کانال بدون @
$bot = bot('getme', ['BotName'])->result->username; 
$text = $message->text;
$back = "◀️ بازگشت";
$back_en = "◀️ Back";
$back_zh = "◀️ 返回";
$back_ru = "◀️ Назад";
$step = file_get_contents("step/$cid/$cid.txt");
$blocks = file_get_contents("data/blocks.txt");
$holat = file_get_contents("data/bot.txt");
$kanal = file_get_contents("data/kanal.txt");
$channel = file_get_contents("data/channel.txt");
$amar = file_get_contents("data/amar.txt");
$admins = file_get_contents("data/admins.txt");
$administrator = "ADMIN_ID"; // آیدی عددی ادمین اصلی را اینجا قرار دهید
$admin = array($administrator, $admins);
$admin_id = "xxxxxxx"; //آیدی ادمین بدون @
mkdir("data");
mkdir("step");
mkdir("step/$cid");

$home = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "📡 کانال ربات های مفید"], ['text' => "📡 Useful Bots Channel"], ['text' => "📡 Полезные боты"], ['text' => "📡 有用的机器人频道"]],
        [['text' => "💬 تماس"], ['text' => "💬 Contact"], ['text' => "💬 Контакт"], ['text' => "💬 联系"]],
        [['text' => "🤖 درباره ربات"], ['text' => "🤖 About Bot"], ['text' => "🤖 О боте"], ['text' => "🤖 关于机器人"]],
    ]
]);

$panel = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "📝 سیستم پیام"], ['text' => "📝 Message System"], ['text' => "📝 Система сообщений"], ['text' => "📝 消息系统"]],
        [['text' => "📊 آمار"], ['text' => "📊 Statistics"], ['text' => "📊 Статистика"], ['text' => "📊 统计"]],
        [['text' => "📢 مدیریت کانال ها"], ['text' => "📢 Channel Management"], ['text' => "📢 Управление каналами"], ['text' => "📢 频道管理"]],
        [['text' => "🔐 سیستم بلاک"], ['text' => "🔐 Block System"], ['text' => "🔐 Система блокировок"], ['text' => "🔐 屏蔽系统"]],
        [['text' => "⚙ تنظیمات ربات"], ['text' => "⚙ Bot Settings"], ['text' => "⚙ Настройки бота"], ['text' => "⚙ 机器人设置"]],
        [['text' => "⭐️ مدیریت ادمین ها"], ['text' => "⭐️ Admin Management"], ['text' => "⭐️ Управление администраторами"], ['text' => "⭐️ 管理员管理"]],
        [['text' => "$back"], ['text' => "$back_en"], ['text' => "$back_ru"], ['text' => "$back_zh"]],
    ]
]);

$message_manager = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "💬فوروارد پیام"], ['text' => "💬 Forward Message"], ['text' => "💬 Переслать сообщение"], ['text' => "💬 转发消息"]],
        [['text' => "👨🏻‍💻 پنل مدیریت"], ['text' => "👨🏻‍💻 Admin Panel"], ['text' => "👨🏻‍💻 Панель управления"], ['text' => "👨🏻‍💻 管理面板"]],
    ]
]);

$channel_manager = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "📢 افزودن کانال"], ['text' => "📢 Add Channel"], ['text' => "📢 Добавить канал"], ['text' => "📢 添加频道"]],
        [['text' => "📢 حذف کانال"], ['text' => "📢 Remove Channel"], ['text' => "📢 Удалить канал"], ['text' => "📢 删除频道"]],
        [['text' => "📋 لیست کانال ها"], ['text' => "📋 Channel List"], ['text' => "📋 Список каналов"], ['text' => "📋 频道列表"]],
        [['text' => "📋 پاک کردن لیست کانال ها"], ['text' => "📋 Clear Channel List"], ['text' => "📋 Очистить список каналов"], ['text' => "📋 清空频道列表"]],
        [['text' => "👨🏻‍💻 پنل مدیریت"], ['text' => "👨🏻‍💻 Admin Panel"], ['text' => "👨🏻‍💻 Панель управления"], ['text' => "👨🏻‍💻 管理面板"]],
    ]
]);

$blok_manager = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "✅ آزادسازی از بلاک"], ['text' => "✅ Unblock"], ['text' => "✅ Разблокировать"], ['text' => "✅ 解除屏蔽"]],
        [['text' => "❌ بلاک کردن"], ['text' => "❌ Block"], ['text' => "❌ Заблокировать"], ['text' => "❌ 屏蔽"]],
        [['text' => "📋 لیست بلاک شده ها"], ['text' => "📋 Blocked List"], ['text' => "📋 Список заблокированных"], ['text' => "📋 屏蔽列表"]],
        [['text' => "📋 پاک کردن لیست بلاک شده ها"], ['text' => "📋 Clear Blocked List"], ['text' => "📋 Очистить список заблокированных"], ['text' => "📋 清空屏蔽列表"]],
        [['text' => "👨🏻‍💻 پنل مدیریت"], ['text' => "👨🏻‍💻 Admin Panel"], ['text' => "👨🏻‍💻 Панель управления"], ['text' => "👨🏻‍💻 管理面板"]],
    ]
]);

$manage_bot = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "✅ روشن کردن ربات"], ['text' => "✅ Turn On Bot"], ['text' => "✅ Включить бота"], ['text' => "✅ 开启机器人"]],
        [['text' => "❌ خاموش کردن ربات"], ['text' => "❌ Turn Off Bot"], ['text' => "❌ Выключить бота"], ['text' => "❌ 关闭机器人"]],
        [['text' => "👨🏻‍💻 پنل مدیریت"], ['text' => "👨🏻‍💻 Admin Panel"], ['text' => "👨🏻‍💻 Панель управления"], ['text' => "👨🏻‍💻 管理面板"]],
    ]
]);

$admins_manager = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "➕ افزودن ادمین"], ['text' => "➕ Add Admin"], ['text' => "➕ Добавить администратора"], ['text' => "➕ 添加管理员"]],
        [['text' => "🛑 حذف ادمین"], ['text' => "🛑 Remove Admin"], ['text' => "🛑 Удалить администратора"], ['text' => "🛑 删除管理员"]],
        [['text' => "📋 لیست ادمین ها"], ['text' => "📋 Admin List"], ['text' => "📋 Список администраторов"], ['text' => "📋 管理员列表"]],
        [['text' => "📋 پاک کردن لیست ادمین ها"], ['text' => "📋 Clear Admin List"], ['text' => "📋 Очистить список администраторов"], ['text' => "📋 清空管理员列表"]],
        [['text' => "👨🏻‍💻 پنل مدیریت"], ['text' => "👨🏻‍💻 Admin Panel"], ['text' => "👨🏻‍💻 Панель управления"], ['text' => "👨🏻‍💻 管理面板"]],
    ]
]);

$ortga = json_encode([
    'resize_keyboard' => true,
    'keyboard' => [
        [['text' => "$back"], ['text' => "$back_en"], ['text' => "$back_ru"], ['text' => "$back_zh"]],
    ]
]);

if(isset($message)){
    $get = file_get_contents("data/amar.txt");
    if(mb_stripos($get, $uid) == false){
        file_put_contents("data/amar.txt", "$get\n$uid");
    }
}

if(in_array($cid, $admin)){}
elseif(mb_stripos($blocks, $uid) !== false){
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>⚠️ با عرض پوزش <a href='tg://user?id=$cid'>$name</a>

📛 شما از ربات بلاک شده اید!
📛 You have been blocked from the bot!
📛 Вы заблокированы ботом!
📛 你已被机器人屏蔽！

👨🏻‍💻 برای آزادسازی با ادمین ربات تماس بگیرید!
👨🏻‍💻 Contact the admin to unblock!
👨🏻‍💻 Свяжитесь с администратором для разблокировки!
👨🏻‍💻 请联系管理员以解除屏蔽！</b>",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "👨🏻‍💻 ادمین | Admin | Админ | 管理员", 'url' => "tg://user?id=$administrator"]],
            ]
        ])
    ]);
    return false;
}

if(in_array($cid, $admin)){}
elseif($holat == "off"){
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "<b>🛠 در حال انجام تعمیرات!
🛠 Under maintenance!
🛠 На обслуживании!
🛠 正在维护！

▪ ادمین ربات در حال انجام برخی تعمیرات است.
▪ The bot admin is performing some maintenance.
▪ Администратор бота проводит техническое обслуживание.
▪ 机器人管理员正在进行维护。

▪ به همین دلیل منو برای کاربران غیرفعال شده است.
▪ For this reason, the menu is disabled for users.
▪ По этой причине меню отключено для пользователей.
▪ 因此，菜单对用户禁用。

▪ پس از اتمام کار همه عملکردها بازگردانده می شود.
▪ All functions will be restored after completion.
▪ Все функции будут восстановлены после завершения.
▪ 完成后所有功能将恢复。

🔰 اگر شما ادمین این ربات هستید، می توانید این حالت را غیرفعال کنید!
🔰 If you are the bot admin, you can disable this mode!
🔰 Если вы администратор бота, вы можете отключить этот режим!
🔰 如果你是机器人管理员，你可以禁用此模式！

👉👨🏻‍💻 پنل مدیریت | ⚙ تنظیمات ربات.
👉👨🏻‍💻 Admin Panel | ⚙ Bot Settings.
👉👨🏻‍💻 Панель управления | ⚙ Настройки бота.
👉👨🏻‍💻 管理面板 | ⚙ 机器人设置。

📝 برای سایرین:
📝 For others:
📝 Для других:
📝 对于其他人：

ℹ️ لطفاً بعداً مراجعه کنید و برای بررسی وضعیت ربات /start را بزنید!
ℹ️ Please try again later and press /start to check the bot status!
ℹ️ Пожалуйста, попробуйте позже и нажмите /start, чтобы проверить статус бота!
ℹ️ 请稍后再试，并按 /start 检查机器人状态！</b>",
        'parse_mode' => 'html',
        'reply_markup' => json_encode(['remove_keyboard' => true])
    ]);
    return false;
}

if(isset($message) and ($channel == "true")){
    $ids = explode("\n", $kanal);
    $soni = substr_count($kanal, "@");

    foreach($ids as $id){
        $keyboards = [];
        $k = [];
        for ($for = 1; $for <= $soni; $for++) {
            $kanall = str_replace("@", "", $ids[$for]);
            $keyboards[] = ["text" => "$for- کانال | Channel | Канал | 频道", "url" => "https://t.me/$kanall"];
        }

        $keyboard2 = array_chunk($keyboards, 1);
        $keyboard = json_encode(['inline_keyboard' => $keyboard2]);
    }

    $get = bot('getChatMember', [
        'chat_id' => $id,
        'user_id' => $uid,
    ])->result->status;

    if(in_array($cid, $admin)){}
    elseif($get == "member" or $get == "administrator" or $get == "creator"){
    } else {
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>❌ با عرض پوزش <a href='tg://user?id=$cid'>$name</a> شما در کانال های ما عضو نیستید!
❌ Sorry, <a href='tg://user?id=$cid'>$name</a> you are not a member of our channels!
❌ Извините, <a href='tg://user?id=$cid'>$name</a>, вы не являетесь участником наших каналов!
❌ 抱歉，<a href='tg://user?id=$cid'>$name</a> 你没有加入我们的频道！

🔰 پس از عضویت مجدداً /start را بزنید!
🔰 Please join and press /start again!
🔰 Пожалуйста, присоединитесь и снова нажмите /start!
🔰 请加入后再次按 /start！</b>",
            'parse_mode' => 'html',
            'reply_markup' => $keyboard,
        ]); 
        return false;
    }
}

if($text == "/start" or $text == $back or $text == $back_en or $text == $back_ru or $text == $back_zh){
    unlink("step/$cid/$cid.txt");
    unlink("step/$cid/@$bot.mp3");
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>🐊 سلام
من را به عنوان ادمین به کانال خود اضافه کنید تا درخواست‌های عضویت کاربران را به صورت خودکار تأیید کنم!

🐊 Hello
Add me as an admin to your channel, and I will automatically approve users' join requests!

🐊 Привет
Добавьте меня в качестве администратора в ваш канал, и я буду автоматически подтверждать запросы на вступление!

🐊 你好
将我添加为你的频道管理员，我将自动批准用户的加入请求！

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
        'parse_mode' => 'html',
        'reply_markup' => $home,
    ]);
}

if($text == "/save"){
    file_put_contents("step/$cid/$cid.txt", "video");
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>📹 لینک ویدیو یا موزیک TikTok را ارسال کنید! ✅
📹 Send the TikTok video or music link! ✅
📹 Отправьте ссылку на видео или музыку TikTok! ✅
📹 发送TikTok视频或音乐链接！✅</b>",
        'parse_mode' => 'html',
        'reply_markup' => $ortga
    ]);
}

$api = 'https://www.tikwm.com/api/';
$vidurl = $text;
$tikUrl = $vidurl;
$postData = [
    'url' => $tikUrl,
    'hd' => 0 
];

function curl_request($url, $postData = []){
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($curl, CURLOPT_TIMEOUT, 10);
    curl_setopt($curl, CURLOPT_ACCEPTTIMEOUT_MS, 10000);
    curl_setopt($curl, CURLOPT_ENCODING, 'gzip');

    $response = curl_exec($curl);
    return $response;
}

if($text != "/start" and $text != $back and $text != $back_en and $text != $back_ru and $text != $back_zh and $step == "video"){
    $music = file_get_contents("$music");
    file_put_contents("step/$cid/@$bot.mp3", "$music");
    $music = file_get_contents("step/$cid/@$bot.mp3");
    
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>⏳ در حال دانلود...
🛠 لطفاً کمی صبر کنید!
⏳ Downloading...
🛠 Please wait a moment!
⏳ Загрузка...
🛠 Пожалуйста, подождите немного!
⏳ 正在下载...
🛠 请稍等片刻！</b>",
        'parse_mode' => 'html',
    ]);
    
    bot('deleteMessage', [
        'chat_id' => $cid,
        'message_id' => $mid + 1,
    ]);
    
    bot('sendVideo', [
        'chat_id' => $cid,
        'video' => $video,
        'caption' => "<b>♥️ لایک‌ها: $likes
✍️ کامنت‌ها: $comments
👁‍🗨 بازدیدها: $views
🔰 اشتراک‌گذاری: $posts
🌐 دانلودها: $downloads

♥️ Likes: $likes
✍️ Comments: $comments
👁‍🗨 Views: $views
🔰 Shares: $posts
🌐 Downloads: $downloads

♥️ Лайки: $likes
✍️ Комментарии: $comments
👁‍🗨 Просмотры: $views
🔰 Репосты: $posts
🌐 Загрузки: $downloads

♥️ 点赞: $likes
✍️ 评论: $comments
👁‍🗨 浏览量: $views
🔰 分享: $posts
🌐 下载量: $downloads</b>",
        'parse_mode' => 'html',
        'reply_markup' => $home
    ]);
    
    bot('sendAudio', [
        'chat_id' => $cid,
        'audio' => new CURLFile("step/$cid/@$bot.mp3"),
        'parse_mode' => 'html',
        'reply_markup' => $home
    ]);
    
    unlink("step/$cid/$cid.txt");
    unlink("step/$cid/@$bot.mp3");
}

if($text == "📊 آمار" or $text == "📊 Statistics" or $text == "📊 Статистика" or $text == "📊 统计"){
    $get = substr_count($amar, "\n");
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>👥 کاربران ربات: $get نفر
⏰ زمان: $time | 📆 تاریخ: $date1

👥 Bot users: $get people
⏰ Time: $time | 📆 Date: $date1

👥 Пользователи бота: $get человек
⏰ Время: $time | 📆 Дата: $date1

👥 机器人用户: $get 人
⏰ 时间: $time | 📆 日期: $date1</b>",
        'parse_mode' => 'html',
        'reply_markup' => $ortga,
    ]);
}

if($text == "💬 تماس" or $text == "💬 Contact" or $text == "💬 Контакт" or $text == "💬 联系"){
    bot('SendMessage', [
        'chat_id' => $cid,
        'text' => "<b>📋 برای سوالات، پیشنهادات یا سایر درخواست‌ها با ادمین تماس بگیرید
📋 Contact the admin for questions, suggestions, or other requests
📋 Свяжитесь с администратором для вопросов, предложений или других запросов
📋 有关问题、建议或其他请求，请联系管理员</b>",
        'parse_mode' => "html", 
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "👨🏻‍💻 ادمین | Admin | Админ | 管理员", "url" => "tg://user?id=$administrator"]],
            ]
        ])
    ]);
}

if($text == "🤖 درباره ربات" or $text == "🤖 About Bot" or $text == "🤖 О боте" or $text == "🤖 关于机器人"){
    bot('SendMessage', [
        'chat_id' => $cid,
        'text' => "<b>ℹ️ @$bot !

✅ امکانات:
👉🏻 درخواست‌های عضویت در کانال شما را به صورت خودکار تأیید می‌کنم
💫 ربات‌های مفید را در اینجا دنبال کنید: @$channel_id

✅ Features:
👉🏻 I automatically approve join requests for your channel
💫 Follow useful bots here: @$channel_id

✅ Возможности:
👉🏻 Я автоматически подтверждаю запросы на вступление в ваш канал
💫 Следите за полезными ботами здесь: @$channel_id

✅ 功能:
👉🏻 我会自动批准您频道的加入请求
💫 在这里关注有用的机器人: @$channel_id

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
        'parse_mode' => 'html', 
        'reply_markup' => $home,
    ]);
}

if($text == "📡 کانال ربات های مفید" or $text == "📡 Useful Bots Channel" or $text == "📡 Полезные боты" or $text == "📡 有用的机器人频道"){
    bot('SendMessage', [
        'chat_id' => $cid,
        'text' => "<b>ℹ️ @$bot 

✨ ارتباط با ادمین: @$admin_id
💫 ربات‌های مفید را در اینجا دنبال کنید: @$channel_id

✨ Contact admin: @$admin_id
💫 Follow useful bots here: @$channel_id

✨ Связь с администратором: @$admin_id
💫 Следите за полезными ботами здесь: @$channel_id

✨ 联系管理员: @$admin_id
💫 在这里关注有用的机器人: @$channel_id

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "👨🏻‍💻 ادمین | Admin | Админ | 管理员", "url" => "tg://user?id=$administrator"]],
            ]
        ])
    ]);
}

$joinchatid = $update->chat_join_request->chat->id;
$chatjoinname = $update->chat_join_request->chat->title;
$chatjoinuser = $update->chat_join_request->chat->username;
$chatjoinlink = $update->chat_join_request->chat->invite_link;
$qb = $update->chat_join_request->from->id;
$fname = $update->chat_join_request->from->first_name;
$ty = $update->chat_join_request->chat->type;

if($ty == "channel" ){
    bot("approveChatJoinRequest", [
        "chat_id" => $joinchatid,
        "user_id" => $qb,
    ]);
    
    bot('sendmessage', [
        'chat_id' => $qb,
        'text' => "<b>👋 سلام <b>$fname</b>
درخواست شما برای پیوستن به کانال <b>$chatjoinname</b> تأیید شد 🤭 
<b>@$bot_id</b> - درخواست‌ها را به صورت خودکار تأیید می‌کند

👋 Hello <b>$fname</b>
Your request to join the channel <b>$chatjoinname</b> has been approved 🤭 
<b>@$bot_id</b> - Automatically approves requests

👋 Привет, <b>$fname</b>
Ваш запрос на вступление в канал <b>$chatjoinname</b> был одобрен 🤭 
<b>@$bot_id</b> - Автоматически подтверждает запросы

👋 你好，<b>$fname</b>
您加入频道 <b>$chatjoinname</b> 的请求已被批准 🤭 
<b>@$bot_id</b> - 自动批准请求

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
        'parse_mode' => 'html',
        "reply_markup" => json_encode([
            "inline_keyboard" => [
                [["text" => "➕ربات‌های مفید | Useful Bots | Полезные боты | 有用的机器人", "url" => "https://t.me/$channel_id"]],
            ]
        ]),
    ]);
}

if($text == "/panel"){
    if(in_array($cid, $admin)){
        unlink("step/$cid/$cid.txt");
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>👨🏻‍💻 به پنل مدیریت خوش آمدید!
📋 یکی از بخش‌های زیر را انتخاب کنید!

👨🏻‍💻 Welcome to the admin panel!
📋 Choose one of the sections below!

👨🏻‍💻 Добро пожаловать в панель управления!
📋 Выберите один из разделов ниже!

👨🏻‍💻 欢迎进入管理面板！
📋 请选择下面的一个部分！</b>",
            'parse_mode' => 'html',
            'reply_markup' => $panel,
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>👨🏻‍💻 فقط ادمین ربات می‌تواند از این بخش استفاده کند!
👨🏻‍💻 Only the bot admin can use this section!
👨🏻‍💻 Только администратор бота может использовать этот раздел!
👨🏻‍💻 只有机器人管理员可以使用此部分！</b>",
            'parse_mode' => 'html',
            'reply_markup' => $home,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "📝 سیستم پیام" or $text == "📝 Message System" or $text == "📝 Система сообщений" or $text == "📝 消息系统"){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📝 شما در بخش سیستم پیام هستید!
📋 یکی از گزینه‌های زیر را انتخاب کنید:

📝 You are in the message system section!
📋 Choose one of the options below:

📝 Вы находитесь в разделе системы сообщений!
📋 Выберите один из вариантов ниже:

📝 你在消息系统部分！
📋 请选择下面的一个选项：</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$message_manager,
        ]);
    }
}

if($text == "💬فوروارد پیام" or $text == "💬 Forward Message" or $text == "💬 Переслать сообщение" or $text == "💬 转发消息"){
    file_put_contents("step/$cid/$cid.txt","forward");
    bot('sendMessage',[
        'chat_id'=>$cid,
        'text'=>"<b>👥 لطفا پیامی که می‌خواهید برای همه کاربران فوروارد شود را ارسال کنید!
👥 Please send the message you want to forward to all users!
👥 Пожалуйста, отправьте сообщение, которое вы хотите переслать всем пользователям!
👥 请发送您想转发给所有用户的消息！</b>",
        'parse_mode'=>'html',
        'reply_markup'=>$ortga,
        'disable_web_page_preview'=>true,
    ]);
}

if($step == "forward" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
    unlink("step/$cid/$cid.txt");
    $explode = explode("\n",$amar);
    foreach($explode as $id){
        $forward = bot('forwardMessage',[
            'chat_id' =>$id, 
            'from_chat_id' =>$cid, 
            'message_id' =>$mid, 
        ]);
    }
}

if($forward){
    bot('sendMessage',[
        'chat_id'=>$cid,
        'text'=>"<b>👥 پیام فورواردی شما با موفقیت برای همه کاربران ارسال شد! ✅
👥 Your forwarded message was successfully sent to all users! ✅
👥 Ваше пересланное сообщение успешно отправлено всем пользователям! ✅
👥 您的转发消息已成功发送给所有用户！✅</b>",
        'parse_mode'=>'html',
        'reply_markup'=>$message_manager,
    ]);
}

if(in_array($cid,$admin)){
    if($text == "📢 مدیریت کانال ها" or $text == "📢 Channel Management" or $text == "📢 Управление каналами" or $text == "📢 频道管理"){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📢 شما در بخش مدیریت کانال‌ها هستید!
📋 یکی از گزینه‌های زیر را انتخاب کنید:

📢 You are in the channel management section!
📋 Choose one of the options below:

📢 Вы находитесь в разделе управления каналами!
📋 Выберите один из вариантов ниже:

📢 你在频道管理部分！
📋 请选择下面的一个选项：</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$channel_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "📢 افزودن کانال" or $text == "📢 Add Channel" or $text == "📢 Добавить канал" or $text == "📢 添加频道"){
        file_put_contents("step/$cid/$cid.txt","kanal");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📡 لطفا آیدی کانال را ارسال کنید!
🔰 مثال: @$channel_id

📡 Please send the channel ID!
🔰 Example: @$channel_id

📡 Пожалуйста, отправьте ID канала!
🔰 Пример: @$channel_id

📡 请发送频道ID！
🔰 示例: @$channel_id</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$ortga,
        ]);
    }
}

if($step == "kanal" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
    if(mb_stripos($kanal,"$text")!==false){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📡 این کانال قبلاً اضافه شده است!
📡 This channel has already been added!
📡 Этот канал уже добавлен!
📡 该频道已被添加！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$channel_manager,
        ]);
    } else {
        file_put_contents("data/kanal.txt","$kanal\n$text");
        file_put_contents("data/channel.txt","true");
        unlink("step/$cid/$cid.txt");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📡 کانال با موفقیت به ربات اضافه شد!
🤖 لطفا ربات را به عنوان ادمین به کانال اضافه کنید!

📡 The channel was successfully added to the bot!
🤖 Please add the bot as an admin to the channel!

📡 Канал успешно добавлен к боту!
🤖 Пожалуйста, добавьте бота в качестве администратора канала!

📡 频道已成功添加到机器人！
🤖 请将机器人添加为频道管理员！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$channel_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "📢 حذف کانال" or $text == "📢 Remove Channel" or $text == "📢 Удалить канал" or $text == "📢 删除频道"){
        file_put_contents("step/$cid/$cid.txt","delete");
        $ids = explode("\n",$kanal);
        $soni = substr_count($kanal,"@");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📡 لطفا آیدی کانالی که می‌خواهید حذف شود را ارسال کنید!
🔰 مثال: @$channel_id
👇 کانال‌های متصل به ربات:
$kanal
📝 تعداد کل کانال‌ها: $soni عدد

📡 Please send the ID of the channel you want to remove!
🔰 Example: @$channel_id
👇 Channels connected to the bot:
$kanal
📝 Total number of channels: $soni

📡 Пожалуйста, отправьте ID канала, который вы хотите удалить!
🔰 Пример: @$channel_id
👇 Каналы, подключенные к боту:
$kanal
📝 Общее количество каналов: $soni

📡 请发送您想删除的频道ID！
🔰 示例: @$channel_id
👇 连接到机器人的频道:
$kanal
📝 频道总数: $soni</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$ortga,
        ]);
    }
}

if($step == "delete" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
    if(mb_stripos($kanal,"$text")!==false){
        $k = str_replace("\n"."$text","",$kanal);
        file_put_contents("data/kanal.txt",$k);
        unlink("step/$cid/$cid.txt");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>🔰 کانال $text با موفقیت حذف شد! ✅
🔰 Channel $text was successfully removed! ✅
🔰 Канал $text успешно удален! ✅
🔰 频道 $text 已成功删除！✅</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$channel_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 لیست کانال ها" or $text == "📋 Channel List" or $text == "📋 Список каналов" or $text == "📋 频道列表"){
        if($kanal == null){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ کانالی به ربات متصل نیست!
📋 No channels are connected to the bot!
📋 К боту не подключены каналы!
📋 没有频道连接到机器人！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$channel_manager,
            ]);
        } else {
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست کانال‌ها:
$kanal

📋 List of channels:
$kanal

📋 Список каналов:
$kanal

📋 频道列表:
$kanal</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$channel_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 پاک کردن لیست کانال ها" or $text == "📋 Clear Channel List" or $text == "📋 Очистить список каналов" or $text == "📋 清空频道列表"){
        if($kanal == null){
            unlink("data/kanal.txt");
            unlink("data/channel.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ کانالی به ربات متصل نیست!
📋 No channels are connected to the bot!
📋 К боту не подключены каналы!
📋 没有频道连接到机器人！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$channel_manager,
            ]);
        } else {
            unlink("data/kanal.txt");
            unlink("data/channel.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست کانال‌ها با موفقیت پاک شد!
📋 The channel list was successfully cleared!
📋 Список каналов успешно очищен!
📋 频道列表已成功清空！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$channel_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "🔐 سیستم بلاک" or $text == "🔐 Block System" or $text == "🔐 Система блокировок" or $text == "🔐 屏蔽系统"){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>🔐 شما در بخش سیستم بلاک هستید!
📋 یکی از گزینه‌های زیر را انتخاب کنید:

🔐 You are in the block system section!
📋 Choose one of the options below:

🔐 Вы находитесь в разделе системы блокировок!
📋 Выберите один из вариантов ниже:

🔐 你在屏蔽系统部分！
📋 请选择下面的一个选项：</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$blok_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "✅ آزادسازی از بلاک" or $text == "✅ Unblock" or $text == "✅ Разблокировать" or $text == "✅ 解除屏蔽"){
        file_put_contents("step/$cid/$cid.txt","unblock");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>🚫 لطفا آیدی عددی کاربری که می‌خواهید از بلاک خارج شود را وارد کنید!
🚫 Please enter the numeric ID of the user you want to unblock!
🚫 Пожалуйста, введите числовой ID пользователя, которого вы хотите разблокировать!
🚫 请输入您想解除屏蔽的用户的数字ID！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$ortga,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($step == "unblock" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
        unlink("step/$cid/$cid.txt");
        if(mb_stripos($blocks, $text)==false){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>👨🏻‍💻 این کاربر در لیست بلاک شده‌ها نیست!
👨🏻‍💻 This user is not in the blocked list!
👨🏻‍💻 Этот пользователь не находится в списке заблокированных!
👨🏻‍💻 该用户不在屏蔽列表中！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        } else {
            $bl = str_replace("$text", " ", $blocks);
            file_put_contents("data/blocks.txt", "$bl");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>🔰 کاربر با موفقیت از بلاک خارج شد! ✅
🔰 The user was successfully unblocked! ✅
🔰 Пользователь успешно разблокирован! ✅
🔰 用户已成功解除屏蔽！✅</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
            bot('sendMessage',[
                'chat_id'=>$text,
                'text'=>"<b>🎉 شما از بلاک خارج شدید!
🔄 اکنون می‌توانید از ربات استفاده کنید!
🤖 لطفا دوباره /start را بزنید ✅

🎉 You have been unblocked!
🔄 You can now use the bot!
🤖 Please press /start again ✅

🎉 Вы были разблокированы!
🔄 Теперь вы можете использовать бота!
🤖 Пожалуйста, снова нажмите /start ✅

🎉 你已解除屏蔽！
🔄 现在你可以使用机器人！
🤖 请再次按 /start ✅</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$home,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "❌ بلاک کردن" or $text == "❌ Block" or $text == "❌ Заблокировать" or $text == "❌ 屏蔽"){
        file_put_contents("step/$cid/$cid.txt","block");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>🚫 لطفا آیدی عددی کاربری که می‌خواهید بلاک شود را وارد کنید!
🚫 Please enter the numeric ID of the user you want to block!
🚫 Пожалуйста, введите числовой ID пользователя, которого вы хотите заблокировать!
🚫 请输入您想屏蔽的用户的数字ID！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$ortga,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($step == "block" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
        if(mb_stripos($blocks, $text)==false){
            file_put_contents("data/blocks.txt", "$blocks\n$text");
            unlink("step/$cid/$cid.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>🔰 کاربر با موفقیت بلاک شد! ✅
🔰 The user was successfully blocked! ✅
🔰 Пользователь успешно заблокирован! ✅
🔰 用户已成功屏蔽！✅</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
            bot('sendMessage',[
                'chat_id'=>$text,
                'text'=>"<b>🚫 شما از این ربات بلاک شدید!
🔄 دیگر نمی‌توانید از ربات استفاده کنید!
👨‍💻 برای آزادسازی با ادمین ربات تماس بگیرید!

🚫 You have been blocked from this bot!
🔄 You can no longer use the bot!
👨‍💻 Contact the bot admin to unblock!

🚫 Вы были заблокированы этим ботом!
🔄 Вы больше не можете использовать бота!
👨‍💻 Свяжитесь с администратором бота для разблокировки!

🚫 你已被此机器人屏蔽！
🔄 你无法再使用机器人！
👨‍💻 请联系机器人管理员以解除屏蔽！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>json_encode([
                    'remove_keyboard'=>true,
                ])
            ]);
        } else {
            unlink("step/$cid/$cid.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>👨🏻‍💻 این کاربر قبلا بلاک شده است!
👨🏻‍💻 This user is already blocked!
👨🏻‍💻 Этот пользователь уже заблокирован!
👨🏻‍💻 该用户已被屏蔽！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 لیست بلاک شده ها" or $text == "📋 Blocked List" or $text == "📋 Список заблокированных" or $text == "📋 屏蔽列表"){
        if($blocks == null){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ کاربری بلاک نشده است!
📋 No users are blocked!
📋 Нет заблокированных пользователей!
📋 没有用户被屏蔽！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        } else {
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست کاربران بلاک شده:
$blocks

📋 List of blocked users:
$blocks

📋 Список заблокированных пользователей:
$blocks

📋 屏蔽用户列表:
$blocks</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 پاک کردن لیست بلاک شده ها" or $text == "📋 Clear Blocked List" or $text == "📋 Очистить список заблокированных" or $text == "📋 清空屏蔽列表"){
        if($blocks == null){
            unlink("data/blocks.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ کاربری بلاک نشده است!
📋 No users are blocked!
📋 Нет заблокированных пользователей!
📋 没有用户被屏蔽！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        } else {
            unlink("data/blocks.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست بلاک شده‌ها با موفقیت پاک شد!
📋 The blocked list was successfully cleared!
📋 Список заблокированных успешно очищен!
📋 屏蔽列表已成功清空！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$blok_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "⚙ تنظیمات ربات" or $text == "⚙ Bot Settings" or $text == "⚙ Настройки бота" or $text == "⚙ 机器人设置"){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>⚙ شما در بخش تنظیمات ربات هستید!
📋 یکی از گزینه‌های زیر را انتخاب کنید:

⚙ You are in the bot settings section!
📋 Choose one of the options below:

⚙ Вы находитесь в разделе настроек бота!
📋 Выберите один из вариантов ниже:

⚙ 你在机器人设置部分！
📋 请选择下面的一个选项：</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$manage_bot,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "✅ روشن کردن ربات" or $text == "✅ Turn On Bot" or $text == "✅ Включить бота" or $text == "✅ 开启机器人"){
        unlink("data/bot.txt");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>⚠️ ربات با موفقیت روشن شد!
⚠️ The bot was successfully turned on!
⚠️ Бот успешно включен!
⚠️ 机器人已成功开启！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$manage_bot,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "❌ خاموش کردن ربات" or $text == "❌ Turn Off Bot" or $text == "❌ Выключить бота" or $text == "❌ 关闭机器人"){
        file_put_contents("data/bot.txt","off");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>⚠️ ربات با موفقیت خاموش شد!
⚠️ The bot was successfully turned off!
⚠️ Бот успешно выключен!
⚠️ 机器人已成功关闭！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$manage_bot,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "⭐️ مدیریت ادمین ها" or $text == "⭐️ Admin Management" or $text == "⭐️ Управление администраторами" or $text == "⭐️ 管理员管理"){
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>⭐️ شما در بخش مدیریت ادمین‌ها هستید!
📋 یکی از گزینه‌های زیر را انتخاب کنید:

⭐️ You are in the admin management section!
📋 Choose one of the options below:

⭐️ Вы находитесь в разделе управления администраторами!
📋 Выберите один из вариантов ниже:

⭐️ 你在管理员管理部分！
📋 请选择下面的一个选项：</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$admins_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "➕ افزودن ادمین" or $text == "➕ Add Admin" or $text == "➕ Добавить администратора" or $text == "➕ 添加管理员"){
        file_put_contents("step/$cid/$cid.txt","setadmins");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>👨🏻‍💻 لطفا آیدی عددی کاربری که می‌خواهید ادمین شود را وارد کنید
👨🏻‍💻 Please enter the numeric ID of the user you want to make an admin
👨🏻‍💻 Пожалуйста, введите числовой ID пользователя, которого вы хотите сделать администратором
👨🏻‍💻 请输入您想设为管理员的用户的数字ID</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$ortga,
        ]);
    }
}

if($step == "setadmins" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
    if(is_numeric($text)){
        if(mb_stripos($amar,$text)!==false){
            file_put_contents("data/admins.txt","$admins\n$text");
            unlink("step/$cid/$cid.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📝 کاربر با آیدی <a href='tg://user?id=$text'>$text</a> به عنوان ادمین تنظیم شد!
📝 User with ID <a href='tg://user?id=$text'>$text</a> was set as an admin!
📝 Пользователь с ID <a href='tg://user?id=$text'>$text</a> назначен администратором!
📝 用户ID为 <a href='tg://user?id=$text'>$text</a> 的用户被设置为管理员！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
            bot('sendMessage',[
                'chat_id'=>$text,
                'text'=>"<b>👨‍💻 شما به عنوان ادمین ربات منصوب شدید!
👨‍💻 You have been appointed as a bot admin!
👨‍💻 Вы были назначены администратором бота!
👨‍💻 你被任命为机器人管理员！

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$home,
            ]);
        } else {
            unlink("step/$cid/$cid.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>👨‍💻 این کاربر در لیست کاربران ربات وجود ندارد!
👨‍💻 This user is not in the bot's user list!
👨‍💻 Этот пользователь не находится в списке пользователей бота!
👨‍💻 该用户不在机器人用户列表中！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        }
    } else {
        unlink("step/$cid/$cid.txt");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📋 لطفا فقط عدد وارد کنید!
📋 Please enter only numbers!
📋 Пожалуйста, введите только цифры!
📋 请仅输入数字！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$admins_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "🛑 حذف ادمین" or $text == "🛑 Remove Admin" or $text == "🛑 Удалить администратора" or $text == "🛑 删除管理员"){
        if($admins == null){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ ادمینی در ربات وجود ندارد!
📋 There are no admins in the bot!
📋 В боте нет администраторов!
📋 机器人中没有管理员！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        } else {
            file_put_contents("step/$cid/$cid.txt","deladmins");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>👨‍💻 لطفا آیدی عددی ادمینی که می‌خواهید حذف شود را وارد کنید
👨‍💻 Please enter the numeric ID of the admin you want to remove
👨‍💻 Пожалуйста, введите числовой ID администратора, которого вы хотите удалить
👨‍💻 请输入您想删除的管理员的数字ID</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$ortga,
            ]);
        }
    }
}

if($step == "deladmins" and $text!= "/start" and $text!= $back and $text!= $back_en and $text!= $back_ru and $text!= $back_zh and $text!= "👨🏻‍💻 پنل مدیریت" and $text!= "👨🏻‍💻 Admin Panel" and $text!= "👨🏻‍💻 Панель управления" and $text!= "👨🏻‍💻 管理面板"){
    if(is_numeric($text)){
        if(mb_stripos($admins,$text)!==false){
            unlink("step/$cid/$cid.txt");
            $ad = str_replace("\n"."$text","",$admins);
            file_put_contents("data/admins.txt",$ad);
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 کاربر با آیدی <a href='tg://user?id=$text'>$text</a> از لیست ادمین‌ها حذف شد!
📋 User with ID <a href='tg://user?id=$text'>$text</a> was removed from the admin list!
📋 Пользователь с ID <a href='tg://user?id=$text'>$text</a> удален из списка администраторов!
📋 ID为 <a href='tg://user?id=$text'>$text</a> 的用户已从管理员列表中删除！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
            bot('sendMessage',[
                'chat_id'=>$text,
                'text'=>"<b>👨‍💻 شما از لیست ادمین‌های ربات حذف شدید!
👨‍💻 You have been removed from the bot's admin list!
👨‍💻 Вы были удалены из списка администраторов бота!
👨‍💻 你已从机器人管理员列表中删除！

Developed by Hamid Yarali | Разработано Хамидом Ярали | 由哈米德·亚拉利开发
GitHub: https://github.com/HamidYaraliOfficial
Instagram: https://www.instagram.com/hamidyaraliofficial?igsh=MWpxZjhhMHZuNnlpYQ==
Telegram: @Hamid_Yarali</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$home,
            ]);
        } else {
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 کاربر با آیدی <a href='tg://user?id=$text'>$text</a> ادمین نیست!
📋 User with ID <a href='tg://user?id=$text'>$text</a> is not an admin!
📋 Пользователь с ID <a href='tg://user?id=$text'>$text</a> не является администратором!
📋 ID为 <a href='tg://user?id=$text'>$text</a> 的用户不是管理员！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        }
    } else {
        unlink("step/$cid/$cid.txt");
        bot('sendMessage',[
            'chat_id'=>$cid,
            'text'=>"<b>📋 لطفا فقط عدد وارد کنید!
📋 Please enter only numbers!
📋 Пожалуйста, введите только цифры!
📋 请仅输入数字！</b>",
            'parse_mode'=>'html',
            'reply_markup'=>$admins_manager,
        ]);
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 لیست ادمین ها" or $text == "📋 Admin List" or $text == "📋 Список администраторов" or $text == "📋 管理员列表"){
        if($admins == null){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ ادمینی در ربات وجود ندارد!
📋 There are no admins in the bot!
📋 В боте нет администраторов!
📋 机器人中没有管理员！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        } else {
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست ادمین‌ها:
$admins

📋 List of admins:
$admins

📋 Список администраторов:
$admins

📋 管理员列表:
$admins</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        }
    }
}

if(in_array($cid,$admin)){
    if($text == "📋 پاک کردن لیست ادمین ها" or $text == "📋 Clear Admin List" or $text == "📋 Очистить список администраторов" or $text == "📋 清空管理员列表"){
        if($admins == null){
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 هیچ ادمینی در ربات وجود ندارد!
📋 There are no admins in the bot!
📋 В боте нет администраторов!
📋 机器人中没有管理员！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        } else {
            unlink("data/admins.txt");
            bot('sendMessage',[
                'chat_id'=>$cid,
                'text'=>"<b>📋 لیست ادمین‌ها با موفقیت پاک شد!
📋 The admin list was successfully cleared!
📋 Список администраторов успешно очищен!
📋 管理员列表已成功清空！</b>",
                'parse_mode'=>'html',
                'reply_markup'=>$admins_manager,
            ]);
        }
    }
}

?>