<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminMenusTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        $adminMenus = [

            [
                'title'     => 'Dashboard',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 0,
                'is_shortcut' => 0,
                'url'       => '/admin/dashboard',
                'permission'       => '',
                'icon' => 'lni lni-grid-alt',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Profile',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 0,
                'is_shortcut' => 1,
                'url'       => '/admin/profile',
                'permission'       => '',
                'icon' => 'lni lni-user',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Users',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 0,
                'is_shortcut' => 0,
                'url'       => '/admin/users',
                'permission'       => 'user',
                'icon' => 'lni lni-users',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Admin Controls',
                'is_section' => 1,
                'is_separator' => 0,
                'is_quick_action' => 0,
                'is_shortcut' => 0,
                'url'       => '#',
                'permission'       => '',
                'icon'      => '',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Admins',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 0,
                'is_shortcut' => 0,
                'url'       => '/admin/admins',
                'permission'       => 'admin',
                'icon' => 'lni lni-user',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Roles & Permissions',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 1,
                'is_shortcut' => 1,
                'url'       => '/admin/roles',
                'permission'       => 'role',
                'icon' => 'lni lni-protection',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

            [

                'title'     => 'Admin Menu',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 1,
                'is_shortcut' => 1,
                'url'       => '/admin/admin-menus',
                'permission'       => 'admin-menu',
                'icon' => 'lni lni-radio-button',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],
            [

                'title'     => 'Settings',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 1,
                'is_shortcut' => 1,
                'url'       => '/admin/settings',
                'permission'       => 'setting',
                'icon' => 'lni lni-cog',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],
            // [

            //     'title'     => 'File Manager',
            //     'is_section' => 0,
            //     'is_separator' => 0,
            //     'is_quick_action' => 1,
            //     'is_shortcut' => 1,
            //     'url'       => '/admin/file-managers/create',
            //     'permission'       => 'file-manager',
            //     'icon' => 'lni lni-folder',
            //     'is_newtab' => '0',
            //     'bullet'    => 'dot',
            //     'parent_id' => '0',

            // ],

            

            [
            'title' => 'Doctors',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctors',
            'permission' =>'doctor',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Slots',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/slots',
            'permission' =>'slot',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Diseases',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/diseases',
            'permission' =>'disease',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Patients',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/patients',
            'permission' =>'patient',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Appoinments',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/appoinments',
            'permission' =>'appoinment',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Prescriptions',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/prescriptions',
            'permission' =>'prescription',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Medicines',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/medicines',
            'permission' =>'medicine',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Profile Details',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-profile-details',
            'permission' =>'doctor-profile-detail',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Bank Details',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/bank-details',
            'permission' =>'bank-detail',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Medical Categories',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/medical-categories',
            'permission' =>'medical-category',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Medical Certificates',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/medical-certificates',
            'permission' =>'medical-certificate',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Medical Specialities',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/medical-specialities',
            'permission' =>'medical-speciality',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Govt Details',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/govt-details',
            'permission' =>'govt-detail',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Bank Details',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-bank-details',
            'permission' =>'doctor-bank-detail',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Medical Categories',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-medical-category',
            'permission' =>'doctor-medical-category',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Medical Certificates',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-medical-certificates',
            'permission' =>'doctor-medical-certificate',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Medical Specialities',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-medical-specialities',
            'permission' =>'doctor-medical-speciality',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Doctor Govt Details',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/doctor-govt-details',
            'permission' =>'doctor-govt-detail',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Patient Relatives',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/patient-relatives',
            'permission' =>'patient-relative',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Prescription Complains',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/prescription-complains',
            'permission' =>'prescription-complain',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Diagnosis',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/diagnosis',
            'permission' =>'diagnosi',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Complains',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/complains',
            'permission' =>'complain',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Prescription Medicines',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/prescription-medicines',
            'permission' =>'prescription-medicine',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Prescription Dygnosis',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/prescription-dygnosis',
            'permission' =>'prescription-dygnosi',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Advice',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/advices',
            'permission' =>'advice',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Featureflags',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/featureflags',
            'permission' =>'featureflag',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Investigations',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/investigations',
            'permission' =>'investigation',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    [
            'title' => 'Notifications',
            'is_section' => 0,
            'is_quick_action' => 0,
            'is_shortcut' => 0,
            'url' =>'/admin/notifications',
            'permission' =>'notification',
            'icon' => 'fas fa-th-large',
            'is_newtab' => '0',
            'bullet' =>'dot',
            'parent_id' => '0',
          ],
        
    //admin-menu-seeds

            [

                'title'     => 'Logout',
                'is_section' => 0,
                'is_separator' => 0,
                'is_quick_action' => 1,
                'is_shortcut' => 0,
                'url'       => '/admin/logout',
                'permission'       => '',
                'icon' => 'lni lni-share-alt',
                'is_newtab' => '0',
                'bullet'    => 'dot',
                'parent_id' => '0',

            ],

        ];

        foreach ($adminMenus as $adminMenu) {

            DB::table('admin_menus')->insert([
                'title'     => $adminMenu['title'],
                'is_section' => $adminMenu['is_section'],
                'is_shortcut' => $adminMenu['is_shortcut'],
                'is_quick_action' => $adminMenu['is_quick_action'],
                'url'       => $adminMenu['url'],
                'permission'       => $adminMenu['permission'],
                'icon'      => $adminMenu['icon'],
                'is_newtab' => $adminMenu['is_newtab'],
                'bullet'    => $adminMenu['bullet'],
                'parent_id' => $adminMenu['parent_id'],
                'is_active' => 1,

            ]);
        }
    }
}
