<?php
/* @var $this CategoryController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs=array(
	'Categories',
);

if (Yii::app()->user->role === 'admin'):
    $this->menu=array(
        array('label'=>'Create Category', 'url'=>array('create')),
        array('label'=>'Manage Category', 'url'=>array('admin')),
    );
endif;
?>

<h1>Categories</h1>
<div id="app">
    <category-list :categories="categories"></category-list>
</div>

