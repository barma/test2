<?php
namespace app\models;

use yii\db\ActiveRecord;

class ShortenerLogs extends ActiveRecord
{
    public static function tableName()
    {
        return 'shortener_logs';
    }

    public function rules()
    {
        return [
            [['shortener_id', 'ip'], 'required'],
            ['shortener_id', 'integer'],
            ['ip', 'string', 'max' => 45],
            [['user_agent', 'referer'], 'string'],
            ['created_at', 'safe'],
        ];
    }

    // Связь с основной таблицей
    public function getShortener()
    {
        return $this->hasOne(Shortener::class, ['id' => 'shortener_id']);
    }
}