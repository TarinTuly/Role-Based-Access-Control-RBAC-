<?php return array (
  0 => 
  array (
    0 => 
    array (
      'title' => 'Dashboard',
      'root' => true,
      'icon' => 'lni lni-grid-alt',
      'page' => '/admin/dashboard',
      'permission' => '',
      'new-tab' => false,
    ),
    1 => 
    array (
      'title' => 'Profile',
      'root' => true,
      'icon' => 'lni lni-user',
      'page' => '/admin/profile',
      'permission' => '',
      'new-tab' => false,
    ),
    2 => 
    array (
      'title' => 'Users',
      'root' => true,
      'icon' => 'lni lni-users',
      'page' => '/admin/users',
      'permission' => 'user',
      'new-tab' => false,
    ),
    3 => 
    array (
      'title' => 'Contracts',
      'root' => true,
      'icon' => 'lni lni-users',
      'page' => '',
      'permission' => 'contractor',
      'new-tab' => false,
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Contractors',
          'root' => false,
          'icon' => 'lni lni-users',
          'page' => '/admin/contractors',
          'permission' => 'contractor',
          'new-tab' => false,
        ),
        1 => 
        array (
          'title' => 'Contract Buying',
          'root' => false,
          'icon' => 'lni lni-restaurant',
          'page' => '/admin/purchases',
          'permission' => 'contract-buying',
          'new-tab' => false,
        ),
        2 => 
        array (
          'title' => 'Contract Carts',
          'root' => false,
          'icon' => 'lni lni-cart-full',
          'page' => '/admin/purchase-carts',
          'permission' => 'contract-cart',
          'new-tab' => false,
        ),
        3 => 
        array (
          'title' => 'Contract Payments',
          'root' => false,
          'icon' => 'lni lni-invest-monitor',
          'page' => '/admin/contract-payments',
          'permission' => 'contract-payments',
          'new-tab' => false,
        ),
        4 => 
        array (
          'title' => 'Contract Products',
          'root' => false,
          'icon' => 'lni lni-producthunt',
          'page' => '/admin/contract-products',
          'permission' => 'contract-product',
          'new-tab' => false,
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Roles',
              'root' => false,
              'icon' => 'lni lni-consulting',
              'page' => '/admin/roles',
              'permission' => 'role',
              'new-tab' => false,
            ),
          ),
          'arrow' => true,
        ),
        5 => 
        array (
          'title' => 'Contract Suspensions',
          'root' => false,
          'icon' => 'lni lni-ban',
          'page' => '/admin/contract-suspensions',
          'permission' => 'contract-Suspension',
          'new-tab' => false,
        ),
      ),
      'arrow' => true,
    ),
    4 => 
    array (
      'section' => 'Admin Controls',
      'permission' => '',
    ),
    5 => 
    array (
      'title' => 'Admin Menu',
      'root' => true,
      'icon' => 'lni lni-radio-button',
      'page' => '/admin/admin-menus',
      'permission' => 'admin-menu',
      'new-tab' => false,
    ),
    6 => 
    array (
      'title' => 'Settings',
      'root' => true,
      'icon' => 'lni lni-radio-button',
      'page' => '/admin/settings',
      'permission' => 'setting',
      'new-tab' => false,
    ),
    7 => 
    array (
      'title' => 'Invoice',
      'root' => true,
      'icon' => 'lni lni-handshake',
      'page' => '/admin/orders',
      'permission' => 'order',
      'new-tab' => false,
    ),
    8 => 
    array (
      'title' => 'Attendances',
      'root' => true,
      'icon' => 'lni lni-timer',
      'page' => '/admin/attendances',
      'permission' => 'attendance',
      'new-tab' => false,
    ),
    9 => 
    array (
      'title' => 'Admins',
      'root' => true,
      'icon' => 'lni lni-user',
      'page' => '/admin/admins',
      'permission' => 'admin',
      'new-tab' => false,
    ),
    10 => 
    array (
      'title' => 'Brands',
      'root' => true,
      'icon' => 'lni lni-bootstrap',
      'page' => '/admin/brands',
      'permission' => 'brand',
      'new-tab' => false,
    ),
    11 => 
    array (
      'title' => 'Carts',
      'root' => true,
      'icon' => 'lni lni-cart-full',
      'page' => '/admin/carts',
      'permission' => 'cart',
      'new-tab' => false,
    ),
    12 => 
    array (
      'title' => 'Categories',
      'root' => true,
      'icon' => 'lni lni-xrp',
      'page' => '/admin/categories',
      'permission' => 'category',
      'new-tab' => false,
    ),
    13 => 
    array (
      'title' => 'Customers',
      'root' => true,
      'icon' => 'lni lni-customer',
      'page' => '/admin/customers',
      'permission' => 'customer',
      'new-tab' => false,
    ),
    14 => 
    array (
      'title' => 'Dealers',
      'root' => true,
      'icon' => 'lni lni-delivery',
      'page' => '/admin/dealers',
      'permission' => 'dealer',
      'new-tab' => false,
    ),
    15 => 
    array (
      'title' => 'Employees',
      'root' => true,
      'icon' => 'lni lni-microsoft-teams',
      'page' => '',
      'permission' => 'employee',
      'new-tab' => false,
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Employees',
          'root' => false,
          'icon' => 'lni lni-microsoft-teams',
          'page' => '/admin/employees',
          'permission' => 'employee',
          'new-tab' => false,
        ),
        1 => 
        array (
          'title' => 'Employee Salaries',
          'root' => false,
          'icon' => 'lni lni-invest-monitor',
          'page' => '/admin/employee-salaries',
          'permission' => 'employee-salary',
          'new-tab' => false,
        ),
        2 => 
        array (
          'title' => 'Employee Loans',
          'root' => false,
          'icon' => 'lni lni-invest-monitor',
          'page' => '/admin/employee-loans',
          'permission' => 'employee-loan',
          'new-tab' => false,
        ),
        3 => 
        array (
          'title' => 'Employee Rates',
          'root' => false,
          'icon' => 'lni lni-invest-monitor',
          'page' => '/admin/employee-rates',
          'permission' => 'employee',
          'new-tab' => false,
        ),
        4 => 
        array (
          'title' => 'Employee Suspensions',
          'root' => false,
          'icon' => 'lni lni-ban',
          'page' => '/admin/suspensions',
          'permission' => 'suspension',
          'new-tab' => false,
        ),
      ),
      'arrow' => true,
    ),
    16 => 
    array (
      'title' => 'Expenses',
      'root' => true,
      'icon' => 'lni lni-ux',
      'page' => '/admin/expenses',
      'permission' => 'expense',
      'new-tab' => false,
    ),
    17 => 
    array (
      'title' => 'Extended Products',
      'root' => true,
      'icon' => 'lni lni-archive',
      'page' => '/admin/extended-products',
      'permission' => 'extended-product',
      'new-tab' => false,
    ),
    18 => 
    array (
      'title' => 'Holidays',
      'root' => true,
      'icon' => 'lni lni-surf-board',
      'page' => '/admin/holidays',
      'permission' => 'holiday',
      'new-tab' => false,
    ),
    19 => 
    array (
      'title' => 'Items',
      'root' => true,
      'icon' => 'lni lni-package',
      'page' => '/admin/items',
      'permission' => 'item',
      'new-tab' => false,
    ),
    20 => 
    array (
      'title' => 'Payments',
      'root' => true,
      'icon' => 'lni lni-revenue',
      'page' => '/admin/payments',
      'permission' => 'payment',
      'new-tab' => false,
    ),
    21 => 
    array (
      'title' => 'Products',
      'root' => true,
      'icon' => 'lni lni-producthunt',
      'page' => '/admin/products',
      'permission' => 'product',
      'new-tab' => false,
    ),
    22 => 
    array (
      'title' => 'Suppliers',
      'root' => true,
      'icon' => 'lni lni-slideshare',
      'page' => '/admin/suppliers',
      'permission' => 'supplier',
      'new-tab' => false,
    ),
    23 => 
    array (
      'title' => 'Sms Datas',
      'root' => true,
      'icon' => 'lni lni-envelope',
      'page' => '/admin/sms-datas',
      'permission' => 'sms-data',
      'new-tab' => false,
    ),
    24 => 
    array (
      'title' => 'Logout',
      'root' => true,
      'icon' => 'lni lni-exit',
      'page' => '/admin/logout',
      'permission' => '',
      'new-tab' => false,
    ),
  ),
);