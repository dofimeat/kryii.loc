<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';
    const SCENARIO_REGISTER = 'register';

    public $password;
    public $password_repeat;

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['full_name', 'username', 'email', 'phone', 'address', 'password', 'password_repeat'], 'required', 'on' => self::SCENARIO_REGISTER],
            
            ['full_name', 'match', 'pattern' => '/^[а-яА-ЯёЁ\s\-]+$/u', 'message' => 'ФИО может содержать только кириллические буквы, дефис и пробелы'],
            
            ['username', 'match', 'pattern' => '/^[a-zA-Z\-]+$/', 'message' => 'Логин может содержать только латиницу и дефис'],
            ['username', 'unique', 'message' => 'Этот логин уже занят'],
            ['username', 'string', 'min' => 3, 'max' => 255],
 
            ['email', 'email', 'message' => 'Введите корректный email адрес'],
            ['email', 'unique', 'message' => 'Этот email уже занят'],

            ['phone', 'match', 'pattern' => '/^\+7-\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}$/', 'message' => 'Телефон должен быть в формате +7-(XXX)-XXX-XX-XX'],
            
            ['password', 'match', 'pattern' => '/^(?=.*[A-Z])(?=.*[0-9])[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]{8,}$/', 'message' => 'Пароль должен содержать минимум 8 символов, 1 заглавную букву и 1 цифру'],
            ['password', 'string', 'min' => 8],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
            
            ['address', 'string', 'min' => 10, 'max' => 500],
            
            ['role', 'default', 'value' => self::ROLE_USER],
            ['role', 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'ФИО',
            'username' => 'Логин',
            'email' => 'Email',
            'phone' => 'Телефон',
            'address' => 'Адрес проживания',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'role' => 'Роль',
            'created_at' => 'Дата регистрации',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_REGISTER] = [
            'full_name', 'username', 'email', 'phone', 'address', 
            'password', 'password_repeat', 'role'
        ];
        return $scenarios;
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->generateAuthKey();
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }
}