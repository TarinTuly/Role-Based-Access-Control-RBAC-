<?php

namespace App\Classes\SelfCoder;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;

class AdminSidebar
{

     static $ignore_permission=['dashboard','profile','logout'];


    public static function renderVerMenu($item, $parent = null, $rec = 0, $singleItem = false)
    {
        self::checkRecursion($rec);

        if (isset($item['separator'])) {
            echo '<span class="divider"><hr></span>';
        } elseif (isset($item['section'])) {
            echo '<li class="menu-section ' . ($rec === 0 ? 'menu-section--first' : '') . '"><h6 class="menu-text">' . $item['section'] . '</h6></li>';
        } elseif (isset($item['title'])) {

            if(self::checkPermission($item)){
                $item_class = '';
                $item_attr = '';

                if (isset($item['submenu'])) {
                    $item_class .= ' menu-item-submenu'; 

                    // if (isset($item['toggle']) && $item['toggle'] == 'click') {
                    //     $item_attr .= ' data-menu-toggle="click"';
                    // } else {
                    //     $item_attr .= ' data-menu-toggle="hover"';
                    // }

                    // if (isset($item['mode'])) {
                    //     $item_attr .= ' data-menu-mode="' . $item['mode'] . '"';
                    // }

                    // if (isset($item['dropdown-toggle-class'])) {
                    //     $item_attr .= ' data-menu-toggle-class="' . $item['dropdown-toggle-class'] . '"';
                    // }
                }

                // if (@isset($item['redirect']) && $item['redirect'] === true) {
                //     $item_attr .= ' data-menu-redirect="1"';
                // }

                // parent item for hoverable submenu
                // if (isset($item['parent'])) {
                //     $item_class .= ' menu-item-parent'; 
                // }

                // custom class for menu item
                if (isset($item['custom-class'])) {
                    $item_class .= ' ' . $item['custom-class'];
                }

                if (isset($item['submenu']) && self::isActiveVerMenuItem($item, request()->path())) {
                    $item_class .= ' mm-active mm-active-root'; // m-menu__item--active
                } elseif (self::isActiveVerMenuItem($item, request()->path())) {
                    $item_class .= ' mm-active';
                }

                echo '<li class="menu-item ' . $item_class . '" ' . $item_attr . '>';
                // if (isset($item['parent'])) {
                //     echo '<span class="menu-link">';
                // } else {
                    $url = isset($item['submenu']) ? '#' : url($item['page']);

                    $target = '';
                    if (isset($item['new-tab']) && $item['new-tab'] == true) {
                        $target = 'target="_blank"';
                    }

                    echo '<a ' . $target . ' href="' . $url . '" class="menu-link ' . (isset($item['submenu']) ? 'menu-toggle' : '') . '">';
                // }

                // Menu arrow
                // if (isset($item['here']) && $item['here'] === true) {
                //     echo '<span class="menu-item-here"></span>';
                // }



                // bullet
                // $bullet = '';

                // if ($parent && $parent != null && isset($parent['bullet']) && $parent['bullet'] == 'dot') {
                //     $bullet = 'dot';
                // } elseif ($parent && $parent != null && isset($parent['bullet']) && $parent['bullet'] == 'line') {
                //     $bullet = 'line';
                // }

                // Menu icon OR bullet
                // if ($bullet == 'dot') {
                //     echo '<i class="menu-bullet menu-bullet-dot"><span></span></i>';
                // } elseif ($bullet == 'line') {
                //     echo '<i class="menu-bullet menu-bullet-line"><span></span></i>';
                // } elseif (config('layout.aside.menu.hide-root-icons') !== true && isset($item['icon']) && !empty($item['icon'])) {
                //     self::renderIcon($item['icon']);
                // }


                // Menu title and badge

                if($parent==null && isset($item['icon'])){
                    echo '<span class="menu-icon"> <i class="'.$item['icon'].'"></i></span>';
                }
                
                    
                // Badge
                echo '<span class="menu-text">' . $item['title'] . '</span>';

                if (isset($item['label'])) {
                    echo '<span class="menu-label"><span class="label label-rounded label-' . $item['label']['type'] . '">' . $item['label']['value'] . '</span></span>';
                }

                if ($singleItem == true) {
                    // if (isset($item['parent'])) {
                    //     echo '</span>';
                    // } else {
                        echo '</a>';
                    // }

                    echo '</li>';
                    return;
                }

                if (isset($item['submenu'])) {
                    // if (isset($item['root']) == false && config('layout.menu.aside.submenu.arrow') == 'plus-minus') {
                    //     echo '<i class="menu-arrow menu-arrow-pm"><span><span></span></span></i>';
                    // } elseif (isset($item['root']) == false && config('layout.menu.aside.submenu.arrow') == 'plus-minus-square') {
                    //     echo '<i class="menu-arrow menu-arrow-pm-square"><span><span></span></span></i>';
                    // } elseif (isset($item['root']) == false && config('layout.menu.aside.submenu.arrow') == 'plus-minus-circle') {
                    //     echo '<i class="menu-arrow menu-arrow-pm-circle"><span><span></span></span></i>';
                    // } else {
                    //     if (isset($item['arrow']) && $item['arrow'] !== false && config('layout.aside.menu.root-arrow') !== false) {
                            echo '<i class="menu-arrow"></i>';
                        // }
                    // }
                }

                // if (isset($item['parent'])) {
                //     echo '</span>';
                // } else {
                    echo '</a>';
                // }

                if (isset($item['submenu'])) {
                    $submenu_dir = '';
                    // if (isset($item['submenu-up']) && $item['submenu-up'] === true) {
                    //     $submenu_dir = 'menu-submenu-up';
                    // }
                    // echo '<div class="menu-submenu ' . $submenu_dir . '">';
                    // echo '<span class="menu-arrow"></span>';

                    // if (isset($item['custom-class']) && ($item['custom-class'] === 'menu-item-submenu-stretch' || $item['custom-class'] === 'menu-item-submenu-scroll')) {
                    //     echo '<div class="menu-wrapper">';
                    // }

                    // if (isset($item['scroll'])) {
                    //     echo '<div class="menu-scroll" data-scroll="true" style="height: ' . $item['scroll'] . '">';
                    // }

                    $submenu_class=self::isActiveVerMenuItem($item, request()->path()) ? 'mm-show' : '';

                    echo '<ul class="submenu '.$submenu_class.'">';
                    // if (isset($item['root'])) {
                    //     $parent_item = $item;
                    //     $parent_item['parent'] = true;
                    //     unset($parent_item['icon']);
                    //     unset($parent_item['submenu']);
                    //     self::renderVerMenu($parent_item, false, $rec++, true); // single item render
                    // }
                    foreach ($item['submenu'] as $submenu_item) {
                        self::renderVerMenu($submenu_item, $item, $rec++);
                    }
                    echo '</ul>';

                    // if (isset($item['scroll']) || isset($item['custom-class']) && $item['custom-class'] === 'menu-item-submenu-stretch') {
                    //     echo '</div>';
                    // }
                    // echo '</div>';
                }

                echo '</li>';
            }
            
        } else {

            if (!$item) { return 'No Menu Found..'; }


            foreach ($item as $each) {
                self::renderVerMenu($each, $parent, $rec++);
            }
        }
    }
    // Check for active Vertical Menu item
    public static function isActiveVerMenuItem($item, $page, $rec = 0)
    {

        if (isset($item['redirect']) && $item['redirect'] === true) {
            return false;
        }

        self::checkRecursion($rec);

        if (isset($item['page']) && trim($item['page'],'/') == trim($page,'/')) {
            return true;
        }

        if (is_array($item)) {
            foreach ($item as $each) {
                if (self::isActiveVerMenuItem($each, $page, $rec++)) {
                    return true;
                }
            }
        }

        return false;
    }



    // Checks recursion depth
    public static function checkRecursion($rec, $max = 10000)
    {
        if ($rec > $max) {
            echo "Too many items!!!";
            exit();
        }
    }

    public static function checkPermission($item)
    {
        $permission=false;
        if(isset($item['permission']) && $item['permission']!='')
        {
            $permission_keys = explode(',',$item['permission']);
            $permission_keys=array_diff($permission_keys, [null]);
            foreach($permission_keys as $permission_key)
            {
                if(!in_array($permission_key,self::$ignore_permission))
                {
                    $permission=Gate::allows($permission_key.'-view');
                }
                else
                {
                    $permission=true;
                }

                if($permission)
                {
                    return true;
                }
            }
            return false;

        }
        else
        {
            return true;
        }

    }

    // Render icon or bullet
    public static function renderIcon($icon)
    {
        echo '<i class="menu-icon ' . $icon . '"></i>';
    }

    public static function renderDragDropMenus($all_menus,$menus)
    {
        echo '<ol class="dd-list">';



        foreach($menus as $menu)
        {
            $active_class=$menu->is_active? "success":"danger";
            $active_title=$menu->is_active? "active":"inactive";

            echo '<li class="dd-item" data-id="' . $menu->id . '">
                        <div class="dd-handle bg-light-primary rounded">
                            <div class="dd-item-inner d-flex align-items-center justify-content-between">
                                <div class="dd-item-text">
                                    <span class="svg-icon menu-icon svg-icon-danger mr-5">
                                        <i class="lni lni-layout"></i>
                                    </span>'
                                    . $menu->title .
                                '</div>
                                <div class="dd-item-toolbar d-flex gap-3 align-items-center">
                                    <span class="badge badge-'.$active_class.'">'.$active_title.'</span>
                                    <ul class="trk-action__list dd-nodrag">
                                        <li class="trk-action"><a class="trk-action__item trk-action__item--warning" href="' . route('admin.admin-menus.edit', $menu->id) . '"><i
                                                class="lni lni-pencil-alt"></i></a>
                                        </li>
                                        <li class="trk-action">
                                            <a onclick="deleteCrudItem(\'' . route('admin.admin-menus.destroy', $menu->id) . '\')" class="trk-action__item trk-action__item--danger">
                                                <i class="lni lni-trash-can"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>';

            if(isset($all_menus[$menu->id]))
            {
                $sub_menus=$all_menus[$menu->id];


                self::renderDragDropMenus($all_menus,$sub_menus);
                
            }
            

            echo '</li>';
        }

        echo '</ol>';    

        
    }

    public static function updateMenuHeader($data)
    {
        $starting_string = "<?php return ";
        $ending_string = ";";
        $header_top_shortcuts = $data->header_top_shortcuts;
        $quick_actions = $data->quick_actions;

        $return_data = [
            'items' => [
                [
                    'title' => 'Dashboard',
                    'root' => true,
                    'page' => '/admin/dashboard',
                    'new-tab' => false,
                ],

                [
                    'title' => 'Shortcuts',
                    'root' => true,
                    'toggle' => 'click',
                    'submenu' => [
                        'type' => 'classic',
                        'alignment' => 'left',
                        'items' => [
                            [
                                'title' => 'Users',
                                'page' => '/admin/users',
                                'new-tab' => false,
                                'icon' => 'fa-user',

                            ],

                            [
                                'title' => 'Admins',
                                'page' => '/admin/admins',
                                'new-tab' => false,
                                'icon' => 'fa-user',

                            ],
                        ]
                    ]
                ],
                [
                    'title' => 'Profile',
                    'root' => true,
                    'page' => '/admin/profile',
                    'new-tab' => false,
                ],

                [
                    'title' => 'Settings',
                    'root' => true,
                    'page' => '/admin/settings',
                    'new-tab' => false,
                ],


            ],
            'quick_actions' => [],

        ];
        $return_data['items'][1]['submenu']['items'] = $header_top_shortcuts;
        $return_data['quick_actions'] = $quick_actions;
        $menu_header_file = fopen(base_path("config/menu_header.php"), 'w');
        fwrite($menu_header_file, $starting_string . var_export($return_data, true) . $ending_string);
        Artisan::call('config:cache');
        Artisan::call('optimize:clear');
        return true;
    }
    public static function updateLeftSidebar($data)
    {
        $starting_string = "<?php return ";
        $ending_string = ";";
        $left_sidebar_menus_file = fopen(base_path("config/left_sidebar_menus.php"), 'w');
        fwrite($left_sidebar_menus_file, $starting_string . var_export($data, true) . $ending_string);
        Artisan::call('config:cache');
        Artisan::call('optimize:clear');

        return true;
    }

}
