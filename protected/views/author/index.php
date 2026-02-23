<?php
/* @var $this AuthorController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Authors',
);

// Оборачивается меню для проверки гостя
if(!Yii::app()->user->isGuest) {
    $this->menu = array(
            array('label' => 'Create Author', 'url' => array('create')),
            array('label' => 'Manage Author', 'url' => array('admin')),
    );
}
?>

<h1>Authors</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
