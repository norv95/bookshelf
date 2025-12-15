<?php

namespace app\models\form;

use Yii;
use yii\base\Model;
use app\models\Book;
use app\models\Author;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

/**
 * Форма редактирования книги
 */
class BookForm extends Model
{
    public $id;
    public $title;
    public $year_published;
    public $description;
    public $isbn;
    public $cover;

    public $authorIds = [];

    public $coverFile;

    /**
     * @var Book
     */
    private $_book;

    /**
     * Конструктор
     *
     * @param Book $book
     * @param array $config
     */
    public function __construct(Book $book, $config = [])
    {
        $this->_book = $book;

        $this->id = $book->id;
        $this->title = $book->title;
        $this->year_published = $book->year_published;
        $this->description = $book->description;
        $this->isbn = $book->isbn;
        $this->cover = $book->cover;

        if (!$book->isNewRecord) {
            $this->authorIds = ArrayHelper::getColumn($book->authors, 'id');
        }

        parent::__construct($config);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'year_published', 'description', 'isbn'], 'required'],
            [['title', 'description', 'isbn', 'cover'], 'string'],
            [['year_published'], 'integer', 'min' => 1000, 'max' => date('Y') + 5],
            [['isbn'], 'string', 'max' => 13],
            [['isbn'], 'match', 'pattern' => '/^[0-9\-]+$/'],

            [['authorIds'], 'each', 'rule' => ['integer']],
            [['authorIds'], 'default', 'value' => []],

            [['coverFile'], 'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg, jpeg, gif',
                'maxSize' => 1024 * 1024 * 5, // 5MB
                'tooBig' => 'Размер файла не должен превышать 5MB'
            ],

            [['title'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 2000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'title' => 'Название книги',
            'year_published' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover' => 'Обложка',
            'coverFile' => 'Файл обложки',
            'authorIds' => 'Авторы',
        ];
    }

    /**
     * Сохранение форму
     * @return bool
     */
    public function save()
    {
        if (!$this->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $book = $this->_book;

            $book->title = $this->title;
            $book->year_published = $this->year_published;
            $book->description = $this->description;
            $book->isbn = $this->isbn;

            $this->coverFile = UploadedFile::getInstance($this, 'coverFile');
            if ($this->coverFile) {
                $fileName = $this->uploadCover();
                if ($fileName !== false) {
                    // Удаляем старую обложку, если она есть
                    if ($book->cover && file_exists(Yii::getAlias('@webroot') . $book->cover)) {
                        @unlink(Yii::getAlias('@webroot') . $book->cover);
                    }
                    $book->cover = $fileName;
                }
            }

            if (!$book->save()) {
                $this->addErrors($book->errors);
                throw new \Exception('Ошибка сохранения книги');
            }

            // Обновляем связи с авторами
            $this->updateAuthors($book);

            $transaction->commit();
            return true;

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Ошибка сохранения книги: ' . $e->getMessage(), 'book');
            return false;
        }
    }

    /**
     * Загружает обложку на сервер
     *
     * @return string|bool
     */
    private function uploadCover()
    {
        if ($this->coverFile) {
            $uploadPath = Yii::getAlias('@webroot/uploads/books');

            // Создаем директорию, если ее нет
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Генерируем уникальное имя файла
            $fileName = uniqid('book_') . '_' . time() . '.' . $this->coverFile->extension;
            $filePath = $uploadPath . '/' . $fileName;

            if ($this->coverFile->saveAs($filePath)) {
                return '/uploads/books/' . $fileName;
            }
        }

        return false;
    }

    /**
     * Обновляет связи с авторами
     *
     * @param Book $book
     */
    private function updateAuthors($book)
    {
        // Получаем текущих авторов
        $currentAuthorIds = ArrayHelper::getColumn($book->authors, 'id');

        // Находим авторов для добавления
        $authorsToAdd = array_diff($this->authorIds, $currentAuthorIds);

        // Находим авторов для удаления
        $authorsToRemove = array_diff($currentAuthorIds, $this->authorIds);

        // Добавляем новых авторов
        foreach ($authorsToAdd as $authorId) {
            Yii::$app->db->createCommand()->insert('bookshelf.author_book', [
                'book_id' => $book->id,
                'author_id' => $authorId,
            ])->execute();
        }

        // Удаляем старых авторов
        if (!empty($authorsToRemove)) {
            Yii::$app->db->createCommand()->delete('bookshelf.author_book', [
                'book_id' => $book->id,
                'author_id' => $authorsToRemove,
            ])->execute();
        }
    }

    /**
     * Возвращает список всех авторов для Select2
     *
     * @return array
     */
    public static function getAuthorsList()
    {
        return ArrayHelper::map(
            Author::find()
                ->select(['id', "CONCAT(second_name, ' ', first_name, ' ', COALESCE(patronymic, '')) as full_name"])
                ->orderBy('second_name, first_name')
                ->asArray()
                ->all(),
            'id',
            'full_name'
        );
    }
}
