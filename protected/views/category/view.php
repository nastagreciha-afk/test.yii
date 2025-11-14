<?php
/* @var $this CategoryController */
/* @var $model Category */

$this->breadcrumbs=array(
	'Categories'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List Category', 'url'=>array('index')),
);

if (Yii::app()->user->role === 'admin'):
    $this->menu=array(
        array('label'=>'Create Category', 'url'=>array('create')),
        array('label'=>'Update Category', 'url'=>array('update', 'id'=>$model->id)),
        array('label'=>'Delete Category', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
        array('label'=>'Manage Category', 'url'=>array('admin')),
    );
endif;
?>

<h1>View Category #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
        array(
            'label' => 'Теги',
            'type'  => 'raw',
            'value' => !empty($model->tags)
                ? implode(', ', array_map(function($tag) {
                    return CHtml::link(
                        CHtml::encode($tag->name),
                        array('tag/view', 'id' => $tag->id)
                    );
                }, $model->tags))
                : '<em>Нет тегов</em>',
        ),
    ),
)); ?>
