<?php

namespace app\controllers;

use app\components\common\AppController;
use app\models\Product;
use app\models\ProductDiscount;
use app\models\ProductDiscountSearch;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * ProductDiscountController implements the CRUD actions for ProductDiscount model.
 */
class ProductDiscountController extends AppController
{


    /**
     * Lists all ProductDiscount models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductDiscountSearch();
        $searchModel->project_id = $this->projectId;
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductDiscount model.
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
     * Creates a new ProductDiscount model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ProductDiscount();
        $model->user_id = $this->userId;
        $model->project_id = $this->projectId;

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        $productList = $this->getProductList();

        return $this->render('create', [
            'model' => $model,
            'productList' => $productList
        ]);
    }

    /**
     * Updates an existing ProductDiscount model.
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

        $productList = $this->getProductList();
        return $this->render('update', [
            'model' => $model,
            'productList' => $productList
        ]);
    }

    /**
     * Deletes an existing ProductDiscount model.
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
     * Finds the ProductDiscount model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ProductDiscount the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductDiscount::findOne(['id' => $id, 'project_id' => $this->projectId])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function getProductList()
    {
        $rows = Product::find()
            ->where(['project_id' => $this->projectId])
            ->asArray()
            ->all();
        $result = [];

        foreach ($rows as $row) {
            $result[$row['id']] = $row['id'] . '. ' . $row['name'];
        }

        return $result;
    }
}
