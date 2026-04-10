<?php
namespace app\models;

use yii\base\Model;
use yii\httpclient\Client;

class ShortenerForm extends Model
{
    public $url;

    public function rules()
    {
        return [
            ['url', 'required', 'message' => 'Введите ссылку'],
            ['url', 'trim'],
            ['url', 'validateUrl'],
        ];
    }

    /**
     * @return string[]
     */
    public function attributeLabels()
    {
        return [
            'url' => 'Ссылка для сокращения',
        ];
    }

    /**
     * @param $attribute
     * @param $params
     * @return void
     */
    public function validateUrl($attribute, $params)
    {
        $url = $this->$attribute;

        // 1. Добавляем протокол если его нет
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'http://' . $url;
            $this->$attribute = $url;
        }

        // 2. Проверяем структуру URL
        $parts = parse_url($url);

        if (!$parts || !isset($parts['host'])) {
            $this->addError($attribute, 'Некорректный формат URL');
            return;
        }

        // 3. Проверяем хост
        $host = $parts['host'];

        // Разрешаем короткие домены (ya.ru, a.ru и т.д.)
        if (!preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $host)) {
            $this->addError($attribute, 'Некорректное доменное имя');
            return;
        }

        // 4. Дополнительная проверка через filter_var (для длинных доменов)
        if (strlen($host) > 5) {
            if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                $this->addError($attribute, 'Некорректный URL');
                return;
            }
        }

        // 5. Проверяем, что URL не слишком длинный
        if (strlen($url) > 2000) {
            $this->addError($attribute, 'URL слишком длинный (максимум 2000 символов)');
        }

        if (!$this->checkUrl($url)) {
            $this->addError($attribute, 'URL недоступен');
        }
    }

    /**
     * @param $url
     * @return bool
     */
    public function checkUrl($url)
    {
        $client = new Client();
        try {
            $response = $client->createRequest()
                ->setMethod('HEAD')
                ->setUrl($url)
                ->send();

            return $response->isOk;
        } catch (\Exception $e) {
            return false;
        }
    }
}