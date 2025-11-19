<?php

namespace app\models;

use Yii;

class Application extends \yii\db\ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    public static function tableName()
    {
        return 'application';
    }

    public function rules()
    {
        return [
            [['user_id', 'profession_id', 'title', 'description'], 'required'],
            [['user_id', 'profession_id', 'created_at', 'updated_at'], 'integer'],
            [['description', 'cancel_reason'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['profession_id'], 'exist', 'skipOnError' => true, 'targetClass' => Profession::className(), 'targetAttribute' => ['profession_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            ['status', 'default', 'value' => self::STATUS_NEW],
            ['status', 'in', 'range' => [self::STATUS_NEW, self::STATUS_CONFIRMED, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED, self::STATUS_CANCELLED]],
            [['cancel_reason'], 'required', 'when' => function($model) {
                return $model->status === self::STATUS_CANCELLED;
            }, 'whenClient' => "function(attribute, value) {
                return $('#application-status').val() === 'cancelled';
            }"],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'profession_id' => 'Профиль специалиста',
            'title' => 'Наименование заявки',
            'description' => 'Содержание заявки',
            'status' => 'Статус',
            'cancel_reason' => 'Причина отмены',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function safeAttributes()
    {
        return ['title', 'description', 'profession_id', 'status', 'cancel_reason'];
    }

    public function getProfession()
    {
        return $this->hasOne(Profession::className(), ['id' => 'profession_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }

    public function getStatusText()
    {
        $statuses = [
            self::STATUS_NEW => 'Новая',
            self::STATUS_CONFIRMED => 'Подтверждена',
            self::STATUS_IN_PROGRESS => 'В работе',
            self::STATUS_COMPLETED => 'Выполнена',
            self::STATUS_CANCELLED => 'Отменена',
        ];
        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColor()
    {
        $colors = [
            self::STATUS_NEW => 'primary',
            self::STATUS_CONFIRMED => 'info',
            self::STATUS_IN_PROGRESS => 'warning',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}