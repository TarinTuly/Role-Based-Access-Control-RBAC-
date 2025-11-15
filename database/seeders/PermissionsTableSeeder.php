<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        $permissions=[

            
            [
                'id' => 1,
                'name' => 'admin-view',
                'guard_name' => 'admin',
            ],

            [
                'id' => 2,
                'name' => 'admin-create',
                'guard_name' => 'admin',
            ],

            [
                'id' => 3,
                'name' => 'admin-update',
                'guard_name' => 'admin',
            ],

            [
                'id' => 4,
                'name' => 'admin-delete',
                'guard_name' => 'admin',
            ],

            [
                'id' => 5,
                'name' => 'user-view',
                'guard_name' => 'admin',
            ],

            [
                'id' => 6,
                'name' => 'user-create',
                'guard_name' => 'admin',
            ],

            [
                'id' => 7,
                'name' => 'user-update',
                'guard_name' => 'admin',
            ],

            [
                'id' => 8,
                'name' => 'user-delete',
                'guard_name' => 'admin',
            ],

            [
                'id' => 9,
                'name' => 'role-view',
                'guard_name' => 'admin',
            ],

            [
                'id' => 10,
                'name' => 'role-create',
                'guard_name' => 'admin',
            ],

            [
                'id' => 11,
                'name' => 'role-update',
                'guard_name' => 'admin',
            ],

            [
                'id' => 12,
                'name' => 'role-delete',
                'guard_name' => 'admin',
            ],

            [
                'id' => 13,
                'name' => 'admin-menu-view',
                'guard_name' => 'admin',
            ],

            [
                'id' => 14,
                'name' => 'admin-menu-create',
                'guard_name' => 'admin',
            ],

            [
                'id' => 15,
                'name' => 'admin-menu-update',
                'guard_name' => 'admin',
            ],

            [
                'id' => 16,
                'name' => 'admin-menu-delete',
                'guard_name' => 'admin',
            ],

            [
                'id' => 17,
                'name' => 'setting-view',
                'guard_name' => 'admin',
            ],

            [
                'id' => 18,
                'name' => 'setting-create',
                'guard_name' => 'admin',
            ],

            [
                'id' => 19,
                'name' => 'setting-update',
                'guard_name' => 'admin',
            ],

            [
                'id' => 20,
                'name' => 'setting-delete',
                'guard_name' => 'admin',
            ],
            // [
            //     'id' => 21,
            //     'name' => 'file-manager-create',
            //     'guard_name' => 'admin',
            // ],
            // [
            //     'id' => 22,
            //     'name' => 'file-manager-view',
            //     'guard_name' => 'admin',
            // ],
            // [
            //     'id' => 23,
            //     'name' => 'file-manager-update',
            //     'guard_name' => 'admin',
            // ],
            // [
            //     'id' => 24,
            //     'name' => 'file-manager-delete',
            //     'guard_name' => 'admin',
            // ],

            
        [
                'name' => 'doctor-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'slot-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'slot-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'slot-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'slot-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'disease-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'disease-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'disease-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'disease-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'patient-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'appoinment-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'appoinment-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'appoinment-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'appoinment-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'prescription-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'medicine-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medicine-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medicine-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medicine-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-profile-detail-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-profile-detail-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-profile-detail-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-profile-detail-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'bank-detail-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'bank-detail-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'bank-detail-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'bank-detail-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'medical-category-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-category-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-category-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-category-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'medical-certificate-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-certificate-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-certificate-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-certificate-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'medical-speciality-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-speciality-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-speciality-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'medical-speciality-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'govt-detail-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'govt-detail-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'govt-detail-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'govt-detail-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-bank-detail-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-bank-detail-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-bank-detail-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-bank-detail-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-medical-category-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-category-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-category-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-category-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-medical-certificate-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-certificate-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-certificate-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-certificate-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-medical-speciality-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-speciality-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-speciality-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-medical-speciality-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'doctor-govt-detail-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-govt-detail-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-govt-detail-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'doctor-govt-detail-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'patient-relative-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-relative-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-relative-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'patient-relative-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'prescription-complain-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-complain-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-complain-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-complain-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'diagnosi-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'diagnosi-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'diagnosi-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'diagnosi-delete',
                'guard_name' => 'admin',
            ],
        
        
        [
                'name' => 'prescription-medicine-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-medicine-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-medicine-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-medicine-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'prescription-dygnosi-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-dygnosi-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-dygnosi-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'prescription-dygnosi-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'advice-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'advice-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'advice-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'advice-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'featureflag-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'featureflag-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'featureflag-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'featureflag-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'investigation-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'investigation-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'investigation-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'investigation-delete',
                'guard_name' => 'admin',
            ],
        
        [
                'name' => 'notification-view',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'notification-create',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'notification-update',
                'guard_name' => 'admin',
            ],
        [
                'name' => 'notification-delete',
                'guard_name' => 'admin',
            ],
        
        //permission-seeds


        ];

        foreach($permissions as $permission){

            DB::table('permissions')->insert([
                'name' => $permission['name'],
                'guard_name' => $permission['guard_name'],
            ]);

        }
        
        
        
    }
}