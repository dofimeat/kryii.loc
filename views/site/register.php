<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-register">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h1 class="panel-title text-center"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="panel-body">
                    <?php $form = ActiveForm::begin([
                        'id' => 'register-form',
                        'enableClientValidation' => true,
                    ]); ?>

                    <?= $form->field($model, 'full_name', [
                        'inputOptions' => [
                            'placeholder' => 'Иванов Иван Иванович',
                            'class' => 'form-control'
                        ]
                    ])->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'username', [
                        'inputOptions' => [
                            'placeholder' => 'ivanov',
                            'class' => 'form-control'
                        ]
                    ])->textInput() ?>

                    <?= $form->field($model, 'email', [
                        'inputOptions' => [
                            'placeholder' => 'ivanov@example.com',
                            'class' => 'form-control'
                        ]
                    ])->textInput() ?>

                    <?= $form->field($model, 'phone', [
                        'inputOptions' => [
                            'placeholder' => '+7-(999)-123-45-67',
                            'class' => 'form-control'
                        ]
                    ])->textInput() ?>

                    <?= $form->field($model, 'address')->textarea([
                        'rows' => 3,
                        'placeholder' => 'г. Москва, ул. Примерная, д. 1, кв. 1'
                    ]) ?>

                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Минимум 8 символов, 1 заглавная буква и 1 цифра'
                    ]) ?>

                    <?= $form->field($model, 'password_repeat')->passwordInput([
                        'placeholder' => 'Повторите пароль'
                    ]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Зарегистрироваться', [
                            'class' => 'btn btn-primary btn-block',
                            'name' => 'register-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center">
                        <p>Уже есть аккаунт? <?= Html::a('Войдите', ['site/login']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    $(document).ready(function() {
        $('#user-phone').on('input', function() {
            var value = $(this).val().replace(/\D/g, '');
            if (value.length > 0) {
                value = '+7-(' + value.substring(1, 4) + ')-' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9, 11);
                $(this).val(value);
            }
        });

        $('#user-password').on('focus', function() {
            $(this).attr('type', 'text');
            setTimeout(function() {
                $('#user-password').attr('type', 'password');
            }, 2000);
        });
    });
JS);
?>