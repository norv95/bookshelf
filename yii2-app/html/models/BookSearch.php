<?php


namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    public $authorName;
    public $yearFrom;
    public $yearTo;

    public function rules()
    {
        return [
            [['id', 'year_published'], 'integer'],
            [['title', 'description', 'isbn', 'authorName'], 'safe'],
            [['yearFrom', 'yearTo'], 'integer'],
        ];
    }

    /**
     * Поиск книг
     * @param $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        // Создаем запрос с жадной загрузкой авторов
        $query = Book::find()->with(['authors']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30
            ],
            'sort' => [
                'defaultOrder' => ['title' => SORT_ASC],
                'attributes' => [
                    'id',
                    'title',
                    'year_published',
                    'isbn',
                    'authorName' => [
                        'asc' => [
                            'authors.second_name' => SORT_ASC,
                            'authors.first_name' => SORT_ASC
                        ],
                        'desc' => [
                            'authors.second_name' => SORT_DESC,
                            'authors.first_name' => SORT_DESC
                        ]
                    ]
                ]
            ]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'books.id' => $this->id,
            'year_published' => $this->year_published,
        ]);

        if ($this->yearFrom) {
            $query->andFilterWhere(['>=', 'year_published', $this->yearFrom]);
        }
        if ($this->yearTo) {
            $query->andFilterWhere(['<=', 'year_published', $this->yearTo]);
        }

        // Фильтр по имени автора (через JOIN)
        if ($this->authorName) {
            $query->joinWith(['authors' => function($q) {
                $q->where([
                    'or',
                    ['like', 'authors.first_name', $this->authorName],
                    ['like', 'authors.second_name', $this->authorName],
                    ['like', 'authors.patronymic', $this->authorName],
                ]);
            }]);
        }

        $query->andFilterWhere(['like', 'book.title', $this->title])
            ->andFilterWhere(['like', 'book.description', $this->description])
            ->andFilterWhere(['like', 'book.isbn', $this->isbn]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'isbn', $this->isbn]);

        return $dataProvider;
    }
}
