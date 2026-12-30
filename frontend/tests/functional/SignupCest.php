<?php

namespace frontend\tests\functional;

use common\models\User;
use frontend\tests\FunctionalTester;

class SignupCest
{
    protected $formId = '#form-signup';

    public function _before(FunctionalTester $I)
    {
        $I->amOnRoute('site/signup');
    }

    public function signupWithEmptyFields(FunctionalTester $I)
    {
        $I->see('Signup', 'h1');
        $I->see('Please fill out the following fields to signup:');
        $I->submitForm($this->formId, []);
        $I->seeValidationError('Usuario no puede estar vacío.');
        $I->seeValidationError('Correo Electrónico no puede estar vacío.');
        $I->seeValidationError('Contraseña no puede estar vacío.');
    }

    public function signupWithWrongEmail(FunctionalTester $I)
    {
        $I->submitForm($this->formId, [
            'SignupForm[username]' => 'tester',
            'SignupForm[email]' => 'ttttt',
            'SignupForm[password]' => 'tester_password',
        ]);
        $I->dontSee('Usuario no puede estar vacío.', '.invalid-feedback');
        $I->dontSee('Contraseña no puede estar vacío.', '.invalid-feedback');
        $I->see('Correo Electrónico no es una dirección de correo válida.', '.invalid-feedback');
    }

    public function signupSuccessfully(FunctionalTester $I)
    {
        $I->submitForm($this->formId, [
            'SignupForm[username]' => 'tester',
            'SignupForm[email]' => 'tester.email@example.com',
            'SignupForm[password]' => 'tester_password',
        ]);

        $I->seeRecord(User::class, [
            'username' => 'tester',
            'email' => 'tester.email@example.com',
            'status' => User::STATUS_INACTIVE,
        ]);

        $I->seeEmailIsSent();
        $I->see('Thank you for registration. Please check your inbox for verification email.');
    }
}
