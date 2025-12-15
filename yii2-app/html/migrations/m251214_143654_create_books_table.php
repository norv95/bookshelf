<?php

use yii\db\Migration;

/**
 * Создание таблицы для книг
 */
class m251214_143654_create_books_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year_published' => $this->integer()->notNull(),
            'description' => $this->string()->notNull(),
            'isbn' => $this->string()->notNull(),
            'cover' => $this->string()->null(),
        ]);

        $this->createIndex(
            'idx-books-title',
            '{{%books}}',
            'title',
            false
        );

        $this->createIndex(
            'idx-books-isbn',
            '{{%books}}',
            'isbn',
            false
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-books-title','{{%books}}');
        $this->dropIndex('idx-books-isbn','{{%books}}');

        $this->dropTable('{{%books}}');
    }
}
