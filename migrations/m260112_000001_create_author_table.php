<?php

use yii\db\Migration;

class m260112_000001_create_author_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string(255)->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%author}}');
    }
}
