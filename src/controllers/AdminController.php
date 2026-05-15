<?php

namespace martynchuk\yii2tree\controllers;

use martynchuk\yii2tree\models\Category;
use martynchuk\yii2tree\Module;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Admin controller for category tree
 *
 * @author Yurii Martynchuk <yura@martynchuk.com>
 */
class AdminController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            /** @var Module $module */
                            $module = $this->module;
                            return $module->checkAdminAccess($action);
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'move' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Tree index with drag-and-drop
     *
     * @return string
     */
    public function actionIndex()
    {
        $roots = Category::find()->roots()->all();

        return $this->render('index', [
            'roots' => $roots,
        ]);
    }

    /**
     * Creates a new category
     *
     * @return string|Response
     */
    public function actionCreate()
    {
        $model = new Category();
        $model->is_active = 1;
        $root = Category::find()->roots()->one();
        $model->parent_id = $root ? $root->id : null;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $parent = $this->findModel($model->parent_id);
            if ($model->appendTo($parent)) {
                Yii::$app->session->setFlash('success', Yii::t('category', 'Category created successfully.'));
                return $this->redirect(['index']);
            }
            Yii::$app->session->setFlash('error', Yii::t('category', 'Failed to create category.'));
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing category
     *
     * @param int $id
     * @return string|Response
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->loadParentId();
        $oldParentId = $model->parent_id;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->isRootNode()) {
                    if (!$model->save(false)) {
                        throw new \RuntimeException('Save failed');
                    }
                } elseif ((int) $model->parent_id !== (int) $oldParentId) {
                    $parent = $this->findModel($model->parent_id);
                    if (!$model->appendTo($parent)) {
                        throw new \RuntimeException('Move failed');
                    }
                } elseif (!$model->save(false)) {
                    throw new \RuntimeException('Save failed');
                }

                $transaction->commit();
                Yii::$app->session->setFlash('success', Yii::t('category', 'Category updated successfully.'));
                return $this->redirect(['index']);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', Yii::t('category', 'Failed to update category.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes a category
     *
     * @param int $id
     * @return Response
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->isRootNode()) {
            Yii::$app->session->setFlash('error', Yii::t('category', 'Root category cannot be deleted.'));
            return $this->redirect(['index']);
        }

        /** @var Module $module */
        $module = $this->module;

        if (!$module->deleteChildren && $model->children(1)->exists()) {
            Yii::$app->session->setFlash('error', Yii::t('category', 'Cannot delete category with children.'));
            return $this->redirect(['index']);
        }

        if ($module->deleteChildren) {
            $model->deleteWithChildren();
        } else {
            $model->delete();
        }

        Yii::$app->session->setFlash('success', Yii::t('category', 'Category deleted successfully.'));
        return $this->redirect(['index']);
    }

    /**
     * Move category via drag-and-drop (AJAX)
     *
     * @return array
     */
    public function actionMove()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $id = (int) Yii::$app->request->post('id');
        $targetId = (int) Yii::$app->request->post('targetId');
        $position = Yii::$app->request->post('position');

        if (!$id || !$targetId || !in_array($position, ['before', 'after', 'child'], true)) {
            return ['success' => false, 'message' => Yii::t('category', 'Invalid move parameters.')];
        }

        $node = $this->findModel($id);
        $target = $this->findModel($targetId);

        if ($node->isRootNode()) {
            return ['success' => false, 'message' => Yii::t('category', 'Root category cannot be moved.')];
        }

        if ($node->containsNode($target)) {
            return ['success' => false, 'message' => Yii::t('category', 'Cannot move category into its descendant.')];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            switch ($position) {
                case 'before':
                    if (!$node->insertBefore($target)) {
                        throw new \RuntimeException('insertBefore failed');
                    }
                    break;
                case 'after':
                    if (!$node->insertAfter($target)) {
                        throw new \RuntimeException('insertAfter failed');
                    }
                    break;
                case 'child':
                    if (!$node->appendTo($target)) {
                        throw new \RuntimeException('appendTo failed');
                    }
                    break;
            }
            $transaction->commit();
            return ['success' => true];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => Yii::t('category', 'Failed to move category.')];
        }
    }

    /**
     * @param int $id
     * @return Category
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = Category::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('category', 'The requested page does not exist.'));
    }
}
