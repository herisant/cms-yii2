<?php
use yii\helpers\Html;

$this->title = 'Create New Role';
?>
<div class="role-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::beginForm() ?>
        <div class="mb-3">
            <label class="form-label">Role Name (no spaces, e.g., <code>editor</code> or <code>warehouse_staff</code>)</label>
            <?= Html::textInput('name', '', ['class' => 'form-control', 'required' => true]) ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <?= Html::textInput('description', '', ['class' => 'form-control']) ?>
        </div>
        <?= Html::submitButton('Save & Continue to Permissions', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    <?= Html::endForm() ?>
</div>
