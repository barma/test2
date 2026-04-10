<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%shortener_logs}}`.
 */
class m260410_090225_create_shortener_logs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%shortener_logs}}', [
            'id' => $this->primaryKey(),
            'shortener_id' => $this->integer()->notNull(),
            'ip' => $this->string(45)->notNull(), // IPv6 поддерживается
            'user_agent' => $this->text(),
            'referer' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-shortener_id', 'shortener_logs', 'shortener_id');
        $this->createIndex('idx-ip', 'shortener_logs', 'ip');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%shortener_logs}}');
    }
}
