<?php

use App\Http\Controllers\User\GmailController;
use App\Http\Controllers\User\AuthControlller;
use App\Http\Controllers\User\IncomeController;
use App\Http\Controllers\User\IndexController;
use App\Http\Controllers\User\PlanController;
use App\Http\Controllers\User\ProfessionController;
use App\Http\Controllers\User\paymentModeController;
use App\Http\Controllers\User\LeadController;
use App\Http\Controllers\User\EmailTemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('user/login');
});

// User Route Here 
Route::controller(AuthControlller::class)->prefix('user')->group(function () {
    Route::get('login', 'index')->name('login');
    Route::post('login', 'login')->name('user.login');
    Route::get('profile', 'profile')->name('profile');
});

Route::middleware('web', 'auth')->group(function () {
    Route::controller(IndexController::class)->prefix('user')->group(function () {
        Route::get('dashboard', 'index')->name('user.dashboard');
        Route::get('users', 'users')->name('all.users');
        Route::post('logout', 'logout')->name('logout');
    });
    
    Route::controller(LeadController::class)->group(function () {
        Route::get('abstracts', 'index')->name('abstract.index');
        Route::get('lead/add', 'addlead')->name('lead.add');
        Route::post('lead/add', 'createLead')->name('create.lead');
        Route::get('register', 'regIndex')->name('register.index');
        Route::get('lead/edit/{id}', 'leadEdit')->name('lead/edit');
        Route::post('lead/update/{id}', 'leadUpdate')->name('lead.update');
        Route::get('lead/delete/{id}', 'leadDelete')->name('lead/delete');
        Route::get('lead/view/{id}', 'leadView')->name('lead/view');
        
        Route::get('abstract-form/{lead}', 'showAbstract');
        Route::get('registration-form/{lead}', 'showRegistration');
    });
    
    Route::controller(EmailTemplateController::class)->group(function (){
        Route::get('email/template/add', 'emailTemplateAdd')->name('create_email_template');
        Route::get('abstract/templates', 'abstractTemplate')->name('abstract.templates');
        Route::get('regitser/templates', 'regitserTemplates')->name('register.templates');
        Route::post('email/templates/store', 'storeEmailTemplate')->name('create.email_template');
        Route::get('email/template/view/{id}', 'emailTemplateView')->name('emailTemplate.view');
        Route::get('email/template/edit/{id}', 'emailTemplateEdit')->name('emailTemplate.edit');
        Route::post('email/template/update/{id}', 'emailTemplateUpdate')->name('email_template.update');
        Route::get('email/template/delete/{id}', 'emailTemplateDelete')->name('emailTemplate.delete');
    });
});

Route::controller(LeadController::class)->group(function () {
    Route::get('abstract-form/{lead}', 'showAbstract');
    Route::get('registration-form/{lead}', 'showRegistration');
});

Route::controller(GmailController::class)->group(function () {
    Route::get('connect/gmail', 'connect')->name('connect.gmail');
    Route::get('callback/gmail', 'callback');
    Route::get('gmail/messages', 'listMessages')->name('listMessages');
    Route::get('gmail/message/{id}', 'showMessage')->name('gmail.message.show');
    Route::get('/gmail/search', [GmailController::class, 'search'])->name('gmail.search');
    Route::get('gmail/inbox', 'inbox')->name('gmail.inbox');
});
