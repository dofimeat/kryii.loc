<?php

use yii\helpers\Html;

$this->title = 'Создать заявку';
$this->params['breadcrumbs'][] = ['label' => 'Мои заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="application-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'professions' => $professions,
    ]) ?>
</div>