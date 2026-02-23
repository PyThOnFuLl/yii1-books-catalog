<?php
/* @var $this AuthorController */
/* @var $model Author */

$this->breadcrumbs=array(
	'Authors'=>array('index'),
	$model->id,
);

$this->menu=array(
        array('label'=>'List Author', 'url'=>array('index')),
);

// Оборачивается меню для проверки гостя
if(!Yii::app()->user->isGuest) {
    $this->menu = array(
            array('label' => 'List Author', 'url' => array('index')),
            array('label' => 'Create Author', 'url' => array('create')),
            array('label' => 'Update Author', 'url' => array('update', 'id' => $model->id)),
            array('label' => 'Delete Author', 'url' => '#', 'linkOptions' => array('submit' => array('delete', 'id' => $model->id), 'confirm' => 'Are you sure you want to delete this item?')),
            array('label' => 'Manage Author', 'url' => array('admin')),
    );
}
?>

<h1>View Author #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'fio',
	),
)); ?>

<?php if(Yii::app()->user->hasFlash('success')): ?>
    <div style="color: green; margin: 10px 0; font-weight: bold;">
        <?php echo Yii::app()->user->getFlash('success'); ?>
    </div>
<?php endif; ?>

<?php if(Yii::app()->user->hasFlash('error')): ?>
    <div style="color: red; margin: 10px 0; font-weight: bold;">
        <?php echo Yii::app()->user->getFlash('error'); ?>
    </div>
<?php endif; ?>

<?php if(Yii::app()->user->isGuest): ?>
    <hr>
    <div class="form">
        <h3>Подписка на новые книги</h3>
        <p>Оставьте свой телефон, чтобы получать SMS о новых книгах этого автора.</p>

        <?php echo CHtml::beginForm(array('subscribe', 'id'=>$model->id), 'post'); ?>
        <div class="row">
            <?php echo CHtml::label('Номер телефона (начиная с 7)', 'phone'); ?>
            <?php echo CHtml::textField('phone', '', array('placeholder' => '79991234567')); ?>
        </div>
        <div class="row submit">
            <?php echo CHtml::submitButton('Подписаться'); ?>
        </div>
        <?php echo CHtml::endForm(); ?>
    </div>
<?php endif; ?>
