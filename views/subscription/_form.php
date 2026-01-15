<?php

/** @var yii\web\View $this */
/** @var app\models\Author $author */
/** @var app\models\AuthorSubscription $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<?php $form = ActiveForm::begin([
    'action' => ['subscription/create', 'authorId' => $author->id],
    'method' => 'post',
]); ?>

<?= $form->field($model, 'phone')->textInput([
    'maxlength' => true,
    'placeholder' => 'Например: +79999999999',
]) ?>

<div class="form-group">
    <?= Html::submitButton('Подписаться на новые книги', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
