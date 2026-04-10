<?php
namespace app\controllers;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Shortener;

class QrController extends Controller
{
    public function actionIndex($code)
    {
        $shortener = Shortener::findOne(['code' => $code]);

        if (!$shortener) {
            throw new NotFoundHttpException('Ссылка не найдена');
        }

        $fullUrl = $shortener->getShortUrl();
        $qrCode = new QrCode($fullUrl);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'image/png');

        return $result->getString();
    }
}