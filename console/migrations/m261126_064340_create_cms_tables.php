<?php

use yii\db\Migration;

class m261126_064340_create_cms_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        // 1. Tabel Category
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(120)->notNull(),
            'slug' => $this->string(140)->notNull()->unique(),
            'description' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // 2. Tabel Post
        $this->createTable('{{%post}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'author_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull()->unique(),
            'excerpt' => $this->text(),
            'content' => 'LONGTEXT NOT NULL',
            'thumbnail' => $this->string(255),
            'status' => $this->string(20)->notNull()->defaultValue('draft'), // draft, published, archived
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
            'published_at' => $this->integer(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-post-category_id', '{{%post}}', 'category_id');
        $this->createIndex('idx-post-author_id', '{{%post}}', 'author_id');
        $this->createIndex('idx-post-status', '{{%post}}', 'status');

        // Foreign key ke category dan user
        $this->addForeignKey(
            'fk-post-category_id',
            '{{%post}}',
            'category_id',
            '{{%category}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-post-author_id',
            '{{%post}}',
            'author_id',
            '{{%user}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        // 3. Tabel Page
        $this->createTable('{{%page}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull()->unique(),
            'content' => 'LONGTEXT NOT NULL',
            'status' => $this->string(20)->notNull()->defaultValue('draft'), // draft, published
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // 4. Tabel Setting
        $this->createTable('{{%setting}}', [
            'id' => $this->primaryKey(),
            'key' => $this->string(100)->notNull()->unique(),
            'value' => $this->text(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        // Data awal setting situs
        $now = time();
        $this->batchInsert('{{%setting}}', ['key', 'value', 'updated_at'], [
            ['site_name', 'CMS Yii2 Advanced', $now],
            ['site_tagline', 'Portal Konten & Berita', $now],
            ['meta_description', 'Website CMS dibangun dengan Yii2 Advanced', $now],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%setting}}');
        $this->dropTable('{{%page}}');

        $this->dropForeignKey('fk-post-author_id', '{{%post}}');
        $this->dropForeignKey('fk-post-category_id', '{{%post}}');
        $this->dropTable('{{%post}}');

        $this->dropTable('{{%category}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261126_064340_create_cms_tables cannot be reverted.\n";

        return false;
    }
    */
}
