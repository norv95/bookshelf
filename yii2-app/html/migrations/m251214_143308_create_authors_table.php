<?php

use yii\db\Migration;

/**
 * Создание таблицы авторов книг
 */
class m251214_143308_create_authors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string()->notNull(),
            'second_name' => $this->string()->notNull(),
            'patronymic' => $this->string()->null()
        ]);

        $this->createIndex(
            'idx-author-first-name',
            '{{%authors}}',
            'first_name',
            false
        );

        $this->createIndex(
            'idx-author-second-name',
            '{{%authors}}',
            'second_name',
            false
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%authors}}');
    }
}
