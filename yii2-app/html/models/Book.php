<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "books".
 *
 * @property int $id
 * @property string $title
 * @property int $year_published
 * @property string $description
 * @property string $isbn
 * @property string|null $cover
 *
 * @property AuthorBook[] $authorBooks
 */
class Book extends \yii\db\ActiveRecord
{
    public $authorIds = [];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'books';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cover'], 'default', 'value' => null],
            [['title', 'year_published', 'description', 'isbn'], 'required'],
            [['year_published'], 'integer'],
            [['title', 'description', 'isbn', 'cover'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'year_published' => 'Year Published',
            'description' => 'Description',
            'isbn' => 'Isbn',
            'cover' => 'Cover',
        ];
    }

    /**
     * Gets query for [[AuthorBooks]].
     *
     * @return \yii\db\ActiveQuery|yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('bookshelf.author_book', ['book_id' => 'id']);
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->authorIds = yii\helpers\ArrayHelper::getColumn($this->authors, 'id');
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        AuthorBook::deleteAll(['book_id' => $this->id]);

        // Добавляем новые связи
        if (!empty($this->authorIds)) {
            foreach ($this->authorIds as $authorId) {
                $authorBook = new AuthorBook();
                $authorBook->book_id = $this->id;
                $authorBook->author_id = $authorId;
                $authorBook->save();
            }
        }
    }

    /**
     * Получение URL для обложки книги
     * @return string|null
     */
    public function getCoverUrl()
    {
        if ($this->cover && file_exists(Yii::getAlias('@webroot') . $this->cover)) {
            return $this->cover;
        }
        return '/images/no-cover.jpg';
    }

    public function getAuthorsList()
    {
        $authors = [];
        foreach ($this->authors as $author) {
            $authors[] = $author->getFullName();
        }
        return implode(', ', $authors);
    }

    /**
     * {@inheritdoc}
     * @return BookQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new BookQuery(get_called_class());
    }

}
