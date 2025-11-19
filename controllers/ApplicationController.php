<?php

namespace app\modules\account\controllers;

use Yii;
use app\models\Application;
use app\models\Profession;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ApplicationController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'cancel' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $applications = Application::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'applications' => $applications,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('У вас нет доступа к этой странице.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Application();
        $model->user_id = Yii::$app->user->id;
        
        $professions = Profession::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка успешно создана!');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'professions' => $professions,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('У вас нет доступа к этой странице.');
        }
        if ($model->status !== Application::STATUS_NEW) {
            Yii::$app->session->setFlash('error', 'Редактирование заявки невозможно. Текущий статус: ' . $model->getStatusText());
            return $this->redirect(['index']);
        }

        $professions = Profession::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка успешно обновлена!');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'professions' => $professions,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('У вас нет доступа к этой странице.');
        }

        if ($model->status !== Application::STATUS_NEW) {
            Yii::$app->session->setFlash('error', 'Удаление заявки невозможно. Текущий статус: ' . $model->getStatusText());
            return $this->redirect(['index']);
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Заявка успешно удалена!');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при удалении заявки.');
        }

        return $this->redirect(['index']);
    }

    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        
        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('У вас нет доступа к этой странице.');
        }

        if ($model->status !== Application::STATUS_NEW) {
            Yii::$app->session->setFlash('error', 'Отмена заявки невозможна. Текущий статус: ' . $model->getStatusText());
            return $this->redirect(['index']);
        }

        $model->status = Application::STATUS_CANCELLED;
        $model->cancel_reason = 'Отменено пользователем';
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка успешно отменена.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при отмене заявки.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Application::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Заявка не найдена.');
    }
}