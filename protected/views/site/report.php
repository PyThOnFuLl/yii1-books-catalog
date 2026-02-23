<?php
$this->pageTitle=Yii::app()->name . ' - ТОП-10 Авторов';
$this->breadcrumbs=array(
    'Отчет: ТОП-10 Авторов',
);
?>

<h1>ТОП-10 авторов за <?php echo CHtml::encode($selectedYear); ?> год</h1>

<div class="form">
    <?php
    // Используется GET форма, чтобы год был виден в URL
    echo CHtml::beginForm(array('site/report'), 'get');
    ?>

    <div class="row">
        <?php echo CHtml::label('Выберите год:', 'year'); ?>
        <?php echo CHtml::dropDownList('year', $selectedYear, $yearsList, array('empty' => '---')); ?>
        <?php echo CHtml::submitButton('Показать'); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div>

<hr>

<?php if (empty($results)): ?>
    <p><em>В выбранном году не было выпущено ни одной книги.</em></p>
<?php else: ?>
    <table class="items" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
        <tr>
            <th style="border-bottom: 2px solid #ccc; padding: 8px;">№</th>
            <th style="border-bottom: 2px solid #ccc; padding: 8px;">ФИО Автора</th>
            <th style="border-bottom: 2px solid #ccc; padding: 8px;">Количество выпущенных книг</th>
        </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach ($results as $row): ?>
            <tr>
                <td style="border-bottom: 1px solid #eee; padding: 8px;"><?php echo $i++; ?></td>
                <td style="border-bottom: 1px solid #eee; padding: 8px;"><?php echo CHtml::encode($row['fio']); ?></td>
                <td style="border-bottom: 1px solid #eee; padding: 8px;"><strong><?php echo (int)$row['book_count']; ?></strong></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
