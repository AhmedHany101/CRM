<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthCtrl;

use App\Http\Controllers\Admin\VisitsCtrl;
use App\Http\Controllers\Admin\ClientsCtrl;
use App\Http\Controllers\Admin\AccountsCtrl;
use App\Http\Controllers\Admin\DashboardCtrl;
use App\Http\Controllers\Admin\SettingCtrl;
use App\Http\Controllers\Admin\SystemLogsCtrl;
use App\Http\Controllers\Hr\AdvancesCtrl;
use App\Http\Controllers\Hr\AudienceCtrl;
use App\Http\Controllers\Hr\EmployeeCtrl;
use App\Http\Controllers\Hr\PayrollCtrl;

//404 page
Route::fallback(function () {
    return response()->view('Error.error404', [], 404); // 403 status code for Forbidden

});
//login view
Route::get('/',[AuthCtrl::class,'loginPage'])->name('home');
//login function 
Route::post('/admin/signin',[AuthCtrl::class,'login'])->name('signin');
//logout
Route::get('/logout', [AuthCtrl::class, 'logout'])->name('logout');
Route::post('/clients/filter', [ClientsCtrl::class, 'filterClients'])->name('admin.clients.filter');
Route::post('/clients/filter', [ClientsCtrl::class, 'filterClients'])->name('admin.clients.filter');

//only auth and only admins
Route::group(['middleware' => ['ISADMIN'], 'prefix' => 'admin'], function () {
    //error log 
    Route::get('/error/log/active', [SystemLogsCtrl::class, 'errorLogs'])->name('errorLogs');
    // log active
    Route::get('/log/active', [SystemLogsCtrl::class, 'activityLogs'])->name('activityLogs');
    //login active
    Route::get('/login/active',[SystemLogsCtrl::class,'loginLogs'])->name('loginHistory');
     //add client notice 
    Route::post('/save/client/note',[VisitsCtrl::class,'addClientNotice']);
    //admin dashboard
    Route::get('/dashboard', [DashboardCtrl::class, 'adminDashboard'])->name('admin.dashboard');
    //=====================================================Account Management Administration==================================
    //accounts 
    Route::get('/accounts', [AccountsCtrl::class, 'accounts'])->name('accounts');
    //add-users
    Route::get('/add/users', [AccountsCtrl::class, 'addUsers'])->name('add-users');
    //userInfo
    Route::get('/user/info/{encryptId}', [AccountsCtrl::class, 'userInfo'])->name('user-info');
    //save account
    Route::post('/save/account', [AccountsCtrl::class, 'saveAccount'])->name('saveAccount');
    //edite Account
    Route::post('/edite/account', [AccountsCtrl::class, 'editeAccount'])->name('editeAccount');
    //delete User File
    Route::get('/delete/file/{fileId}', [AccountsCtrl::class, 'deleteFile'])->name('deleteUserFile');
    //delete user
    Route::get('/delete/user/{encryptId}', [AccountsCtrl::class, 'deleteUser']);
    //destroy user
    Route::get('/destroy/user/{encryptId}', [AccountsCtrl::class, 'destroyUser']);
    //trush users
    Route::get('/trush/user', [AccountsCtrl::class, 'userTrush'])->name('trushUser');
    //restore user
    Route::get('/restore/user/{encryptId}', [AccountsCtrl::class, 'restoreUser']);
    
    //=====================================================End Account Management Administration==================================
    //======================================================Clients Management===============================================
    //clients page
    Route::get('/clients', [ClientsCtrl::class, 'clients'])->name('clients');
    //clients page
    Route::get('/add/new/clients', [ClientsCtrl::class, 'addClients'])->name('addClients');
    //save client data 
    Route::post('/save/Client', [ClientsCtrl::class, 'saveClient'])->name('saveClient');
    //client Info
    Route::get('/client/info/{encryptId}', [ClientsCtrl::class, 'clientInfo']);
    //edite Client
    Route::post('/edite/Client', [ClientsCtrl::class, 'editeClient'])->name('editeClient');
    //client delete
    Route::get('/client/delete/{encryptId}', [ClientsCtrl::class, 'deleteClient']);
    //trushed Client
    Route::get('/trushed/client', [ClientsCtrl::class, 'trushedClient'])->name('trushedClient');
    //client restore
    Route::get('/client/restore/{encryptId}', [ClientsCtrl::class, 'restoreClient']);
    //trush client delete
    Route::get('/trush/client/delete/{encryptId}', [ClientsCtrl::class, 'destroyClient']);
    //clietns report
    Route::get('/clients/report/{encryptId}', [ClientsCtrl::class, 'clientReport']);
    //multi delete 
    Route::delete('/delete-selected-users', [ClientsCtrl::class, 'deleteSelectedUsers']);
    //update client Note
    Route::post('/update/client/note',[VisitsCtrl::class,'UpdateClientNote']);
    //client filter
    //=====================================================End Clients Management==================================
    // Route::post('/save-barcode-data', [ClientsCtrl::class, 'store'])->name('saveBarcodeData');
    //=====================================================Support  Management==================================
    //active visits
    Route::get('/active/visits', [VisitsCtrl::class, 'activeVisits'])->name('activeVisits');
    //add-problem-status
    Route::get('/add/problem/status', [VisitsCtrl::class, 'addProblemStatus'])->name('add-problem-status');
    //add Visite
    Route::get('/add/visite',[VisitsCtrl::class, 'addVisite'])->name('addVisite');
    //save visite
    Route::post('/save-visit', [VisitsCtrl::class, 'saveVisit'])->name('saveVisit');
    //delete Visit
    Route::get('/delete/visit/{encryptId}', [VisitsCtrl::class, 'deleteVisit']);
    //edite Visit
    Route::get('/edite/visit/{encryptId}', [VisitsCtrl::class, 'editeVisit']);
    //update visit data
    Route::post('/update/visit', [VisitsCtrl::class, 'updateVisit'])->name('updateVisit');
    //un Active Visits
    Route::get('/unActive/visits', [VisitsCtrl::class, 'unActiveVisits'])->name('unActiveVisits');
    //process filter
    Route::get('/process/filter', [VisitsCtrl::class, 'processFilter'])->name('admin.process.filter');
    //=====================================================End Support  Management==================================
    //=====================================================Setting  Management==================================
    //satments
    Route::get('/setting/statements', [SettingCtrl::class, 'statments'])->name('statements');
    //save satments
    Route::post('/save/statements', [SettingCtrl::class, 'savestatments']);
    //edite statment 
    Route::post('/update/statements/{id}', [SettingCtrl::class, 'updateStatements']);
    //delete statment 
    Route::delete('/client/delete/{id}', [SettingCtrl::class, 'deleteStatement']);
    //classfictions   
    Route::get('/classfication', [SettingCtrl::class, 'classfications'])->name('classfications');
    //update classification
    Route::post('/update/classification', [SettingCtrl::class, 'updateClassification']);
    //=====================================================End Setting  Management==================================
    //add new status to the 
    Route::post('/save/visit/status', [VisitsCtrl::class, 'addVisitStatus']);
    //status reports
    Route::get('/status/report/{encryptId}', [VisitsCtrl::class, 'statusReport']);
    //edite Visit Status
    Route::post('/update/status/visit', [VisitsCtrl::class, 'editeVisitStatus']);
    //status delete
    Route::get('/status/delete/{encryptId}', [VisitsCtrl::class, 'deleteStatus']);
    //=====================================================End Setting  Management==================================
    //=====================================================User Profile Management=========================================
    //User profile
    Route::get('/user/profile', [AuthCtrl::class, 'userProfile']);
    //update Profile
    Route::post('/update/profile', [AuthCtrl::class, 'updateProfile'])->name('updateProfile');
    //=====================================================End User Profile Management=========================================
    //add client notice 
    Route::post('/save/client/note',[VisitsCtrl::class,'addClientNotice']);
});
Route::group(['middleware' => ['ISSUPPORT'], 'prefix' => 'support'], function () {
    Route::get('/dashboard', [DashboardCtrl::class, 'supportDashboard'])->name('support.dashboard');
    //======================================================Clients Management===============================================
    //clients page
    Route::get('/clients',[ClientsCtrl::class,'clients'])->name('support.clients');
    //clients page
    Route::get('/add/new/clients',[ClientsCtrl::class,'addClients'])->name('support.addClients');
    //save client data 
    Route::post('/save/Client',[ClientsCtrl::class,'saveClient'])->name('support.saveClient');
    //client Info
    Route::get('/client/info/{encryptId}', [ClientsCtrl::class, 'clientInfo']);
    //edite Client
    Route::post('/edite/Client', [ClientsCtrl::class, 'editeClient'])->name('support.editeClient');
    //client delete
    Route::get('/client/delete/{encryptId}', [ClientsCtrl::class, 'deleteClient']);
    //trushed Client
    Route::get('/trushed/client', [ClientsCtrl::class, 'trushedClient'])->name('support.trushedClient');
    //client restore
    Route::get('/client/restore/{encryptId}', [ClientsCtrl::class, 'restoreClient']);
    //trush client delete
    Route::get('/trush/client/delete/{encryptId}', [ClientsCtrl::class, 'destroyClient']);
    //clietns report
    Route::get('/clients/report/{encryptId}', [ClientsCtrl::class, 'clientReport']);
    //multiy delete 
    Route::delete('/delete-selected-users', [ClientsCtrl::class, 'deleteSelectedUsers']);
    //client filter
    //=====================================================End Clients Management==========================================================
    //=====================================================Support  Management==================================
    //active visits
    Route::get('/active/visits', [VisitsCtrl::class, 'activeVisits'])->name('support.activeVisits');
    //add new status to the 
    Route::post('/save/visit/status', [VisitsCtrl::class, 'addVisitStatus']);
    //status reports
    Route::get('/status/report/{encryptId}', [VisitsCtrl::class, 'statusReport']);
    //edite Visit Status
    Route::post('/update/status/visit', [VisitsCtrl::class, 'editeVisitStatus']);
    //status delete
    Route::get('/status/delete/{encryptId}', [VisitsCtrl::class, 'deleteStatus']);
    //add Visite
    Route::get('/add/visite',[VisitsCtrl::class, 'addVisite'])->name('support.addVisite');
    //save visite
    Route::post('/save-visit', [VisitsCtrl::class, 'saveVisit'])->name('support.saveVisit');
    //delete Visit
    Route::get('/delete/visit/{encryptId}', [VisitsCtrl::class, 'deleteVisit']);
    //edite Visit
    Route::get('/edite/visit/{encryptId}', [VisitsCtrl::class, 'editeVisit']);
    //update visit data
    Route::post('/update/visit', [VisitsCtrl::class, 'updateVisit'])->name('support.updateVisit');
    //un Active Visits
    Route::get('/unActive/visits', [VisitsCtrl::class, 'unActiveVisits'])->name('support.unActiveVisits');
    //process filter
    Route::get('/process/filter', [VisitsCtrl::class, 'processFilter'])->name('support.admin.process.filter');
    //add client notice 
    Route::post('/save/client/note',[VisitsCtrl::class,'addClientNotice']);
        //update client Note
        Route::post('/update/client/note',[VisitsCtrl::class,'UpdateClientNote']);
    //=====================================================End Support  Management==================================
    //User profile
    Route::get('/user/profile', [AuthCtrl::class, 'userProfile']);
    //update Profile
    Route::post('/update/profile', [AuthCtrl::class, 'updateProfile'])->name('support.updateProfile');
});
//only admin Hr
Route::group(['middleware' => ['ISADMIN'], 'prefix' => 'admin'], function () {
    //================================================employee=====================================
        //employee page 
        Route::get('/employes',[EmployeeCtrl::class,'employee'])->name('employes');
        //add employee page 
        Route::get('/add/employee',[EmployeeCtrl::class,'addEmployee'])->name('addEmployee');
        //employee page 
        Route::get('/edite/employes/{encryptId}',[EmployeeCtrl::class,'editeEmployee']);
        //save employee
        Route::post('/save/employee',[EmployeeCtrl::class,'saveEmployee'])->name('saveEmployee');
        //employee data
        Route::get('/employee/data/{encryptId}',[EmployeeCtrl::class,'employeeData']);
        //delete file
        Route::get('/delete/employee/file/{id}', [EmployeeCtrl::class, 'deleteFiles']);
        //save employee
        Route::post('/update/employee', [EmployeeCtrl::class, 'updateEmployee'])->name('updateEmployee');
        ///employee delete
        Route::get('/employee/delete/{encryptId}',[EmployeeCtrl::class,'deleteEmployee']);
        //barcode For employees
        Route::get('/employee/barcode',[EmployeeCtrl::class,'barcodes'])->name('barcodes');
        //qr code For employees
        Route::get('/employee/qrCdoe',[EmployeeCtrl::class,'qrCdoe'])->name('qrCdoe');
        //generate new qr codes
        Route::get('/generate/qr',[EmployeeCtrl::class,'generateQRCodes'])->name('generate.qr');
         //generate new bar codes
         Route::get('/generate/barcode',[EmployeeCtrl::class,'generateBarcodes'])->name('generate.barcode');

    //================================================end employee=====================================



    //===============================================audience==============================
        //this Month Atudiences
        Route::get('/this/month/atudiences',[AudienceCtrl::class,'thisMonthAtudiences'])->name('thisMonthAtudiences');
        //atudiences History
        Route::get('/atudience/shistory',[AudienceCtrl::class,'atudiencesHistory'])->name('atudiencesHistory');
    //===========================================end audience==================================


    //============================================audience setting================================
        //atudience Setting page
        Route::get('/atudience/setting',[SettingCtrl::class,'atudienceSetting'])->name('atudienceSetting');
        //update atudiences setting
        Route::post('/update/atudiences/setting',[SettingCtrl::class,'updateAtudiencesSetting']);
    //=========================================End audience setting========================================
    //============================================payroll setting================================
        //atudience Setting page
        Route::get('/payroll/setting',[SettingCtrl::class,'payrollSetting'])->name('payrollSetting');
        //update atudiences setting
        Route::post('/update/payroll/setting',[SettingCtrl::class,'updatePayrollSetting']);
    //=========================================end payroll setting========================================
    //=================================================== advance =======================================
        //add employee advance
        Route::post('/add/employee/advance',[AdvancesCtrl::class,'addAdvance']);
        //edite employee advance
        Route::post('/update/employee/advance',[AdvancesCtrl::class,'updateAdvance']);
        //advance delete
        Route::get('/advance/delete/{encryptId}',[AdvancesCtrl::class,'deleteAdvance']);
    //============================================end advance================================
    //============================================payroll ================================
        //add employee payroll
        Route::post('/save/payroll',[PayrollCtrl::class,'savePayroll']);
        //delete Payroll
        Route::get('/delete/payroll/{encryptId}',[PayrollCtrl::class,'deletePayroll']);
       
    //============================================end payroll================================
});
Route::group(['middleware' => ['ISRECORDER'], 'prefix' => 'recorder'], function () {
    Route::get('/attendance', [AudienceCtrl::class, 'recordeAudience'])->name('recordeAudience');
    Route::post('/qrCode/attendance',[AudienceCtrl::class,'QrAttendance'])->name('QrAttendance');
    Route::post('/barcode/attendance',[AudienceCtrl::class,'recordBarcodeAttendance'])->name('recordBarcodeAttendance');

});
