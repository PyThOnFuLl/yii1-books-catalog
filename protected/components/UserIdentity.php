<?php

class UserIdentity extends CUserIdentity
{
    private $_id;

    public function authenticate()
    {
        // Поиск пользователя в бд по введенному логину
        $user = User::model()->findByAttributes(array('username'=>$this->username));

        if($user===null) {
            $this->errorCode=self::ERROR_USERNAME_INVALID;
        } else if(!CPasswordHelper::verifyPassword($this->password, $user->password)) {
            // Проверка хэш пароля
            $this->errorCode=self::ERROR_PASSWORD_INVALID;
        } else {
            // Если всё верно, запоминается ID пользователя
            $this->_id=$user->id;
            $this->errorCode=self::ERROR_NONE;
        }
        return !$this->errorCode;
    }

    public function getId()
    {
        return $this->_id;
    }
}