<?php

use yii\db\Migration;

/**
 * Creates category table with nested sets columns
 */
class m250515_100000_create_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->null()->unique(),
            'description' => $this->text()->null(),
            'is_active' => $this->smallInteger()->notNull()->defaultValue(1),
            'tree' => $this->integer()->notNull()->defaultValue(1),
            'lft' => $this->integer()->notNull(),
            'rgt' => $this->integer()->notNull(),
            'depth' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-category-tree-lft-rgt', '{{%category}}', ['tree', 'lft', 'rgt']);
        $this->createIndex('idx-category-slug', '{{%category}}', 'slug');

        $time = time();
        $this->insert('{{%category}}', [
            'name' => 'Root',
            'slug' => null,
            'description' => null,
            'is_active' => 1,
            'tree' => 1,
            'lft' => 1,
            'rgt' => 2,
            'depth' => 0,
            'created_at' => $time,
            'updated_at' => $time,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }
}
