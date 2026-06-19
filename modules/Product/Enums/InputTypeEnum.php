<?php

namespace Modules\Product\Enums;

enum InputTypeEnum: string
{
    case TEXT = 'text';
    case TEXTAREA = 'textarea';
    case NUMBER = 'number';
    case SELECT = 'select';
    case MULTI_SELECT = 'multi-select';
    case CHECKBOX = 'checkbox';
    case DATE = 'date';
    case DATETIME = 'datetime-local';
    case IMAGE = 'image';
    case CURRENCY = 'currency';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function allActive()
    {
        return [
            self::TEXT,
            self::TEXTAREA,
            self::NUMBER,
            self::SELECT,
            self::DATE,
            self::CURRENCY,
            self::IMAGE
        ];
    }

    public function description(): string
    {
        return match ($this) {
            self::TEXT => 'یک فیلد متنی ساده که کاربر می‌تواند در آن حروف، اعداد یا ترکیبی از هر دو را وارد کند.',
            self::TEXTAREA => 'فیلدی برای وارد کردن توضیحات یا متن‌های طولانی‌تر، مانند یادداشت یا توضیح کامل درباره یک موضوع خاص.',
            self::NUMBER => 'فیلدی که فقط برای وارد کردن اعداد طراحی شده است. مناسب برای مقداردهی عددی مانند سن، تعداد، قیمت و غیره.',
            self::SELECT => 'لیستی از گزینه‌های از پیش تعیین‌شده که کاربر فقط می‌تواند یکی از آن‌ها را انتخاب کند. مناسب برای انتخاب دسته‌بندی، وضعیت یا نوع خاصی از داده.',
            self::CHECKBOX => 'گزینه‌ای دو حالته (فعال یا غیرفعال) که معمولاً برای پاسخ‌های بله/خیر، فعال‌سازی ویژگی‌ها یا انتخاب چندگانه استفاده می‌شود.',
            self::MULTI_SELECT => 'لیستی از گزینه‌های از پیش تعیین‌شده که کاربر می‌تواند بیش از یک مورد را از آن انتخاب کند. مناسب برای انتخاب چند دسته، ویژگی یا گزینه به صورت همزمان.',
            self::DATE => 'فیلدی برای وارد کردن تاریخ به فرمت شمسی. مناسب برای تعیین تاریخ‌هایی مانند تاریخ تولد، تاریخ ثبت یا سررسید.',
            self::DATETIME => 'فیلدی برای وارد کردن تاریخ و زمان، معمولاً به فرمت شمسی. مناسب برای ثبت زمان دقیق یک رویداد.',
            self::IMAGE => 'فیلدی برای بارگذاری یا انتخاب تصویر. کاربر می‌تواند یک فایل تصویری مانند jpg یا png را آپلود کند.',
            self::CURRENCY => 'فیلدی مناسب برای وارد کردن مقادیر پولی و ارزی',
        };
    }
}
