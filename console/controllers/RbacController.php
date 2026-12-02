<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\User;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll(); // Bersihkan data RBAC lama agar tidak duplikat saat dijalankan ulang

        // 1. Buat Permissions (contoh)
        $manageUsers = $auth->createPermission('manageUsers');
        $manageUsers->description = 'Mengelola data user';
        $auth->add($manageUsers);

        $managePosts = $auth->createPermission('managePosts');
        $managePosts->description = 'Mengelola artikel/konten';
        $auth->add($managePosts);

        // 2. Buat Roles & hubungkan Permission
        $author = $auth->createRole('author');
        $auth->add($author);
        $auth->addChild($author, $managePosts);

        $admin = $auth->createRole('admin');
        $auth->add($admin);
        $auth->addChild($admin, $author);      // Admin mewarisi hak akses Author
        $auth->addChild($admin, $manageUsers); // Admin juga bisa kelola user

        // 3. Buat Dummy Users & Assign Role
        $this->createUserWithRole('admin', 'admin@example.com', 'admin123', $admin);
        $this->createUserWithRole('author1', 'author1@example.com', 'author123', $author);

        $this->stdout("RBAC dan dummy user berhasil di-generate!\n");
        return ExitCode::OK;
    }

    private function createUserWithRole($username, $email, $password, $role)
    {
        $user = User::findOne(['username' => $username]);
        if (!$user) {
            $user = new User();
            $user->username = $username;
            $user->email = $email;
            $user->setPassword($password);
            $user->generateAuthKey();
            $user->status = User::STATUS_ACTIVE;
            $user->save(false);
        }

        $auth = Yii::$app->authManager;
        $auth->assign($role, $user->id);
        $this->stdout("- User '{$username}' (pass: {$password}) -> Role: '{$role->name}'\n");
    }
}
