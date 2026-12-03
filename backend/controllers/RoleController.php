<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use backend\components\RbacHelper;
use common\models\User;

class RoleController extends Controller
{
    // List all roles and user assignments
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

    // Create a new role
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

                Yii::$app->session->setFlash('success', "Role '{$name}' was created successfully.");
                return $this->redirect(['update', 'name' => $name]);
            }
            Yii::$app->session->setFlash('error', 'The role name is empty or already exists.');
        }

        return $this->render('create');
    }

    // Configure the permissions assigned to a role
    public function actionUpdate($name)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($name);
        if (!$role) {
            throw new NotFoundHttpException('Role not found.');
        }

        if (Yii::$app->request->isPost) {
            $selectedRoutes = Yii::$app->request->post('routes', []);
            $role->description = Yii::$app->request->post('description', $role->description);
            $auth->update($name, $role);

            // Replace the role's permissions with the selected routes
            $auth->removeChildren($role);

            foreach ($selectedRoutes as $route) {
                $permission = $auth->getPermission($route);
                if (!$permission) {
                    $permission = $auth->createPermission($route);
                    $auth->add($permission);
                }
                $auth->addChild($role, $permission);
            }

            Yii::$app->session->setFlash('success', "Permissions for role '{$name}' were updated successfully.");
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

    // Delete a role
    public function actionDelete($name)
    {
        if (Yii::$app->request->isPost && $name !== 'admin') {
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($name);
            if ($role) {
                $auth->remove($role);
                Yii::$app->session->setFlash('success', "Role '{$name}' was deleted.");
            }
        }
        return $this->redirect(['index']);
    }

    // Change a user's role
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
            Yii::$app->session->setFlash('success', "The user's role was updated successfully.");
        }
        return $this->redirect(['index']);
    }
}
