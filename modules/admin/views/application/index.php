<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $applications app\models\Application[] */

$this->title = 'Управление заявками';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="application-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="mb-3">
        <?= Html::a('<i class="fas fa-plus"></i> Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
        <?= Html::a('<i class="fas fa-sync"></i> Обновить', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if (empty($dataProvider->getModels())): ?>
        <div class="alert alert-info">
            <h4>Заявок пока нет</h4>
            <p>Создайте первую заявку, нажав на кнопку выше.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($dataProvider->getModels() as $model): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0"><?= Html::encode($model->title) ?></h6>
                                <span class="badge bg-<?= $model->getStatusColor() ?>">
                                    <?= $model->getStatusText() ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-text small">
                                <strong>Пользователь:</strong> <?= Html::encode($model->user->full_name ?? 'Неизвестно') ?><br>
                                <strong>Email:</strong> <?= Html::encode($model->user->email ?? 'Неизвестно') ?><br>
                                <strong>Телефон:</strong> <?= Html::encode($model->user->phone ?? 'Неизвестно') ?><br>
                                <strong>Специалист:</strong> <?= Html::encode($model->profession->name ?? 'Неизвестно') ?><br>
                                <strong>Создана:</strong> <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                            </p>
                            <p class="card-text">
                                <?= Html::encode(mb_substr($model->description, 0, 100)) ?>...
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="btn-group w-100" role="group">
                                <?= Html::a('<i class="fas fa-eye"></i> Просмотр', ['view', 'id' => $model->id], [
                                    'class' => 'btn btn-primary btn-sm',
                                    'title' => 'Просмотр заявки'
                                ]) ?>
                                <?= Html::a('<i class="fas fa-edit"></i> Редакт.', ['update', 'id' => $model->id], [
                                    'class' => 'btn btn-warning btn-sm',
                                    'title' => 'Редактировать заявку'
                                ]) ?>
                                <?= Html::a('<i class="fas fa-trash"></i> Удалить', ['delete', 'id' => $model->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'title' => 'Удалить заявку',
                                    'data' => [
                                        'confirm' => 'Вы уверены, что хотите удалить эту заявку?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= \yii\widgets\LinkPager::widget([
                'pagination' => $dataProvider->pagination,
            ]) ?>
        </div>
    <?php endif; ?>
</div>