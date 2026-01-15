<?php

/** @var yii\web\View $this */
/** @var app\models\Author $author */
/** @var app\models\AuthorSubscription $model */

use yii\helpers\Html;

$this->title = 'Подписка на автора: ' . $author->full_name;
?>

<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', [
    'author' => $author,
    'model' => $model,
]) ?>
