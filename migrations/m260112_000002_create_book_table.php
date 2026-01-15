<?php

use yii\db\Migration;

class m260112_000002_create_book_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->integer()->notNull(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(32)->notNull(),
            'cover_path' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx_book_year', '{{%book}}', ['year']);
        $this->createIndex('uidx_book_isbn', '{{%book}}', ['isbn'], true);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%book}}');
    }
}
