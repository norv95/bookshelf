<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = \Yii::$app->authManager;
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

        echo "Success\n";
    }
}
