<?php

namespace app\controllers;

use app\models\Author;
use app\models\AuthorSubscription;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class SubscriptionController extends Controller
{
    public function behaviors(): array
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['create'],
                            'roles' => ['?', '@'],
                        ],
                    ],
                ],
            ]
        );
    }

    public function actionCreate($authorId)
    {
        $author = $this->findAuthor((int)$authorId);

        $model = new AuthorSubscription();
        $model->author_id = $author->id;

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            \Yii::$app->session->setFlash('success', 'Подписка оформлена. Новые книги этого автора будут приходить по SMS.');
            return $this->redirect(['author/view', 'id' => $author->id]);
        }

        return $this->render('create', [
            'author' => $author,
            'model' => $model,
        ]);
    }

    protected function findAuthor(int $id): Author
    {
        $author = Author::findOne($id);
        if ($author !== null) {
            return $author;
        }

        throw new NotFoundHttpException('Автор не найден.');
    }
}
