<?php

namespace app\controllers;

use app\components\common\AppController;
use app\components\helpers\JsonHelper;
use app\models\Doc;
use app\models\DocMacros;
use app\models\DocTemplate;
use app\models\DocTemplateSearch;
use yii\web\NotFoundHttpException;

/**
 * DocTemplateController implements the CRUD actions for DocTemplate model.
 */
class DocTemplateController extends AppController
{
    /**
     * @inheritDoc
     *
     *
     * /**
     * Lists all DocTemplate models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DocTemplateSearch();
        $searchModel->project_id = $this->projectId;
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionPreview($id)
    {

        $macroses = DocMacros::find()->where(['project_id' => $this->projectId])->all();
        $params = [];

        /**
         * @var $macroses DocMacros[]
         */
        foreach ($macroses as $macros) {
            $params[$macros->code] = $macros->default_value;
        }

        foreach (DocMacros::getDefaultList() as $code => $value) {
            $params[$code] = $value;
        }

        foreach (DocMacros::getSystemList() as $code => $value) {
            $params[$code] = $value;
        }

        $doc = new Doc();
        $doc->user_id = $this->userId;
        $doc->project_id = $this->projectId;
        $doc->doc_template_id = $id;
        $doc->params = JsonHelper::encode($params);
        $doc->view_count = 0;
        if ($doc->save()) {
            return $this->redirect($doc->getPublicUrl());
        } else {
            var_dump($doc->errors);
            die;
        }
    }

    /**
     * Displays a single DocTemplate model.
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
     * Creates a new DocTemplate model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new DocTemplate();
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
        ]);
    }

    /**
     * Updates an existing DocTemplate model.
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
        ]);
    }

    /**
     * Deletes an existing DocTemplate model.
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
     * Finds the DocTemplate model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return DocTemplate the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DocTemplate::findOne(['id' => $id, 'project_id' => $this->projectId])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
