<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model martynchuk\yii2tree\models\Category */

$this->title = Yii::t('category', 'Update Category');
$this->params['breadcrumbs'][] = ['label' => Yii::t('category', 'Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
