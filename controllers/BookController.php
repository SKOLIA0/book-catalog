<?php

namespace app\controllers;

use app\models\Book;
use app\models\BookSearch;
use app\models\Author;
use app\services\SubscriptionNotifier;
use Throwable;
use Yii;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class BookController extends Controller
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
                            'actions' => ['index', 'view'],
                            'roles' => ['?', '@'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['create', 'update', 'delete'],
                            'roles' => ['@'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel((int)$id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Book();
        $model->loadDefaultValues();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $db = Yii::$app->db;
            $tx = $db->beginTransaction();
            try {
                if ($model->save()) {
                    $this->syncBookAuthors($model);

                    $tx->commit();

                    /** @var SubscriptionNotifier $notifier */
                    $notifier = Yii::$container->get(SubscriptionNotifier::class);
                    $notifier->notifyNewBook($model);

                    return $this->redirect(['view', 'id' => $model->id]);
                }

                $tx->rollBack();
            } catch (Throwable $e) {
                $tx->rollBack();
                throw $e;
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel((int)$id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $db = Yii::$app->db;
            $tx = $db->beginTransaction();
            try {
                if ($model->save()) {
                    $this->syncBookAuthors($model);

                    $tx->commit();

                    return $this->redirect(['view', 'id' => $model->id]);
                }

                $tx->rollBack();
            } catch (Throwable $e) {
                $tx->rollBack();
                throw $e;
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel((int)$id);

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        try {
            $this->deleteBookAuthors((int)$model->id);
            $model->delete();

            $tx->commit();
        } catch (Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Book
    {
        $model = Book::findOne($id);
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function syncBookAuthors(Book $book): void
    {
        $post = Yii::$app->request->post('Book', null);
        if (!is_array($post) || !array_key_exists('authorIds', $post)) {
            return;
        }

        $authorIds = $book->authorIds;
        $authorIds = array_values(array_unique(array_filter(array_map('intval', (array)$authorIds))));
        if (!$authorIds) {
            $this->deleteBookAuthors((int)$book->id);
            return;
        }

        $this->deleteBookAuthors((int)$book->id);

        $rows = [];
        foreach ($authorIds as $aid) {
            $rows[] = [(int)$book->id, (int)$aid];
        }

        Yii::$app->db->createCommand()
            ->batchInsert('{{%book_author}}', ['book_id', 'author_id'], $rows)
            ->execute();
    }

    private function deleteBookAuthors(int $bookId): void
    {
        Yii::$app->db->createCommand()
            ->delete('{{%book_author}}', ['book_id' => $bookId])
            ->execute();
    }
}
