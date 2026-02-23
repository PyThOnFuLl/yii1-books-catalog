<?php

class m260223_183637_init_catalog_tables extends CDbMigration
{
    public function up()
    {
        // Таблица пользователей
        $this->createTable('user', [
            'id' => 'pk',
            'username' => 'varchar(255) NOT NULL',
            'password' => 'varchar(255) NOT NULL',
        ]);

        // Администратор с хэшируемым паролем
        $this->insert('user', [
            'username' => 'admin',
            'password' => CPasswordHelper::hashPassword('admin'),
        ]);

        // Таблица авторов
        $this->createTable('author', [
            'id' => 'pk',
            'fio' => 'varchar(255) NOT NULL',
        ]);

        // Таблица книг
        $this->createTable('book', [
            'id' => 'pk',
            'title' => 'varchar(255) NOT NULL',
            'year' => 'integer NOT NULL',
            'description' => 'text',
            'isbn' => 'varchar(20)',
            'photo' => 'varchar(255)',
        ]);

        // Связующая таблица для отношения многие ко многим
        $this->createTable('book_author', [
            'book_id' => 'integer NOT NULL',
            'author_id' => 'integer NOT NULL',
            'PRIMARY KEY(book_id, author_id)',
        ]);

        // Внешние ключи для бд
        $this->addForeignKey('fk_ba_book', 'book_author', 'book_id', 'book', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_ba_author', 'book_author', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');

        // Таблица подписок гостей на авторов
        $this->createTable('subscription', [
            'id' => 'pk',
            'author_id' => 'integer NOT NULL',
            'phone' => 'varchar(20) NOT NULL',
        ]);

        $this->addForeignKey('fk_sub_author', 'subscription', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');
    }

    public function down()
    {
        $this->dropTable('subscription');
        $this->dropTable('book_author');
        $this->dropTable('book');
        $this->dropTable('author');
        $this->dropTable('user');
    }
}