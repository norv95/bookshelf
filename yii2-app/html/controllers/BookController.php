<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use app\models\BookSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;

class BookController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@']
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create','update','delete'],
                        'roles' => ['@']
                    ]
                ],
                'denyCallback' => function ($rule, $action) {
                    throw new \yii\web\ForbiddenHttpException('У вас нет доступа к этой странице');
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Главная страница каталога
     * @return string
     */
    public function actionIndex(): string
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр детальной информации о книге
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $model = Book::find()
            ->with(['authors'])
            ->where(['id' => $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        $this->view->title = $model->title . ' - Просмотр книги';

        return $this->render('book_view', [
            'model' => $model,
        ]);
    }

    /**
     * Создание новой книги
     * @return Response
     * @throws \yii\db\Exception
     */
    public function actionCreate(): Response|string
    {
        $model = new Book();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Книга успешно добавлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('book_create_form', [
            'model' => $model,
        ]);
    }

    /**
     * Редактирование книги
     * @param $id
     * @return string|Response
     * @throws NotFoundHttpException
     * @throws \yii\db\Exception
     * @throws \yii\web\ForbiddenHttpException
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Книга успешно обновлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('book_edit_form', [
            'model' => $model,
        ]);
    }

    /**
     * Удаление книги
     * @param $id
     * @return Response
     * @throws NotFoundHttpException
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id): Response|string
    {
        $model = $this->findModel($id);

        if ($model->cover && file_exists(Yii::getAlias('@webroot') . $model->cover)) {
            @unlink(Yii::getAlias('@webroot') . $model->cover);
        }

        \Yii::$app->db->createCommand()
            ->delete('bookshelf.author_book', ['book_id' => $model->id])
            ->execute();

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Книга успешно удалена.');
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось удалить книгу.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Поиск книги по ID
     * @param $id
     * @return Book
     * @throws NotFoundHttpException
     */
    protected function findModel($id): Book
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Книга не найдена.');
    }
}
