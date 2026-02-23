<?php

class BookController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
    public function accessRules()
    {
        return array(
            array('allow',  // Гости (все пользователи '*') могут только смотреть
                'actions'=>array('index','view'),
                'users'=>array('*'),
            ),
            array('allow', // Юзеры (авторизованные '@') могут делать CRUD
                'actions'=>array('create','update', 'admin', 'delete'),
                'users'=>array('@'),
            ),
            array('deny',  // Запрещаем всё остальное всем остальным
                'users'=>array('*'),
            ),
        );
    }

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
    public function actionCreate()
    {
        $model=new Book;

        if(isset($_POST['Book']))
        {
            $model->attributes=$_POST['Book'];

            // Обработка загрузки файла
            $uploadedFile = CUploadedFile::getInstance($model, 'photo');
            if ($uploadedFile) {
                $fileName = time() . '_' . $uploadedFile->name;
                $model->photo = $fileName;
            }

            if($model->save()) {
                // Если модель успешно сохранена в бд, сохраняем сам файл на диск
                if ($uploadedFile) {
                    $path = Yii::getPathOfAlias('webroot.images') . DIRECTORY_SEPARATOR . $fileName;
                    $uploadedFile->saveAs($path);
                }

                // Рассылка sms
                if (is_array($model->authorIds) && !empty($model->authorIds)) {
                    // Преобразуется массив ID авторов в строку: "1,2,3"
                    $authorIdsStr = implode(',', array_map('intval', $model->authorIds));

                    // Поиск всех подписчиков на этих авторов
                    $subscriptions = Subscription::model()->findAll("author_id IN ($authorIdsStr)");

                    $sentPhones = array(); // Чтобы не слать две смс, если человек подписан на 2-х авторов этой книги
                    $smsText = "Вышла новая книга: " . $model->title;

                    foreach ($subscriptions as $sub) {
                        if (!in_array($sub->phone, $sentPhones)) {
                            SmsPilot::send($sub->phone, $smsText);
                            $sentPhones[] = $sub->phone;
                        }
                    }
                }

                $this->redirect(array('view','id'=>$model->id));
            }
        }

        $this->render('create',array(
            'model'=>$model,
        ));
    }

    /**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
    public function actionUpdate($id)
    {
        $model=$this->loadModel($id);
        $oldPhoto = $model->photo; // Запоминаем старое фото

        if(isset($_POST['Book']))
        {
            $model->attributes=$_POST['Book'];

            $uploadedFile = CUploadedFile::getInstance($model, 'photo');
            if ($uploadedFile) {
                $fileName = time() . '_' . $uploadedFile->name;
                $model->photo = $fileName;
            } else {
                $model->photo = $oldPhoto; // Если новое фото не загрузили, оставляем старое
            }

            if($model->save()) {
                if ($uploadedFile) {
                    $path = Yii::getPathOfAlias('webroot.images') . DIRECTORY_SEPARATOR . $fileName;
                    $uploadedFile->saveAs($path);

                    // Удаляем старое фото с диска, чтобы не мусорить
                    if ($oldPhoto && file_exists(Yii::getPathOfAlias('webroot.images') . DIRECTORY_SEPARATOR . $oldPhoto)) {
                        unlink(Yii::getPathOfAlias('webroot.images') . DIRECTORY_SEPARATOR . $oldPhoto);
                    }
                }
                $this->redirect(array('view','id'=>$model->id));
            }
        }

        $this->render('update',array(
            'model'=>$model,
        ));
    }

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$this->loadModel($id)->delete();

		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Book');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Book('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Book']))
			$model->attributes=$_GET['Book'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return Book the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=Book::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param Book $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='book-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
