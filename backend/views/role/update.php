<?php
use yii\helpers\Html;

$this->title = 'Manage Permissions for Role: ' . $role->name;
?>
<div class="role-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::beginForm() ?>
        <div class="mb-3">
            <label class="form-label">Role Description</label>
            <?= Html::textInput('description', $role->description, ['class' => 'form-control']) ?>
        </div>

        <div class="mb-3">
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('.route-cb').forEach(c => c.checked = true)">Select All</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('.route-cb').forEach(c => c.checked = false)">Clear All</button>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th width="200">Module / Controller</th>
                    <th>Permissions (Action / Route)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($availableRoutes as $controller => $routes): ?>
                    <tr>
                        <td><strong><?= strtoupper(Html::encode($controller)) ?></strong></td>
                        <td>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($routes as $route): ?>
                                    <label class="form-check-label">
                                        <input type="checkbox"
                                               class="form-check-input route-cb"
                                               name="routes[]"
                                               value="<?= Html::encode($route) ?>"
                                               <?= in_array($route, $assignedPermissions) ? 'checked' : '' ?>>
                                        <?= Html::encode(explode('/', $route)[1]) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?= Html::submitButton('Save Permissions', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Back', ['index'], ['class' => 'btn btn-secondary']) ?>
    <?= Html::endForm() ?>
</div>
