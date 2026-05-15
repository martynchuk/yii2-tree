<?php

namespace martynchuk\yii2tree\models;

use creocoder\nestedsets\NestedSetsBehavior;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Category tree node (nested sets)
 *
 * @property int $id
 * @property string $name
 * @property string|null $slug
 * @property string|null $description
 * @property int $is_active
 * @property int $tree
 * @property int $lft
 * @property int $rgt
 * @property int $depth
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $parent_id
 *
 * @property Category[] $children
 * @property Category|null $parent
 *
 * @author Yurii Martynchuk <yura@martynchuk.com>
 */
class Category extends ActiveRecord
{
    /**
     * @var int|null virtual parent for forms
     */
    public $parent_id;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'tree' => [
                'class' => NestedSetsBehavior::class,
                'treeAttribute' => 'tree',
            ],
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function transactions()
    {
        return [
            self::SCENARIO_DEFAULT => self::OP_ALL,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 255],
            [['slug'], 'unique'],
            [['description'], 'string'],
            [['is_active', 'parent_id', 'tree'], 'integer'],
            [['is_active'], 'in', 'range' => [0, 1]],
            [['parent_id'], 'validateParent'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('category', 'ID'),
            'name' => Yii::t('category', 'Name'),
            'slug' => Yii::t('category', 'Slug'),
            'description' => Yii::t('category', 'Description'),
            'is_active' => Yii::t('category', 'Active'),
            'parent_id' => Yii::t('category', 'Parent'),
            'tree' => Yii::t('category', 'Tree'),
            'depth' => Yii::t('category', 'Depth'),
            'created_at' => Yii::t('category', 'Created At'),
            'updated_at' => Yii::t('category', 'Updated At'),
        ];
    }

    /**
     * Validate parent selection
     *
     * @param string $attribute
     */
    public function validateParent($attribute)
    {
        if ($this->parent_id === null || $this->parent_id === '') {
            $this->addError($attribute, Yii::t('category', 'Parent category is required.'));
            return;
        }

        $parent = static::findOne($this->parent_id);
        if ($parent === null) {
            $this->addError($attribute, Yii::t('category', 'Parent category not found.'));
            return;
        }

        if (!$this->isNewRecord && (int) $this->parent_id === (int) $this->id) {
            $this->addError($attribute, Yii::t('category', 'Category cannot be its own parent.'));
            return;
        }

        if (!$this->isNewRecord && $parent->isChildOf($this)) {
            $this->addError($attribute, Yii::t('category', 'Cannot move category into its descendant.'));
        }
    }

    /**
     * Whether this node is the tree root
     *
     * @return bool
     */
    public function isRootNode()
    {
        return (int) $this->depth === 0;
    }

    /**
     * Indented name for dropdowns
     *
     * @return string
     */
    public function getIndentedName()
    {
        return str_repeat('— ', max(0, (int) $this->depth)) . $this->name;
    }

    /**
     * Parent category
     *
     * @return Category|null
     */
    public function getParentNode()
    {
        if ($this->isRootNode()) {
            return null;
        }

        return static::find()
            ->andWhere(['tree' => $this->tree])
            ->andWhere(['<', 'lft', $this->lft])
            ->andWhere(['>', 'rgt', $this->rgt])
            ->orderBy(['lft' => SORT_DESC])
            ->one();
    }

    /**
     * Fill virtual parent_id from tree position
     */
    public function loadParentId()
    {
        $parent = $this->getParentNode();
        $this->parent_id = $parent ? $parent->id : null;
    }

    /**
     * Dropdown list of categories for parent selection
     *
     * @param int|null $excludeId exclude node and its descendants
     * @return array
     */
    public static function getDropdownList($excludeId = null)
    {
        $query = static::find()->orderBy(['tree' => SORT_ASC, 'lft' => SORT_ASC]);
        $items = [];

        foreach ($query->all() as $category) {
            /** @var Category $category */
            if ($excludeId !== null && static::shouldExclude($category, $excludeId)) {
                continue;
            }
            $items[$category->id] = $category->getIndentedName();
        }

        return $items;
    }

    /**
     * @param Category $category
     * @param int $excludeId
     * @return bool
     */
    protected static function shouldExclude(Category $category, $excludeId)
    {
        if ((int) $category->id === (int) $excludeId) {
            return true;
        }

        $excluded = static::findOne($excludeId);
        if ($excluded === null) {
            return false;
        }

        return $category->isChildOf($excluded);
    }

    /**
     * Active status labels
     *
     * @return array
     */
    public static function getActiveList()
    {
        return [
            1 => Yii::t('category', 'Yes'),
            0 => Yii::t('category', 'No'),
        ];
    }

    /**
     * Whether target is inside this node's subtree
     *
     * @param Category $target
     * @return bool
     */
    public function containsNode(Category $target)
    {
        if ((int) $this->id === (int) $target->id) {
            return true;
        }

        return $target->isChildOf($this);
    }
}
