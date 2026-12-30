<?php

namespace frontend\tests\unit\models;

use common\fixtures\UserFixture;
use common\models\User;
use common\rbac\AuthItem;
use frontend\models\SignupForm;
use Yii;

class SignupFormTest extends \Codeception\Test\Unit
{
    /**
     * @var \frontend\tests\UnitTester
     */
    protected $tester;

    public function _before(): void
    {
        $this->tester->haveFixtures([
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
        ]);
    }

    public function testCorrectSignupCreatesPublicInactiveUserWithoutBackendRole(): void
    {
        $model = new SignupForm([
            'username' => 'some_username',
            'email' => 'some_email@example.com',
            'password' => 'some_password',
        ]);

        verify($model->signup())->notEmpty();

        /** @var User $user */
        $user = $this->tester->grabRecord(User::class, [
            'username' => 'some_username',
            'email' => 'some_email@example.com',
            'status' => User::STATUS_INACTIVE,
        ]);

        verify($user)->notNull();
        verify(Yii::$app->authManager->checkAccess($user->id, AuthItem::PERM_ACCESS_BACKEND))->false();

        $this->tester->seeEmailIsSent();
        $mail = $this->tester->grabLastSentEmail();

        verify($mail)->instanceOf('yii\mail\MessageInterface');
        verify($mail->getTo())->arrayHasKey('some_email@example.com');
        verify($mail->getFrom())->arrayHasKey(Yii::$app->params['supportEmail']);
        verify($mail->getSubject())->equals('Registro de cuenta en ' . Yii::$app->name);
        verify($mail->toString())->stringContainsString($user->verification_token);
    }

    public function testNotCorrectSignup(): void
    {
        $model = new SignupForm([
            'username' => 'troy.becker',
            'email' => 'nicolas.dianna@hotmail.com',
            'password' => 'some_password',
        ]);

        verify($model->signup())->empty();
        verify($model->getErrors('username'))->notEmpty();
        verify($model->getErrors('email'))->notEmpty();

        verify($model->getFirstError('username'))
            ->equals('Este nombre de usuario ya está en uso.');
        verify($model->getFirstError('email'))
            ->equals('Este correo electrónico ya está registrado.');
    }
}
