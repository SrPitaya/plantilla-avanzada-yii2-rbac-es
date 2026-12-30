<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;

class ContactCest
{
    public function _before(FunctionalTester $I)
    {
        $I->amOnRoute('site/contact');
    }

    public function checkContact(FunctionalTester $I)
    {
        $I->see('Contact', 'h1');
    }

    public function checkContactSubmitNoData(FunctionalTester $I)
    {
        $I->submitForm('#contact-form', []);
        $I->see('Contact', 'h1');
        $I->seeValidationError('Name no puede estar vacío.');
        $I->seeValidationError('Email no puede estar vacío.');
        $I->seeValidationError('Subject no puede estar vacío.');
        $I->seeValidationError('Body no puede estar vacío.');
        $I->seeValidationError('El código de verificación es incorrecto.');
    }

    public function checkContactSubmitNotCorrectEmail(FunctionalTester $I)
    {
        $I->submitForm('#contact-form', [
            'ContactForm[name]' => 'tester',
            'ContactForm[email]' => 'tester.email',
            'ContactForm[subject]' => 'test subject',
            'ContactForm[body]' => 'test content',
            'ContactForm[verifyCode]' => 'testme',
        ]);
        $I->seeValidationError('Email no es una dirección de correo válida.');
        $I->dontSeeValidationError('Name no puede estar vacío.');
        $I->dontSeeValidationError('Subject no puede estar vacío.');
        $I->dontSeeValidationError('Body no puede estar vacío.');
        $I->dontSeeValidationError('El código de verificación es incorrecto.');
    }

    public function checkContactSubmitCorrectData(FunctionalTester $I)
    {
        $I->submitForm('#contact-form', [
            'ContactForm[name]' => 'tester',
            'ContactForm[email]' => 'tester@example.com',
            'ContactForm[subject]' => 'test subject',
            'ContactForm[body]' => 'test content',
            'ContactForm[verifyCode]' => 'testme',
        ]);
        $I->seeEmailIsSent();
        $I->see('Thank you for contacting us. We will respond to you as soon as possible.');
    }
}
