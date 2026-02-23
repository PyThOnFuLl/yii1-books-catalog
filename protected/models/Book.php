<?php

/**
 * This is the model class for table "book".
 *
 * The followings are the available columns in table 'book':
 * @property integer $id
 * @property string $title
 * @property integer $year
 * @property string $description
 * @property string $isbn
 * @property string $photo
 *
 * The followings are the available model relations:
 * @property Author[] $authors
 */
class Book extends CActiveRecord
{
    // Свойство для хранения выбранных ID авторов
    public $authorIds = array();

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'book';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title, year', 'required'),
			array('year', 'numerical', 'integerOnly'=>true),
			array('title, photo', 'length', 'max'=>255),
			array('isbn', 'length', 'max'=>20),
			array('description', 'safe'),
            // photo - это файл. allowEmpty позволяет не загружать фото при редактировании
            array('photo', 'file', 'types'=>'jpg, jpeg, png, gif', 'allowEmpty'=>true, 'safe'=>false),
            // Разрешаем массовое присваивание массива авторов
            array('authorIds', 'safe'),
			array('id, title, year, description, isbn, photo', 'safe', 'on'=>'search'),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
        return array(
            'authors' => array(self::MANY_MANY, 'Author', 'book_author(book_id, author_id)'),
        );
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'title' => 'Title',
			'year' => 'Year',
			'description' => 'Description',
			'isbn' => 'Isbn',
			'photo' => 'Photo',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('year',$this->year);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('isbn',$this->isbn,true);
		$criteria->compare('photo',$this->photo,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Book the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

    /**
     * @return void
     * Методы автоматически сохраняют авторов в связующую таблицу и загружают при открытии книги
     */
    protected function afterSave()
    {
        parent::afterSave();

        // Очистка старых связей
        $cmd = Yii::app()->db->createCommand();
        $cmd->delete('book_author', 'book_id=:id', array(':id'=>$this->id));

        // Сохранение новых связей
        if (is_array($this->authorIds)) {
            foreach ($this->authorIds as $aId) {
                $cmd->insert('book_author', array(
                    'book_id' => $this->id,
                    'author_id' => $aId
                ));
            }
        }
    }

    protected function afterFind()
    {
        parent::afterFind();
        // При поиске книги, заполняется массив ID авторов, чтобы они выделились в форме
        if (!$this->isNewRecord) {
            $this->authorIds = array_keys(CHtml::listData($this->authors, 'id', 'id'));
        }
    }
}
