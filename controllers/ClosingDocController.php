<?php

namespace app\controllers;

use app\components\common\AppController;
use app\components\helpers\DateHelper;
use app\models\ClosingDoc;
use app\models\ClosingDocSearch;
use app\models\ClosingDocUploadBatchForm;
use yii\web\NotFoundHttpException;

/**
 * ClosingDocController implements the CRUD actions for ClosingDoc model.
 */
class ClosingDocController extends AppController
{


    /**
     * Lists all ClosingDoc models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ClosingDocSearch();
        $searchModel->project_id = $this->projectId;
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ClosingDoc model.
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
     * Creates a new ClosingDoc model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ClosingDoc();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUploadBatch()
    {
        $model = new ClosingDocUploadBatchForm();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->validate()) {
                ClosingDoc::saveBatch($this->projectId, $model->monthAt, $model->batch, ClosingDoc::TYPE_ID_CERTIFICATE_OF_COMPLETION_OF_WORK);
                return $this->redirect(['index']);
            }
        } else {
        }

        $monthList = [];

        $ts = time();
        for ($i = 1; $i <= 13; $i++) {
            $monthList[date('Y-m', $ts)] = date('Y-m', $ts);
            $ts = DateHelper::getPrevMonthTimestamp($ts);
        }

        return $this->render('upload-batch', [
            'model' => $model,
            'monthList' => $monthList
        ]);
    }

    /**
     * Updates an existing ClosingDoc model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ClosingDoc model.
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
     * Finds the ClosingDoc model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ClosingDoc the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ClosingDoc::findOne(['id' => $id, 'project_id' => $this->projectId])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
