<?php

return [

     'composition_already_exist' => "شناسه فرزند :index_id برای شناسه محصول :product_id قبلا اختصاص داده شده است ",
     'composition_not_found' => "محصول :product_id با شناسه :index_id یافت نشد",
     'serial_item_index_exits' => "کالایی با مشخصات وارد شده یافت نشد",
     'product_attribute_not_found' => 'ویژگی :id پیدا نشد',
     'attribute_not_found' => 'ویژگی :id پیدا نشد',
     'attribute_not_belongs_to_product' => "ویژگی :attribute برای محصول :product معتبر نیست.",
     'attribute_value_must_be_unique' => 'مقدار :value برای ویژگی :attribute قبلاً ثبت شده است.',
     'invalid_selectable_attribute_value' => 'مقدار :value برای ویژگی انتخابی :attribute معتبر نیست.',


     'attributes' => [
          'search' => 'جستجو',
          'category_id' => 'دسته‌بندی',
          'low_stock' => 'حداقل موجودی',
          'date_from' => 'تاریخ آغاز',
          'date_to' => 'تاریخ پایان',
          'created_by' => 'ایجاد کننده',

          'attributes' => 'ویژگی‌ها',
          "attributes.*" => "ویژگی",
          'attributes.*.attribute_id' => 'ویژگی :position',
          'attributes.*.value' => 'مقدار ویژگی :position',

          'sort_by' => 'مرتب سازی',
          'sort_direction' => 'جهت مرتب سازی',
          'per_page' => 'شماره صفحه',
          'product_category_id' => 'دسته‌بندی محصول',
          'sort_order' => 'اولویت',
          'name.*' => 'نام :position',

          "product_category_ids" => 'شناسه دسته‌بندی محصول',
          "product_category_ids.*" => 'شناسه دسته‌بندی :position',
          "product_attribute_ids" => 'شناسه ویژگی محصول',
          "product_attribute_ids.*" => 'شناسه ویژگی :position',
          "product_attribute_id" => 'شناسه ویژگی محصول',
          "new_position" => 'جایگاه جدید',
          "is_selectable" => 'سریالی',
          "input_type_id" => 'نوع فیلد',
          "is_required" => 'اجباری',
          "is_unique" => 'یکتا',
          "is_general" => 'عمومی',
          "select_options" => 'لیست انتخابی',
          "select_options.*" => 'لیست انتخاب :position',

          "parent_id" => 'والد',
          "parent_product_id" => 'شناسه محصول والد',
          "parent_product_batch_id" => 'شناسه دسته‌محصول والد',

          "items" => 'آیتم‌ها',
          "items.*" => 'آیتم :position',
          "items.*.child_product_id" => 'شناسه محصول فرزند :position',
          "items.*.child_product_batch_id" => 'شناسه دسته محصول فرزند :position',
          "items.*.child_index_id" => 'شناسه فرزند :position',

          "date_in" => 'تاریخ ورود',
          "date_out" => 'تاریخ خروج',

          "composition_id" => 'شناسه ترکیب',
          "child_index_id" => 'شناسه فرزند',
          "parent_index_id" => 'شناسه والد',

          "child_product_batch_id" => 'شناسه دسته محصول فرزند',
          "child_product_id" => 'شناسه محصول فرزند',
          "symbol" => 'نماد',
          "recipient_type" => 'نوع ارسال',
          "recipient_generation_type" => 'نوع رسید',
          "recipient_id" => 'شناسه رسید',
          "requisition_id" => 'شناسه درخواست',
          "signer_user_id" => 'شناسه کاربر امضا کننده',

          "items.*.product_id" => 'شناسه آیتم :position',
          "items.*.product_batch_id" => 'دسته محصول آیتم :position',
          "items.*.quantity" => 'تعداد آیتم :position',
          "items.*.serial_item_index" => 'شناسه سریالی آیتم :position',
          "items.*.notes" => 'توضیحات آیتم :position',

          "receipt_items_ids" => 'رسید آیتم‌ها',
          "receipt_items_ids.*" => 'رسید آیتم :position',

          "status" => 'وضعیت',
          "type" => 'نوع ارسال',

          "type_generation" => 'نوع رسید',
          "product_id" => 'شناسه محصول',
          "product_batch_id" => 'شناسه دسته محصول',
          "serial_item_index" => 'شناسه سریالی',
          "signature" => 'امضا',
          "operation" => 'عملیات',
          "quantity" => 'تعداد',
          "damaged_quantity" => 'تعداد معدومی',
          "action" => 'نوع عملیات',
     ],
];
