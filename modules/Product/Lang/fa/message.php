<?php

return [
     'permissions' => [

          'unit' => [
               'view_any' => 'نمایش واحدها',
               'create' => 'ایجاد واحد',
               'update' => 'ویرایش واحد',
          ],

          'product' => [
               'view_any' => 'لیست محصولات',
               'entry' => 'ایجاد سند',
          ],

          'product_composition' => [
               'view_any' => 'لیست الحاقیات محصول',
               'assemble' => 'اعمال ترکیب محصولات',
               'dissemble' => 'حذف ترکیب محصولات',
          ],

          'product_category' => [
               'view_any' => 'لیست دسته‌بندی محصولات',
               'create' => 'ایجاد دسته‌بندی محصول',
               'update' => 'ویرایش دسته‌بندی محصول',
               'upload_image' => 'آپلود عکس برای دسته بندی محصول',
          ],

          'product_attribute' => [
               'view_any' => 'لیست ویژگی محصول',
               'create' => 'ایجاد ویژگی محصول',
               'update' => 'ویرایش ویژگی محصول',
               'attach' => 'اعمال ویژگی محصول',
               'delete' => 'حذف ویژگی محصول',
               'change_position' => 'تغییر جایگاه ویژگی محصول',
          ],

          'receipt' => [
               'view_any' => 'لیست رسید‌ها',
               'create' => 'ایجاد رسید',
               'update' => 'ویرایش رسید',
               'delete' => 'حذف رسید',
          ],
     ]
];
