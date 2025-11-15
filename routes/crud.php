<?php
        Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => 'auth:admin'], function () {
            
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
            Route::resource('doctors', \App\Http\Controllers\Admin\DoctorController::class);
            Route::resource('slots', \App\Http\Controllers\Admin\SlotController::class);
            Route::resource('diseases', \App\Http\Controllers\Admin\DiseaseController::class);
            Route::resource('patients', \App\Http\Controllers\Admin\PatientController::class);
            Route::resource('appoinments', \App\Http\Controllers\Admin\AppoinmentController::class);
            Route::resource('prescriptions', \App\Http\Controllers\Admin\PrescriptionController::class);
            Route::resource('medicines', \App\Http\Controllers\Admin\MedicineController::class);
            Route::resource('doctor-profile-details', \App\Http\Controllers\Admin\DoctorProfileDetailController::class);
            Route::resource('bank-details', \App\Http\Controllers\Admin\BankDetailController::class);
            Route::resource('medical-categories', \App\Http\Controllers\Admin\MedicalCategoryController::class);
            Route::resource('medical-certificates', \App\Http\Controllers\Admin\MedicalCertificateController::class);
            Route::resource('medical-specialities', \App\Http\Controllers\Admin\MedicalSpecialityController::class);
            Route::resource('govt-details', \App\Http\Controllers\Admin\GovtDetailController::class);
            Route::resource('doctor-bank-details', \App\Http\Controllers\Admin\DoctorBankDetailController::class);
            Route::resource('doctor-medical-category', \App\Http\Controllers\Admin\DoctorMedicalCategoryController::class);
            Route::resource('doctor-medical-certificates', \App\Http\Controllers\Admin\DoctorMedicalCertificateController::class);
            Route::resource('doctor-medical-specialities', \App\Http\Controllers\Admin\DoctorMedicalSpecialityController::class);
            Route::resource('doctor-govt-details', \App\Http\Controllers\Admin\DoctorGovtDetailController::class);
            Route::resource('patient-relatives', \App\Http\Controllers\Admin\PatientRelativeController::class);
            Route::resource('prescription-complains', \App\Http\Controllers\Admin\PrescriptionComplainController::class);
            Route::resource('diagnosis', \App\Http\Controllers\Admin\DiagnosiController::class);
            Route::resource('complains', \App\Http\Controllers\Admin\ComplainController::class);
            Route::resource('prescription-medicines', \App\Http\Controllers\Admin\PrescriptionMedicineController::class);
            Route::resource('prescription-dygnosis', \App\Http\Controllers\Admin\PrescriptionDygnosiController::class);
            Route::resource('advices', \App\Http\Controllers\Admin\AdviceController::class);
            Route::resource('featureflags', \App\Http\Controllers\Admin\FeatureflagController::class);
            Route::resource('investigations', \App\Http\Controllers\Admin\InvestigationController::class);
            Route::resource('notifications', \App\Http\Controllers\Admin\NotificationController::class);
            
        });