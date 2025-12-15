<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Author;

/* @var $this yii\web\View */
/* @var $model app\models\Book */

$this->title = 'Редактировать книгу: ' . $model->title;
?>
<div class="book-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'year_published')->textInput(['type' => 'number']) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'cover')->textInput(['maxlength' => true]) ?>

    <!-- Multiple select для выбора нескольких авторов -->
    <?= $form->field($model, 'authorIds')->dropDownList(
        ArrayHelper::map(Author::find()->all(), 'id', 'fullName'),
        [
            'multiple' => true,
            'size' => 10,
            'value' => ArrayHelper::getColumn($model->authors, 'id')
        ]
    )?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Отмена', ['view', 'id' => $model->id], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
