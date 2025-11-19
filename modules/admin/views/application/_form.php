<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Profession;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Application */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="application-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'profession_id')->dropDownList(
        ArrayHelper::map(Profession::find()->all(), 'id', 'name'),
        ['prompt' => 'Выберите специалиста']
    ) ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        'new' => 'Новая',
        'confirmed' => 'Подтверждена',
        'in_progress' => 'В работе',
        'completed' => 'Выполнена',
        'cancelled' => 'Отменена',
    ], ['prompt' => 'Выберите статус']) ?>

    <?= $form->field($model, 'cancel_reason')->textarea(['rows' => 3]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>