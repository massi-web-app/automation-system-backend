<?php

return [
     'permissions' => [

          'role' => [

               'view_any' => 'نمایش همه نقش‌ها',
               'create' => 'ایجاد نقش',
               'update' => 'ویرایش نقش',
               'delete' => 'حذف نقش',

               'permission' => [
                    'sync' => 'اعمال دسترسی به نقش',
               ],
          ],

          'user' => [
               'department' => [
                    'attach' => 'اعمال کاربر به یک دپارتمان',
               ]
          ],

          'department' => [
               'allowed_role' => [
                    'sync' => 'اعمال نقش‌های مجاز به دپارتمان',
               ],
          ]
     ]
];
