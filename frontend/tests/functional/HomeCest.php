<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;

class HomeCest
{
    public function checkOpen(FunctionalTester $I)
    {
        $I->amOnRoute('site/index');
        $I->see('Plantilla Avanzada Yii2 RBAC ES');
        $I->seeLink('Acerca de');
        $I->click('Acerca de');
        $I->see('This is the About page.');
    }
}
