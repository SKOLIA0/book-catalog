<?php

use app\assets\Select2Asset;
use app\models\Author;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

Select2Asset::register($this);

$authorItems = ArrayHelper::map(
    Author::find()->orderBy(['full_name' => SORT_ASC])->all(),
    'id',
    'full_name'
);
?>

<div class="book-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'year')->input('number') ?>
    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 8]) ?>

    <?php if ($model->cover_path): ?>
        <div class="mb-3">
            <label class="form-label">Текущая обложка</label><br>
            <img src="<?= Html::encode($model->cover_path) ?>"
                 style="max-width:200px;height:auto;" alt="cover">
        </div>
    <?php endif; ?>

    <?= $form->field($model, 'coverFile')->fileInput(['accept' => 'image/*']) ?>

    <hr>

    <?= $form->field($model, 'authorIds')->dropDownList(
        $authorItems,
        [
            'multiple' => true,
            'class' => 'js-author-select',
            'data-placeholder' => 'Выберите авторов',
        ]
    ) ?>

    <div class="mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Создать' : 'Сохранить',
            ['class' => 'btn btn-success']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
