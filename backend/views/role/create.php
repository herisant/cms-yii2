<?php
use yii\helpers\Html;

$this->title = 'Buat Role Baru';
?>
<div class="role-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::beginForm() ?>
        <div class="mb-3">
            <label class="form-label">Nama Role (tanpa spasi, misal: <code>editor</code> atau <code>staff_gudang</code>)</label>
            <?= Html::textInput('name', '', ['class' => 'form-control', 'required' => true]) ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <?= Html::textInput('description', '', ['class' => 'form-control']) ?>
        </div>
        <?= Html::submitButton('Simpan & Lanjut Atur Hak Akses', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Batal', ['index'], ['class' => 'btn btn-secondary']) ?>
    <?= Html::endForm() ?>
</div>
