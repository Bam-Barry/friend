<?php
use yii\helpers\Html;

/** @var \app\models\User $user */
/** @var \app\models\Friend[] $friends */

$this->title = 'Dashboard';
?>

<div class="site-index">
    <h1>Welcome, <?= Html::encode($user->full_name) ?>!</h1>

    <h3>Your Friends</h3>
    <?php if (!empty($friends)): ?>
        <ul class="list-group">
            <?php foreach ($friends as $friend): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= Html::encode(
                        $friend->user_id == $user->id 
                        ? $friend->user->full_name 
                        : $friend->user->username
                    ) ?>
                    <?= Html::a('Remove', ['site/delete-friend', 'id' => $friend->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => [
                            'confirm' => 'Are you sure you want to remove this friend?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>You have no friends yet.</p>
    <?php endif; ?>

    <h3>Add Friends</h3>
    <p>Search for users to send a friend request.</p>

    <!-- Simulated Friend Search -->
    <ul class="list-group">
        <?php foreach (\app\models\User::find()->where(['<>', 'id', $user->id])->all() as $potentialFriend): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::encode($potentialFriend->full_name) ?>
                <?= Html::a('Send Friend Request', ['site/send-friend-request', 'friendId' => $potentialFriend->id], [
                    'class' => 'btn btn-primary btn-sm',
                ]) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>Friend Requests</h3>
    <?php 
    $friendRequests = \app\models\Friend::find()
        ->where(['friend_id' => $user->id, 'status' => 'pending'])
        ->all();
    ?>
    <?php if (!empty($friendRequests)): ?>
        <ul class="list-group">
            <?php foreach ($friendRequests as $request): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= Html::encode($request->user->full_name) ?>
                    <div>
                        <?= Html::a('Accept', ['site/accept-friend-request', 'id' => $request->id], [
                            'class' => 'btn btn-success btn-sm',
                        ]) ?>
                        <?= Html::a('Reject', ['site/reject-friend-request', 'id' => $request->id], [
                            'class' => 'btn btn-danger btn-sm',
                        ]) ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No new friend requests.</p>
    <?php endif; ?>
</div>
