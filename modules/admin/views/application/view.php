<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Application */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="application-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить эту заявку?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'value' => function($model) {
                    return $model->user->full_name ?? 'Неизвестно';
                }
            ],
            'title',
            'description:ntext',
            [
                'attribute' => 'profession_id',
                'value' => function($model) {
                    return $model->profession->name ?? 'Неизвестно';
                }
            ],
            [
                'attribute' => 'status',
                'value' => function($model) {
                    return $model->getStatusText();
                }
            ],
            'cancel_reason',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>