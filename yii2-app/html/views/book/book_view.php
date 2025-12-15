<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use yii\bootstrap\Alert;

/* @var $this yii\web\View */
/* @var $model common\models\Book */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Регистрируем стили для этой страницы
$this->registerCss(<<<CSS
    .book-view .cover-container {
        text-align: center;
        margin-bottom: 20px;
    }
    .book-view .book-cover {
        max-width: 100%;
        height: auto;
        border-radius: 4px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .book-view .book-meta {
        background: #f8f9fa;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .book-view .authors-list {
        margin-bottom: 20px;
    }
    .book-view .author-link {
        font-size: 16px;
        color: #007bff;
        text-decoration: none;
    }
    .book-view .author-link:hover {
        text-decoration: underline;
    }
    .book-view .isbn-code {
        font-family: 'Courier New', monospace;
        background: #f4f4f4;
        padding: 2px 6px;
        border-radius: 3px;
    }
    .book-view .action-buttons {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
CSS
);
?>
    <div class="book-view">

        <div class="row">
            <div class="col-md-12">
                <?= yii\widgets\Breadcrumbs::widget([
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                    'options' => ['class' => 'breadcrumb'],
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h1><?= Html::encode($model->title) ?></h1>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="cover-container">
                    <?= Html::img($model->getCoverUrl(), [
                        'class' => 'book-cover',
                        'alt' => Html::encode($model->title),
                        'title' => Html::encode($model->title),
                    ]) ?>
                </div>

                <!-- Быстрая информация -->
                <div class="book-meta">
                    <h4>Информация о книге</h4>
                    <dl class="dl-horizontal">
                        <dt>ISBN:</dt>
                        <dd><span class="isbn-code"><?= Html::encode($model->isbn) ?></span></dd>

                        <dt>Год издания:</dt>
                        <dd><?= Html::encode($model->year_published) ?></dd>
                    </dl>
                </div>
            </div>

            <!-- Правая колонка: Основная информация -->
            <div class="col-md-8">
                <!-- Авторы -->
                <div class="authors-list">
                    <h3>Авторы</h3>
                    <div class="well">
                        <?php if ($model->authors): ?>
                            <?= $model->getAuthorsList() ?>
                        <?php else: ?>
                            <span class="text-muted">Авторы не указаны</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="book-description">
                    <h3>Описание</h3>
                    <div class="well">
                        <?= Yii::$app->formatter->asNtext($model->description) ?>
                    </div>
                </div>

                <div class="action-buttons">
                    <div class="row">
                        <div class="col-md-6">
                            <?= Html::a('<i class="glyphicon glyphicon-arrow-left"></i> Вернуться к списку',
                                ['index'],
                                ['class' => 'btn btn-default']
                            ) ?>

                            <?= Html::a('<i class="glyphicon glyphicon-print"></i> Печать',
                                ['print', 'id' => $model->id],
                                ['class' => 'btn btn-outline-secondary', 'target' => '_blank']
                            ) ?>
                        </div>

                        <div class="col-md-6 text-right">
                            <?php if (Yii::$app->user->can('updateBook', ['model' => $model])): ?>
                                <?= Html::a('<i class="glyphicon glyphicon-pencil"></i> Редактировать',
                                    ['update', 'id' => $model->id],
                                    ['class' => 'btn btn-primary']
                                ) ?>
                            <?php endif; ?>

                            <?php if (Yii::$app->user->can('deleteBook', ['model' => $model])): ?>
                                <?= Html::a('<i class="glyphicon glyphicon-trash"></i> Удалить',
                                    ['delete', 'id' => $model->id],
                                    [
                                        'class' => 'btn btn-danger',
                                        'data' => [
                                            'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                                            'method' => 'post',
                                        ],
                                    ]
                                ) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
