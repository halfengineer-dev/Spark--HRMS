
<div class="wrapper">
<?php if (Yii::$app->session->hasFlash('not_verified')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('not_verified') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('verified')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('verified') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('expired')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('expired') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('resend_verification')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('resend_verification') ?>
</div>
<?php endif; ?>
</div>
