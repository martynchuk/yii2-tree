<?php

use martynchuk\yii2tree\models\Category;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model Category */

$children = $model->children(1)->all();
$isRoot = $model->isRootNode();
?>
<li class="dd-item" data-id="<?= (int) $model->id ?>"<?= $isRoot ? ' data-root="1"' : '' ?>>
    <div class="dd-handle">
        <span class="category-name"><?= Html::encode($model->name) ?></span>
        <?php if (!$model->is_active): ?>
            <span class="label label-default"><?= Yii::t('category', 'No') ?></span>
        <?php endif ?>
        <span class="category-actions">
            <?= Html::a(Yii::t('category', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-xs btn-primary']) ?>
            <?php if (!$isRoot): ?>
                <?= Html::a(Yii::t('category', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-xs btn-danger',
                    'data' => [
                        'confirm' => Yii::t('category', 'Are you sure you want to delete this category?'),
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif ?>
        </span>
    </div>
    <?php if (!empty($children)): ?>
        <ol class="dd-list">
            <?php foreach ($children as $child): ?>
                <?= $this->render('_item', ['model' => $child]) ?>
            <?php endforeach ?>
        </ol>
    <?php endif ?>
</li>
