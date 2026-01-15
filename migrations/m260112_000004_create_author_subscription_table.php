<?php

use yii\db\Migration;

class m260112_000004_create_author_subscription_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%author_subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk_author_subscription_author',
            '{{%author_subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex(
            'uidx_author_subscription_author_phone',
            '{{%author_subscription}}',
            ['author_id', 'phone'],
            true
        );

        $this->createIndex('idx_author_subscription_author_id', '{{%author_subscription}}', ['author_id']);
        $this->createIndex('idx_author_subscription_phone', '{{%author_subscription}}', ['phone']);
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_author_subscription_author', '{{%author_subscription}}');
        $this->dropTable('{{%author_subscription}}');
    }
}
