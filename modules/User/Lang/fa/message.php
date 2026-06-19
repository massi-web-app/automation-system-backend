<?php

return [
     'permissions' => [

          'user' => [
               'view_only_system' => 'نمایش کاربران',
               'create' => 'ایجاد کاربر',
               'update' => 'ویرایش کاربر',
               'delete' => 'حذف کاربر',

               'status' => [
                    'update' => 'تغییر وضعیت کاربر',
               ]
          ],

          'colleague' => [
               'view_any' => 'لیست همکاران',
               'create' => 'ایجاد همکار',
               'update' => 'ویرایش همکار',
               'delete' => 'حذف همکار',
               'restore' => 'بازیابی همکار',

               'signature' => [
                    'view' => 'نمایش همه امضا ها',
                    'create' => 'تعریف امضا'
               ],

               'my_signature' => [
                    'create' => 'ثبت امضا شخصی'
               ],
          ]
     ]
];
