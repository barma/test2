<?php

/** @var yii\web\View $this */
/** @var string $error */
/** @var string $code */
/** @var string $shortUrl */
/** @var \app\models\ShortenerForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Congratulations!</h1>

        <p class="lead">You have successfully created your Yii-powered application.</p>

        <?php if (isset($error)): ?>
            <div style="margin-top: 15px; padding: 10px; background: #f8d7da; color: #721c24; border-radius: 3px;">
                <?= Html::encode($error) ?>
            </div>
        <?php endif; ?>



<!--        <form method="post" action="/short">-->
        <?php $form = ActiveForm::begin([
            'method' => 'post',
            'options' => ['style' => 'background: #f5f5f5; padding: 20px; border-radius: 5px;']
        ]); ?>
            <?= $form->field($model, 'url')->textInput([
                'placeholder' => 'https://example.com/long/url',
                'style' => 'width: 100%; padding: 10px;'
            ])->label('Введите длинную ссылку:') ?>
            <button type="submit" style="width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer;">
                    Ok</button>
        <?php ActiveForm::end(); ?>

        <?php if ($shortUrl): ?>
            <div style="margin-top: 15px; padding: 10px; background: #d4edda; color: #155724; border-radius: 3px;">
                <strong>Короткая ссылка:</strong><br>
                <a href="<?= $shortUrl ?>" target="_blank">
                    <?= $shortUrl ?>
                </a>
            </div>
            <div style="text-align: center; margin-top: 15px;">
                <p><strong>Или наведите камеру телефона на QR-код:</strong></p>
                <img src="/qr/<?= $code ?>"
                     alt="QR Code"
                     style="border: 1px solid #ddd; padding: 10px; background: white;">
            </div>
        <?php endif; ?>

<!--        --><?php //if ($error): ?>
<!--            <div style="margin-top: 15px; padding: 10px; background: #f8d7da; color: #721c24; border-radius: 3px;">-->
<!--                --><?php //= $error ?>
<!--            </div>-->
<!--        --><?php //endif; ?>


    <div class="body-content" style="display: none">

        <div class="row">
            <div class="col-lg-4 mb-3">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/doc/">Yii Documentation &raquo;</a></p>
            </div>
            <div class="col-lg-4 mb-3">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/forum/">Yii Forum &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/extensions/">Yii Extensions &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
