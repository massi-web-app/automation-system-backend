<?php

return [

     'setting' => [
          'not_with_schedule' => 'زمانی که تنظیمات از پیش تعریف شده انتخاب میشود ، دیگر نباید بازه زمانی ارسال نمود',
     ],

     'access' => [
          'invalid_template' => 'در این دپارتمان به درخواست مورد نظر دسترسی ندارید',
     ],

     'schedule' => [
          'invalid_type' => 'نوع زمان‌بندی نامعتبر است.',
          'always_with_dates' => 'در حالت همیشه فعال، تاریخ وارد نکنید.',
          'monthly_invalid' => 'فرمت بازه ماهانه نامعتبر است.',
          'date_required' => 'تاریخ شروع و پایان الزامی است.',
          'date_order' => 'تاریخ شروع باید قبل از پایان باشد.',
          'start_before_now' => 'تاریخ شروع نمیتواند ، قبل از تاریخ امروز باشد.',
          'start_invalid' => 'فرمت تاریخ شروع معتبر نیست.',
          'end_before_now' => 'تاریخ پایان نمیتواند قبل از تاریخ امروز باشد.',
          'end_invalid' => 'فرمت تاریخ پایان معتبر نیست.',
          'date_invalid' => 'فرمت تاریخ نامعتبر است.',
          'exists_setting' => 'این تنظیمات از قبل وجود دارد'
     ],

     'integer_item' => 'مقدار انتخاب شده برای آیتم :position با فرمت اشتباه وارد شده است',
     'invalid_item' => 'مقدار انتخاب شده برای آیتم :position معتبر نیست',
     'distinct_item' => 'مقدار انتخاب شده برای آیتم :position تکراری است',

     'attributes' => [
          'requisition_action_id' => 'عملیات',
          'flow_back' => 'درخواست قبلی',
          'note' => 'توضیحات',
          'signature' => 'امضا',
          'user_id' => 'کاربر',
          'subject' => 'موضوع',
          'department_id' => 'دپارتمان',
          'requisition_template_id' => 'الگوی درخواست',
          'parent_request_id' => 'درخواست والد',
          'requisition_id' => 'درخواست',
          'requisition_flow_id' => 'جریان درخواست',
          'is_active' => 'وضعیت',
          'requisition_step_id' => 'مرحله درخواست',
          'template_step_id' => 'شناسه مرحله درخواست',
          'action_type_id' => 'نوع عملیات',
          'status' => 'نوع عملیات',
          'requisition_type_id' => 'نوع درخواست',
          'step_order' => 'ترتیب اولویت',
          'skip_self_approval' => 'گذر از تصمیم گیرنده',
          'signature_required' => 'نیازمند امضا',
          'receipt_required' => 'نیازمند رسید',
          'quote_form_required' => 'نیازمند فرم استعلام',
          'assignment_strategy_id' => 'استراتژی',
          'review_state' => 'حالت بررسی',
          'files' => 'فایل‌ها',
          'files.*' => 'فایل‌ :position',
          'schedule' => 'بازه زمانی',
          'schedule_type' => 'نوع زمان',
          'schedule.start' => 'تاریخ شروع',
          'schedule.end' => 'تاریخ پایان',
          'resource' => 'منبع درخواست',
          'resource.id' => 'شناسه منبع درخواست',
          'resource.type' => 'نوع منبع درخواست',
          'target' => 'هدف',
          'target.id' => 'شناسه هدف',
          'target.type' => 'نوع هدف',
          'setting_id' => 'شناسه تنظیمات',
          'payload' => 'بازه زمانی',
     ],
];
