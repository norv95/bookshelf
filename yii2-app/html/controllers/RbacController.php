<?php

namespace app\controllers;

class RbacController extends \yii\web\Controller
{
    public function actionIndex()
    {

        return $this->render('index');
    }

    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll(); // Осторожно! Удаляет все роли и права

        // Создание ролей
        $guest = $auth->createRole('guest');
        $user = $auth->createRole('user');

        // Добавление ролей
        $auth->add($guest);
        $auth->add($user);

        // Наследование иерархии
        $auth->addChild($user, $guest);

        // Создание разрешений (permissions)
        $viewProfile = $auth->createPermission('viewProfile');
        $editProfile = $auth->createPermission('editProfile');
        $manageUsers = $auth->createPermission('manageUsers');

        $auth->add($viewProfile);
        $auth->add($editProfile);
        $auth->add($manageUsers);

        // Назначение разрешений ролям
        $auth->addChild($user, $viewProfile);
        $auth->addChild($user, $editProfile);

        echo "RBAC инициализирован!\n";
    }
}
