<?php
namespace app\modules\favorite\widgets;
use app\models\Favorite;
use yii\base\Widget;
use yii\helpers\Url;

class FavoriteWidget extends Widget
{

    public $browserMode = false;

    public $id = "favorite-container";

    public $class = 'dropdown one-icon mega-li';

    public $options;

    public function init()
    {
        parent::init();
       
    }

    public function run()
    {
        $this->renderHtml();
    }

    public function renderHtml()
    {
        $url = Url::toRoute([
            '/favorite/favorite/favorite'
        ]);
     
        $count = Favorite::find()->where([
            'state_id' => Favorite::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ])->count();
        
      
        $js = "";
     
        $js .= "

        var count = $count;
          setInterval(function() {  
                $.ajax({
                    url : '$url',
                    success : function (response) {
                        if( response.status = 200 ) {
                            var html = '';    
                            $.each(response.data, function (key, value) {
                                html  += value.html;
                            } );
                            $('.message-center-{$this->id}').empty();  
                            $('.message-center-{$this->id}').append(html);    

                            $('.notiCount-{$this->id}').empty();
                            $('.notiCount-{$this->id}').append(response.count);
                            if ( count != response.count)
                            {
                              
                                count = response.count;
                            }

                        }
                    }
                });
            }, 3000);";
        
        $this->getView()->registerJs($js);
        
        echo $this->render('_favorite', [
            'id' => $this->id,
            'class' => $this->class,
            'count' =>$count
        ]);
    }
}
