<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;

$this->title = 'Role Management & Permissions';
$roleList = ArrayHelper::map($roles, 'name', 'name');
?>

<div class="role-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('+ Create New Role', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <h4>Role List</h4>
    <table class="table table-bordered table-striped mb-5">
        <thead>
            <tr>
                <th>Role Name</th>
                <th>Description</th>
                <th width="220">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($roles as $role): ?>
                <tr>
                    <td><strong><?= Html::encode($role->name) ?></strong></td>
                    <td><?= Html::encode($role->description) ?></td>
                    <td>
                        <?= Html::a('Manage Permissions', ['update', 'name' => $role->name], ['class' => 'btn btn-sm btn-primary']) ?>
                        <?php if ($role->name !== 'admin'): ?>
                            <?= Html::a('Delete', ['delete', 'name' => $role->name], [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => ['method' => 'post', 'confirm' => 'Are you sure you want to delete this role?'],
                            ]) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4>Assign Roles to Users</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Current Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <?php
                $userRoles = array_keys($auth->getRolesByUser($user->id));
                $currentRole = $userRoles[0] ?? '';
                ?>
                <tr>
                    <td><?= Html::encode($user->username) ?></td>
                    <td><?= Html::encode($user->email) ?></td>
                    <td>
                        <?= Html::beginForm(['assign-user'], 'post', ['class' => 'd-flex gap-2']) ?>
                            <?= Html::hiddenInput('user_id', $user->id) ?>
                            <?= Html::dropDownList('role_name', $currentRole, $roleList, [
                                'prompt' => '-- No Role --',
                                'class' => 'form-select form-select-sm w-auto',
                            ]) ?>
                            <?= Html::submitButton('Save', ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        <?= Html::endForm() ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
