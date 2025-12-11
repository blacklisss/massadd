<?php
return array (
  'name' => _w('Massively Add Product'),
  'img' => 'img/massadd.png',
  'version' => '1.0.0',
  'vendor' => '1094421',
  'shop_settings' => true,
  'handlers' =>
    array(
      'backend_products' => 'addItemSidebar',
      'product_delete' => 'productDelete',
    ),
);
