<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Friend extends ActiveRecord
{
    public static function tableName()
    {
        return 'friends';
    }

    public function rules()
    {
        return [
            [['user_id', 'friend_id'], 'required'],
            [['user_id', 'friend_id'], 'integer'],
            [['status'], 'in', 'range' => ['pending', 'accepted', 'rejected']],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'friend_id']);
    }
}

