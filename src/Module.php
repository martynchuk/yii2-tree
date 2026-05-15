<?php

namespace martynchuk\yii2tree;

use Yii;
use yii\base\Module as BaseModule;

/**
 * Category tree module for Yii2
 *
 * @property string $modelNamespace
 * @property string $controllerNamespace
 * @property string $viewPath
 * @property array $modelClasses
 * @property bool $deleteChildren
 * @property callable|null $adminAccess
 *
 * @author Yurii Martynchuk <yura@martynchuk.com>
 */
class Module extends BaseModule
{
    /**
     * @var string the namespace that controller classes are in
     */
    public $controllerNamespace = 'martynchuk\yii2tree\controllers';

    /**
     * @var string the namespace that model classes are in
     */
    public $modelNamespace = 'martynchuk\yii2tree\models';

    /**
     * @var string|null custom view path
     */
    public $viewPath;

    /**
     * @var array model classes
     */
    public $modelClasses = [
        'Category' => 'martynchuk\yii2tree\models\Category',
    ];

    /**
     * @var bool delete node with all descendants
     */
    public $deleteChildren = true;

    /**
     * @var callable|null callback to check admin access: function ($action) : bool
     */
    public $adminAccess;

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        if ($this->viewPath === null) {
            $this->viewPath = '@martynchuk/yii2tree/src/views';
        }

        $this->registerTranslations();
    }

    /**
     * Register translations
     */
    protected function registerTranslations()
    {
        Yii::$app->i18n->translations['category'] = [
            'class' => 'yii\i18n\PhpMessageSource',
            'sourceLanguage' => 'en',
            'basePath' => '@martynchuk/yii2tree/src/messages',
        ];
    }

    /**
     * Get model class
     *
     * @param string $name
     * @return string|null
     */
    public function model($name)
    {
        return isset($this->modelClasses[$name]) ? $this->modelClasses[$name] : null;
    }

    /**
     * Check whether current user can access admin
     *
     * @param \yii\base\Action $action
     * @return bool
     */
    public function checkAdminAccess($action)
    {
        if ($this->adminAccess !== null) {
            return call_user_func($this->adminAccess, $action);
        }

        return Yii::$app->user->can('admin');
    }
}
