<?php
/* @var $this BookController */
/* @var $model Book */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
        'id'=>'book-form',
        'enableAjaxValidation'=>false,
        'htmlOptions' => array('enctype' => 'multipart/form-data'),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'title'); ?>
		<?php echo $form->textField($model,'title',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'title'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'year'); ?>
		<?php echo $form->textField($model,'year'); ?>
		<?php echo $form->error($model,'year'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'description'); ?>
		<?php echo $form->textArea($model,'description',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'isbn'); ?>
		<?php echo $form->textField($model,'isbn',array('size'=>20,'maxlength'=>20)); ?>
		<?php echo $form->error($model,'isbn'); ?>
	</div>

    <div class="row">
        <?php echo $form->labelEx($model,'photo'); ?>
        <?php echo $form->fileField($model,'photo'); ?>
        <?php echo $form->error($model,'photo'); ?>

        <?php if($model->photo): ?>
            <br>
            <img src="<?php echo Yii::app()->request->baseUrl.'/images/'.$model->photo; ?>" width="150" alt="Фото">
        <?php endif; ?>

        <!--Выпадающий список для выбора авторов-->
        <div class="row">
            <?php echo $form->labelEx($model,'authorIds'); ?>
            <?php
            // Список всех авторов: id => ФИО
            $authorsList = CHtml::listData(Author::model()->findAll(), 'id', 'fio');
            // Список с возможностью множественного выбора
            echo $form->listBox($model, 'authorIds', $authorsList, array('multiple' => true, 'size' => 5));
            ?>
            <?php echo $form->error($model,'authorIds'); ?>
        </div>
    </div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->