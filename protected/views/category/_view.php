<?php
/* @var $this CategoryController */
/* @var $data Category */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id'=>$data->id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::encode($data->name); ?>
	<br />
    <b><?php echo CHtml::encode($data->getAttributeLabel('tags')); ?>:</b>
    <?php if (!empty($data->tags)): ?>
        <?php
        $tagLinks = array();
        foreach ($data->tags as $tag) {
            $tagLinks[] = CHtml::link(
                CHtml::encode($tag->name),
                array('tag/view', 'id' => $tag->id)
            );
        }
        echo implode(', ', $tagLinks);
        ?>
    <?php else: ?>
        <em>Нет тегов</em>
    <?php endif; ?>

    <br />


</div>