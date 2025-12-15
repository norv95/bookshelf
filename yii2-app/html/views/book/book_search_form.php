<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Category;

$form = ActiveForm::begin([
    'enableClientValidation' => true,
    'options' => ['class' => 'form-horizontal'],
]); ?>

    <div class="row">
        <div class="col-md-8">
            <?php /*= $form->field($model, 'title')->textInput([
                'maxlength' => true,
                'placeholder' => 'Введите название книги'
            ]) */?>

            <?php /*= $form->field($model, 'author')->textInput([
                'maxlength' => true,
                'placeholder' => 'ФИО автора'
            ]) */?>

            <?php /*= $form->field($model, 'isbn')->textInput([
                'maxlength' => true,
                'placeholder' => 'ISBN (10 или 13 цифр)'
            ]) */?>

            <div class="row">
                <!--<div class="col-md-6">
                    <?php /*= $form->field($model, 'year_published')->textInput([
                        'type' => 'number',
                        'min' => 1000,
                        'max' => date('Y')
                    ]) */?>
                </div>-->
                <!--<div class="col-md-6">
                    <?php /*= $form->field($model, 'category_id')->dropDownList(
                        Category::getCategoriesList(),
                        ['prompt' => 'Выберите категорию']
                    ) */?>
                </div>-->
            </div>

            <?php /*= $form->field($model, 'description')->textarea([
                'rows' => 6,
                'placeholder' => 'Подробное описание книги'
            ]) */?>

            <!--<div class="form-group">
                <?php /*= Html::submitButton(
                    $model->isNewRecord ? 'Добавить книгу' : 'Сохранить изменения',
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ) */?>

                <?php /*= Html::a('Отмена', ['index'], ['class' => 'btn btn-default']) */?>

                <?php /*if (!$model->isNewRecord && $model->canDelete()): */?>
                    <?php /*= Html::a('Удалить', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger pull-right',
                        'data' => [
                            'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                            'method' => 'post',
                        ],
                    ]) */?>
                <?php /*endif; */?>
            </div>-->
        </div>

        <div class="col-md-4">
            <?php if (!$model->isNewRecord): ?>
                <div class="panel panel-info">
                    <div class="panel-heading">Информация о записи</div>
                    <div class="panel-body">
                        <p><strong>Создал:</strong> <?= $model->creator ? $model->creator->username : 'Неизвестно' ?></p>
                        <p><strong>Дата создания:</strong> <?= Yii::$app->formatter->asDateTime($model->created_at) ?></p>
                        <p><strong>Обновил:</strong> <?= $model->updater ? $model->updater->username : 'Неизвестно' ?></p>
                        <p><strong>Дата обновления:</strong> <?= Yii::$app->formatter->asDateTime($model->updated_at) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!--<div class="panel panel-default">
                <div class="panel-heading">Подсказки</div>
                <div class="panel-body">
                    <ul>
                        <li>ISBN должен содержать 10 или 13 цифр</li>
                        <li>Год издания должен быть не ранее 1000 года</li>
                        <li>Все поля обязательны для заполнения</li>
                    </ul>
                </div>
            </div>-->
        </div>
    </div>

<?php ActiveForm::end(); ?>
