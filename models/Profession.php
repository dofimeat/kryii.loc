<?php

namespace app\models;

class Profession extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'profession';
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
        ];
    }

    public function getApplications()
    {
        return $this->hasMany(Application::class, ['profession_id' => 'id']);
    }
}