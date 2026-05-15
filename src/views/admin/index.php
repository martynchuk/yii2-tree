<?php

use martynchuk\yii2tree\assets\TreeAdminAsset;
use martynchuk\yii2tree\models\Category;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $roots Category[] */

$this->title = Yii::t('category', 'Categories');
$this->params['breadcrumbs'][] = $this->title;

TreeAdminAsset::register($this);

$moveUrl = Url::to(['move']);
$csrf = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;

$this->registerJs(<<<JS
window.treeAdminConfig = {
    moveUrl: '{$moveUrl}',
    csrfParam: '{$csrf}',
    csrfToken: '{$csrfToken}'
};
JS
, \yii\web\View::POS_HEAD);
?>
<div class="category-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted"><?= Yii::t('category', 'Drag hint') ?></p>

    <p>
        <?= Html::a(Yii::t('category', 'Create Category'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="dd" id="category-tree">
        <ol class="dd-list">
            <?php foreach ($roots as $root): ?>
                <?= $this->render('_item', ['model' => $root]) ?>
            <?php endforeach ?>
        </ol>
    </div>
</div>
