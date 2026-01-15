<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Author $model */

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);

$books = $model->books;
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p class="d-flex gap-2 flex-wrap">
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>

        <?= Html::a(
            'Подписаться по SMS',
            ['/subscription/create', 'authorId' => $model->id],
            ['class' => 'btn btn-outline-success']
        ) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
        ],
    ]) ?>

    <hr>

    <h2 class="h4">Книги автора</h2>

    <?php if (!$books): ?>
        <div class="alert alert-secondary mb-0">Книг пока нет.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($books as $book): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">
                            <?= Html::a(Html::encode($book->title), ['/book/view', 'id' => $book->id]) ?>
                        </div>
                        <div class="text-muted small">
                            <?= Html::encode((string)$book->year) ?> • ISBN: <?= Html::encode($book->isbn) ?>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>
