<?php

use martynchuk\yii2tree\models\Category;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model Category */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="category-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'slug')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <?= $form->field($model, 'is_active')->dropDownList(Category::getActiveList()) ?>

    <?php if (!$model->isNewRecord && $model->isRootNode()): ?>
        <p class="help-block"><?= Html::encode(Yii::t('category', 'Root category cannot be moved.')) ?></p>
    <?php else: ?>
        <?= $form->field($model, 'parent_id')->dropDownList(
            Category::getDropdownList($model->isNewRecord ? null : $model->id)
        ) ?>
    <?php endif ?>

    <div class="form-group">
        <?= Html::submitButton(
            $model->isNewRecord ? Yii::t('category', 'Save') : Yii::t('category', 'Update'),
            ['class' => 'btn btn-success']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
