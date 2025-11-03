<?php

namespace yiiframe\adminlte3;

use yii\web\AssetBundle;

/**
 * Class AdminLetAsset
 * @package common\widgets\adminlet
 * @author YiiFrame <21931118@qq.com>
 */
class AdminLetAsset extends AssetBundle
{
    public $css = [
        'plugins/fontawesome-free/css/all.min.css',
        'plugins/overlayScrollbars/css/OverlayScrollbars.min.css',
        'plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css',
        'plugins/toastr/toastr.min.css',
        'dist/css/adminlte.min.css',
        'https://at.alicdn.com/t/font_2524206_p9h2khogn8l.css',
        'plugins/bootstrap-table/bootstrap-table.min.css',
        'plugins/bootstrap-table/extensions/fixed-columns/bootstrap-table-fixed-columns.min.css',
        'plugins/malihu-custom-scrollbar/jquery.mCustomScrollbar.css',
        'plugins/cropper/cropper.min.css',
        'plugins/Ionicons/css/ionicons.min.css',
        'plugins/fancybox/jquery.fancybox.min.css', // 图片查看
        
    ];

    public $js = [
        'plugins/bootstrap/js/bootstrap.bundle.min.js',
        'plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js',
        'dist/js/adminlte.min.js',
        'plugins/cropper/cropper.min.js',
        'plugins/fancybox/jquery.fancybox.min.js',
        'plugins/sweetalert/sweetalert.min.js',
        'plugins/clipboard/clipboard.min.js',
        'plugins/bootstrap-table/bootstrap-table.js',
        'plugins/bootstrap-table/extensions/fixed-columns/bootstrap-table-fixed-columns.min.js',
        'plugins/malihu-custom-scrollbar/jquery.mCustomScrollbar.concat.min.js',
        'plugins/layer/layer.js',
        ['plugins/jquery/jquery.min.js', 'position' => \yii\web\View::POS_HEAD],
        ['plugins/toastr/toastr.min.js', 'position' => \yii\web\View::POS_HEAD],
       
    ];

    public $depends = [

    ];

    public function init()
    {
        $this->sourcePath = __DIR__ . '/resources';
        
        parent::init();
    }
}