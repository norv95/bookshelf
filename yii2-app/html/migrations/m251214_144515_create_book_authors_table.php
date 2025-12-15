<?php

use yii\db\Migration;

/**
 * Создание pivot-таблицы для связи авторов и книг `{{%book_authors}}`.
 */
class m251214_144515_create_book_authors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author_book}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'book_id' => $this->integer()->notNull(),
        ]);

        // Добавляем внешний ключ для связи с таблицей 'author'
        $this->addForeignKey(
            'fk-author_book-author_id',
            '{{%author_book}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE', // При удалении автора удаляются все его связи в этой таблице
            'CASCADE'
        );

        // Добавляем внешний ключ для связи с таблицей 'book'
        $this->addForeignKey(
            'fk-author_book-book_id',
            '{{%author_book}}',
            'book_id',
            '{{%books}}',
            'id',
            'CASCADE', // При удалении книги удаляются все ее связи в этой таблице
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-author_book-book_id', '{{%author_book}}');
        $this->dropForeignKey('fk-author_book-author_id', '{{%author_book}}');

        $this->dropTable('{{%author_book}}');
    }
}
