<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Books', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year',
            'description:ntext',
            'isbn',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => static function ($model) {
                    /** @var app\models\Book $model */
                    $authors = $model->authors;
                    if (!$authors) {
                        return Html::tag('span', '—', ['class' => 'text-muted']);
                    }

                    $links = [];
                    foreach ($authors as $author) {
                        $links[] = Html::a(
                            Html::encode($author->full_name),
                            ['author/view', 'id' => $author->id]
                        );
                    }

                    return implode(', ', $links);
                },
            ],
            [
                'label' => 'Обложка',
                'format' => 'raw',
                'value' => static function ($model) {
                    /** @var app\models\Book $model */
                    if (!$model->cover_path) {
                        return Html::tag('span', '—', ['class' => 'text-muted']);
                    }

                    return Html::a(
                        Html::encode($model->cover_path),
                        $model->cover_path,
                        ['target' => '_blank', 'rel' => 'noopener']
                    );
                },
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
