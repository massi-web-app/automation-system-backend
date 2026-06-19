<?php

return [

     'attributes' => [

          'roles' => 'نقش‌ها',
          'roles.*' => 'نقش‌ :position',

          'departments' => 'دپارتمان',
          'departments.*' => 'دپارتمان :position',

          'permissions' => 'دسترسی‌ها',
          'permissions.*' => 'دسترسی :position',

          'user_ids' => 'کاربران',
          'user_ids.*' => 'کاربر :position',

          'department_id' => 'دپارتمان',
          'department_id.*' => 'دپارتمان :position',

          'user_id' => 'کاربر',
          'role_id' => 'نقش',
          'manager_id' => 'مدیر',

          'from_department_id' => 'دپارتمان مبدا',

     ],
];
