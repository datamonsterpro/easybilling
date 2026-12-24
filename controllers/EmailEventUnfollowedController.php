<?php

namespace app\controllers;

use app\components\ArrayHelper;
use app\components\common\AppController;
use app\models\EmailEvent;
use app\models\EmailEventUnfollowed;
use app\models\EmailEventUnfollowedSearch;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * EmailEventUnfollowedController implements the CRUD actions for EmailEventUnfollowed model.
 */
class EmailEventUnfollowedController extends AppController
{


    /**
     * Lists all EmailEventUnfollowed models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new EmailEventUnfollowedSearch();
        $searchModel->project_id = $this->projectId;
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single EmailEventUnfollowed model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new EmailEventUnfollowed model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new EmailEventUnfollowed();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'eventList' => $this->getEventList()
        ]);
    }

    /**
     * Updates an existing EmailEventUnfollowed model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'eventList' => $this->getEventList()
        ]);
    }

    /**
     * Deletes an existing EmailEventUnfollowed model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the EmailEventUnfollowed model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return EmailEventUnfollowed the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = EmailEventUnfollowed::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function getEventList()
    {
        $models = EmailEvent::find()->where(['project_id' => $this->projectId])->all();
        $result = ArrayHelper::map($models, 'id', 'name');
        return $result;
    }
}
