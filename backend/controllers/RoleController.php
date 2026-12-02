<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use backend\components\RbacHelper;
use common\models\User;

class RoleController extends Controller
{
    // Daftar semua Role & User Assignment
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();
        $users = User::find()->all();

        return $this->render('index', [
            'roles' => $roles,
            'users' => $users,
            'auth' => $auth,
        ]);
    }

    // Buat Role Baru
    public function actionCreate()
    {
        if (Yii::$app->request->isPost) {
            $name = trim(Yii::$app->request->post('name'));
            $description = trim(Yii::$app->request->post('description'));

            $auth = Yii::$app->authManager;
            if ($name && !$auth->getRole($name)) {
                $role = $auth->createRole($name);
                $role->description = $description;
                $auth->add($role);

                Yii::$app->session->setFlash('success', "Role '{$name}' berhasil dibuat.");
                return $this->redirect(['update', 'name' => $name]);
            }
            Yii::$app->session->setFlash('error', 'Nama role kosong atau sudah ada.');
        }

        return $this->render('create');
    }

    // Atur Matriks Checkbox Hak Akses per Role
    public function actionUpdate($name)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($name);
        if (!$role) {
            throw new NotFoundHttpException('Role tidak ditemukan.');
        }

        if (Yii::$app->request->isPost) {
            $selectedRoutes = Yii::$app->request->post('routes', []);
            $role->description = Yii::$app->request->post('description', $role->description);
            $auth->update($name, $role);

            // Reset semua child permission milik role ini lalu isi ulang sesuai centangan
            $auth->removeChildren($role);

            foreach ($selectedRoutes as $route) {
                $permission = $auth->getPermission($route);
                if (!$permission) {
                    $permission = $auth->createPermission($route);
                    $auth->add($permission);
                }
                $auth->addChild($role, $permission);
            }

            Yii::$app->session->setFlash('success', "Hak akses role '{$name}' berhasil diperbarui.");
            return $this->refresh();
        }

        $availableRoutes = RbacHelper::getAvailableRoutes();
        $assignedPermissions = array_keys($auth->getPermissionsByRole($name));

        return $this->render('update', [
            'role' => $role,
            'availableRoutes' => $availableRoutes,
            'assignedPermissions' => $assignedPermissions,
        ]);
    }

    // Hapus Role
    public function actionDelete($name)
    {
        if (Yii::$app->request->isPost && $name !== 'admin') {
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($name);
            if ($role) {
                $auth->remove($role);
                Yii::$app->session->setFlash('success', "Role '{$name}' dihapus.");
            }
        }
        return $this->redirect(['index']);
    }

    // Ubah Role milik User
    public function actionAssignUser()
    {
        if (Yii::$app->request->isPost) {
            $userId = Yii::$app->request->post('user_id');
            $roleName = Yii::$app->request->post('role_name');

            $auth = Yii::$app->authManager;
            $auth->revokeAll($userId);

            if ($roleName) {
                $role = $auth->getRole($roleName);
                if ($role) {
                    $auth->assign($role, $userId);
                }
            }
            Yii::$app->session->setFlash('success', 'Role user berhasil diperbarui.');
        }
        return $this->redirect(['index']);
    }
}
