<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Book;
use app\models\Author;

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php Pjax::begin(); ?>

    <?= $this->render('book_search_form', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::a(Html::encode($model->title), ['view', 'id' => $model->id]);
                }
            ],
            [
                'attribute' => 'authors',
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => function ($model) {
                    $authors = [];
                    foreach ($model->authors as $author) {
                        $authors[] = Html::encode($author->getFullName());
                    }
                    return implode(', ', $authors);
                },
                'contentOptions' => ['style' => 'max-width: 300px;'],
            ],
            'year_published',
            'isbn',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {create} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a(
                            '<i class="bi bi-eye"></i>',
                            $url,
                            ['title' => 'Просмотр', 'data-pjax' => '0']
                        );
                    },
                    'create' => function ($url, $model) {
                        if (!empty(Yii::$app->user->identity->username)) {
                            return Html::a(
                                '<span class="bi bi-plus"></span>',
                                $url,
                                ['title' => 'Добавить книгу', 'data-pjax' => '0']
                            );
                        }
                        return '';
                    },
                    'update' => function ($url, $model) {
                        if (!empty(Yii::$app->user->identity->username)) {
                            return Html::a(
                                '<span class="bi bi-pencil"></span>',
                                $url,
                                ['title' => 'Редактировать', 'data-pjax' => '0']
                            );
                        }
                        return '';
                    },
                    'delete' => function ($url, $model) {
                        if (!empty(Yii::$app->user->identity)) {
                            return Html::a(
                                '<span class="bi bi-trash"></span>',
                                $url,
                                [
                                    'title' => 'Удалить',
                                    'data-confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                                    'data-method' => 'post',
                                    'data-pjax' => '0'
                                ]
                            );
                        }
                        return '';
                    },
                ],
                'visibleButtons' => [
                    'create' => function($model) {
                        return !empty(Yii::$app->user->identity->id);
                    },
                    'update' => function($model) {
                        return !empty(Yii::$app->user->identity->id);
                    },
                    'delete' => function($model) {
                        return !empty(Yii::$app->user->identity->id);
                    },
                ]
            ],
        ],
        'rowOptions' => function($model) {}
    ]); ?>

    <?php Pjax::end(); ?>
</div>
