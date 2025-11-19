<?php

use yii\helpers\Html;

$this->title = 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="application-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php if (empty($applications)): ?>
        <div class="alert alert-info">
            <h4>У вас пока нет заявок</h4>
            <p>Создайте свою первую заявку, нажав на кнопку выше.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($applications as $model): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($model->title) ?></h5>
                            <p class="card-text"><?= Html::encode(mb_substr($model->description, 0, 100)) ?>...</p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Специалист: <?= Html::encode($model->profession->name) ?><br>
                                    Статус: <span class="badge bg-<?= $model->status === 'new' ? 'primary' : ($model->status === 'completed' ? 'success' : 'warning') ?>">
                                        <?= $model->getStatusText() ?>
                                    </span><br>
                                    Создана: <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                                </small>
                            </p>
                        </div>
                        <div class="card-footer">
                            <?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                            <?php if ($model->status === 'new'): ?>
                                <?= Html::a('Отменить', ['cancel', 'id' => $model->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data' => [
                                        'confirm' => 'Вы уверены, что хотите отменить заявку?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>