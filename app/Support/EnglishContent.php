<?php

namespace App\Support;

class EnglishContent
{
    /**
     * @return array<string, string>
     */
    public static function settings(): array
    {
        return [
            'site_name_en' => 'Iman Arabi',
            'tagline_en' => 'Software developer',
            'hero_title_en' => 'Software that stays calm, fast, and reliable.',
            'hero_text_en' => 'I build with Python, Lua, and the web for products that have to work precisely. A project conversation starts with a ticket and stays there.',
            'about_en' => 'I am Iman Arabi. Most of my time goes into tools, websites, and scripts that stay uncluttered and maintainable after delivery. If you have a project, put the details that define the scope in a ticket.',
            'availability_en' => 'Open for work',
            'response_time_en' => 'Under 24 hours',
            'meta_description_en' => 'Iman Arabi, a developer working with Python, Lua, HTML, CSS, and PHP. Portfolio, skills, and a ticket system to start a project.',
            'meta_keywords_en' => 'Iman Arabi, developer, Python, Lua, PHP, HTML, CSS',
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function pages(): array
    {
        return [
            'terms' => [
                'title' => 'قوانین سایت',
                'title_en' => 'Site rules',
                'meta_title' => 'قوانین سایت',
                'meta_title_en' => 'Site rules',
                'meta_description' => 'قوانین استفاده از سایت ایمان عربی، حساب کاربری و سامانه تیکت.',
                'meta_description_en' => 'Rules for using Iman Arabi’s site, accounts, and ticket system.',
                'body' => <<<'TXT'
## حساب کاربری

هر کس مسئول حفظ رمز حساب خودش است. اطلاعات ورود را در اختیار دیگران نگذارید و اگر فکر می‌کنید حساب در دسترس شخص دیگری قرار گرفته، از داخل پروفایل رمز را عوض کنید.

## استفاده مجاز

- از سایت برای هرزنامه، فایل مخرب یا محتوای غیرقانونی استفاده نکنید.
- تیکت باید درباره پروژه، پشتیبانی یا همکاری باشد.
- توهین و مزاحمت باعث مسدود شدن حساب می‌شود.

## محتوا

متن‌ها و نمونه‌کارهای این سایت متعلق به ایمان عربی است، مگر اینکه کنار یک اثر نام کارفرما و مجوز دیگری آمده باشد.

## تیکت‌ها

پیام‌های تیکت فقط برای همان گفتگو استفاده می‌شود و به‌عنوان محتوای عمومی سایت منتشر نمی‌شود.

## تغییر قوانین

این متن ممکن است به‌روزرسانی شود. نسخه منتشرشده در همین صفحه ملاک است.
TXT,
                'body_en' => <<<'TXT'
## Accounts

You are responsible for keeping your own password private. Do not share login details. If you think someone else can access the account, change the password from your profile.

## Acceptable use

- Do not use the site for spam, malware, or illegal content.
- A ticket should be about a project, support, or a collaboration.
- Abuse and harassment will get the account blocked.

## Content

Text and portfolio work on this site belong to Iman Arabi, unless a piece names the client and a different license.

## Tickets

Ticket messages are used only for that conversation and are not published as public site content.

## Changes

This text may be updated. The version published on this page is the one that applies.
TXT,
            ],
            'agreement' => [
                'title' => 'توافق‌نامه خرید',
                'title_en' => 'Purchase agreement',
                'meta_title' => 'توافق‌نامه خرید',
                'meta_title_en' => 'Purchase agreement',
                'meta_description' => 'چارچوب همکاری، پرداخت، تحویل و پشتیبانی پروژه‌ها.',
                'meta_description_en' => 'How collaboration, payment, delivery, and support work.',
                'body' => <<<'TXT'
این متن نقطه شروع است و قبل از استفاده واقعی باید با شرایط همان پروژه تنظیم شود.

## موضوع توافق

محدوده کار، زمان و مبلغ هر پروژه قبل از شروع در تیکت یا یک توافق جدا نوشته می‌شود. کار اضافه‌بر آن محدوده، جداگانه برآورد می‌شود.

## پرداخت

شروع کار بعد از توافق روی پیش‌پرداخت است. باقی‌مانده طبق همان توافق و پیش از تحویل نهایی دریافت می‌شود، مگر اینکه خلافش نوشته شده باشد.

## تحویل

تحویل شامل همان فایل‌ها و دسترسی‌هایی است که در شرح کار آمده. هاست، دامنه و سرویس‌های شخص ثالث با کارفرماست، مگر اینکه جزو شرح کار باشد.

## اصلاحات

اصلاح‌های داخل محدوده توافق انجام می‌شود. تغییر مسیر پروژه یا قابلیت جدید، توافق جدید لازم دارد.

## پشتیبانی

اگر دوره پشتیبانی در توافق ذکر شده باشد، فقط رفع اشکال همان نسخه تحویلی را پوشش می‌دهد و شامل توسعه قابلیت جدید نیست.

## لغو

اگر کار پیش از تحویل متوقف شود، مبلغ کارهای انجام‌شده محاسبه می‌شود و باقی‌مانده پیش‌پرداخت طبق توافق همان پروژه تعیین خواهد شد.
TXT,
                'body_en' => <<<'TXT'
This text is a starting point and should be adjusted to the actual project before it is used for real work.

## What the agreement covers

Scope, timing, and price for each project are written in a ticket or a separate agreement before work starts. Work outside that scope is estimated separately.

## Payment

Work starts after the deposit is agreed. The remainder is paid according to that agreement and before final delivery, unless something else is written down.

## Delivery

Delivery includes the files and access listed in the scope. Hosting, the domain, and third-party services stay with the client unless they are part of the scope.

## Revisions

Changes inside the agreed scope are included. A new direction or a new feature needs a new agreement.

## Support

If a support period is written into the agreement, it covers bug fixes for the delivered version only. It does not include new features.

## Cancellation

If work stops before delivery, completed work is billed and the rest of the deposit is settled according to that project's agreement.
TXT,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function portfolios(): array
    {
        return [
            [
                'title' => 'پنل مدیریت ابزارها',
                'title_en' => 'Tool management panel',
                'slug' => 'tools-panel',
                'excerpt' => 'یک پنل خلوت برای دیدن وضعیت کارها، بدون شلوغی داشبوردهای آماده.',
                'excerpt_en' => 'A quiet panel for seeing the state of the work, without the noise of off-the-shelf dashboards.',
                'description' => "این نمونه‌کار نمایشی است تا شکل کارت‌ها و صفحه جزئیات معلوم باشد.\n\nتمرکز روی خوانایی، سرعت و این است که مدیر بدون آموزش طولانی وضعیت را بفهمد.",
                'description_en' => "This is a demo project so the cards and the detail page have a shape.\n\nThe focus is readability, speed, and letting someone understand the status without a long briefing.",
                'client_name' => 'نمونه نمایشی',
                'client_name_en' => 'Demo',
                'technologies' => ['PHP', 'HTML', 'CSS'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'اتوماسیون با پایتون',
                'title_en' => 'Python automation',
                'slug' => 'python-automation',
                'excerpt' => 'اسکریپتی که کار تکراری را از مسیر روزانه برمی‌دارد و خروجی را قابل بررسی می‌کند.',
                'excerpt_en' => 'A script that takes a repetitive job off the daily path and leaves an output you can check.',
                'description' => "نمونه‌ای از جنس کارهایی که با پایتون انجام می‌دهم: جمع‌کردن داده، مرتب‌کردنش و تحویل یک خروجی قابل اتکا.\n\nجزئیات پروژه واقعی را بعد از حذف این نمونه، از پنل اضافه کنید.",
                'description_en' => "An example of the kind of work I do with Python: collecting data, tidying it, and delivering something reliable.\n\nAdd the real project from the portfolio panel after you remove this sample.",
                'client_name' => 'نمونه نمایشی',
                'client_name_en' => 'Demo',
                'technologies' => ['Python'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'اسکریپت لوا',
                'title_en' => 'Lua script',
                'slug' => 'lua-script',
                'excerpt' => 'منطق بازی یا ابزار، نوشته‌شده طوری که بعداً بشود تغییرش داد.',
                'excerpt_en' => 'Game or tool logic, written so it can still be changed later.',
                'description' => "لوا را برای منطق‌هایی به کار می‌برم که باید سبک بمانند و بشود قدم‌به‌قدم دنبالشان کرد.\n\nاین کارت نمونه است و از بخش نمونه‌کارهای پنل قابل حذف یا ویرایش است.",
                'description_en' => "I use Lua for logic that should stay light and easy to follow step by step.\n\nThis card is a sample and can be edited or removed from the portfolio section of the panel.",
                'client_name' => 'نمونه نمایشی',
                'client_name_en' => 'Demo',
                'technologies' => ['Lua'],
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];
    }
}
