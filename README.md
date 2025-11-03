Yii2 AdminLTE3 Asset Bundle
=======================
Adminlte3 Background Administration framework resource file for YiiFrame.

[![Latest Stable Version](http://poser.pugx.org/yii2framework/yiiframe-adminlte/v)](https://packagist.org/packages/yii2framework/yiiframe-adminlte) [![Total Downloads](http://poser.pugx.org/yii2framework/yiiframe-adminlte/downloads)](https://packagist.org/packages/yii2framework/yiiframe-adminlte) [![Latest Unstable Version](http://poser.pugx.org/yii2framework/yiiframe-adminlte/v/unstable)](https://packagist.org/packages/yii2framework/yiiframe-adminlte) [![License](http://poser.pugx.org/yii2framework/yiiframe-adminlte/license)](https://packagist.org/packages/yii2framework/yiiframe-adminlte) [![PHP Version Require](http://poser.pugx.org/yii2framework/yiiframe-adminlte/require/php)](https://packagist.org/packages/yii2framework/yiiframe-adminlte)

Installation
------------

The preferred way to install this extension is through [composer](http://getcomposer.org/download/).

Either run

```
php composer.phar require --prefer-dist yii2framework/yiiframe-adminlte3 "*"
```

or add

```
"yii2framework/yiiframe-adminlte3": "*"
```

to the require section of your `composer.json` file.


Usage
-----

Once the extension is installed, simply use it in your code by  :

```php

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web/resources';

    public $css = [
        
    ];

    public $js = [
       
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
        'yiiframe\adminlte3\AdminLetAsset',
    ];
}
```