<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Shortener extends ActiveRecord
{
    public static function tableName()
    {
        return 'shortener';
    }

    /**
     * @return array
     */
    public function rules()
    {
        return [
            [['url', 'code'], 'required'],
            ['url', 'url'],
            ['code', 'string', 'max' => 10],
            ['code', 'unique'],
            ['count', 'integer', 'min' => 0],
        ];
    }

    /**
     * @param $length
     * @return string
     */
    public static function generateCode($length = 6)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $code;
    }

    /**
     * @param $url
     * @return mixed|string|null
     * @throws \yii\db\Exception
     */
    public static function createShortUrl($url)
    {
        // Проверяем, есть ли уже такая ссылка
        $existing = self::findOne(['url' => $url]);
        if ($existing) {
            return $existing->code;
        }

        // Генерируем уникальный код
        do {
            $code = self::generateCode();
        } while (self::findOne(['code' => $code]));

        // Сохраняем
        $model = new self();
        $model->url = $url;
        $model->code = $code;
        $model->save();

        return $code;
    }

    /**
     * @return string
     */
    public function getShortUrl() :string
    {
        return  Yii::$app->request->hostInfo . '/' . $this->code;
    }

    /**
     * @param $code
     * @return mixed|null
     */
    public static function getUrlByCode($code)
    {
        $model = self::findOne(['code' => $code]);
        return $model ? $model->url : null;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLogs()
    {
        return $this->hasMany(ShortenerLogs::class, ['shortener_id' => 'id']);
    }

    public function incrementClicks($ip = null, $userAgent = null, $referer = null)
    {
        // Начинаем транзакцию
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Увеличиваем общий счетчик
            $this->count++;
            $this->save(false);

            // Логируем переход
            $log = new ShortenerLogs();
            $log->shortener_id = $this->id;
            $log->ip = $ip ?: Yii::$app->request->userIP;
            $log->user_agent = $userAgent ?: Yii::$app->request->userAgent;
            $log->referer = $referer ?: Yii::$app->request->referrer;
            $log->save();

            $transaction->commit();
            return true;

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to log click: " . $e->getMessage());
            return false;
        }
    }
}