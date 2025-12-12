<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use app\models\Friend;

class DashController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $friends = Friend::find()
            ->where(['user_id' => $user->id, 'status' => 'accepted'])
            ->orWhere(['friend_id' => $user->id, 'status' => 'accepted'])
            ->all();
    
        return $this->render('index', [
            'user' => $user,
            'friends' => $friends,
        ]);
    }
    

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['dashboard']);
        }

        return $this->render('login', ['model' => $model]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['site/login']);
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionSignup()
    {
        $model = new User();

        if ($model->load(Yii::$app->request->post())) {
            $model->setPassword($model->password);
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Signup successful. Please login.');
                return $this->redirect(['login']);
            }
        }

        return $this->render('signup', ['model' => $model]);
    }

    public function actionSendFriendRequest($friendId)
    {
        $friend = new Friend();
        $friend->user_id = Yii::$app->user->id;
        $friend->friend_id = $friendId;
        $friend->status = 'pending';
        if ($friend->save()) {
            Yii::$app->session->setFlash('success', 'Friend request sent.');
        }
        return $this->redirect(['index']);
    }

    public function actionAcceptFriendRequest($id)
    {
        $friend = Friend::findOne($id);
        if ($friend && $friend->friend_id == Yii::$app->user->id) {
            $friend->status = 'accepted';
            $friend->save();
            Yii::$app->session->setFlash('success', 'Friend request accepted.');
        }
        return $this->redirect(['index']);
    }

    public function actionDeleteFriend($id)
    {
        $friend = Friend::findOne($id);
        if ($friend && ($friend->user_id == Yii::$app->user->id || $friend->friend_id == Yii::$app->user->id)) {
            $friend->delete();
            Yii::$app->session->setFlash('success', 'Friend deleted.');
        }
        return $this->redirect(['index']);
    }




}
